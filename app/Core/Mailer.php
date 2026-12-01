<?php

declare(strict_types=1);

namespace Nexora\Core;

use Throwable;

/**
 * Production email service supporting authenticated SMTP (TLS/SSL/STARTTLS),
 * PHP mail() fallback, and database audit logging. Never hardcodes credentials.
 */
final class Mailer
{
    public static function send(
        string $to,
        string $subject,
        string $htmlBody,
        string $textBody = '',
        string $recipientType = 'notification',
        ?string $relatedType = null,
        ?int $relatedId = null,
        ?string $replyTo = null
    ): bool {
        $to = trim($to);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $cfg = self::resolveConfig();
        $logId = null;

        try {
            $logId = Database::insert('email_logs', [
                'recipient_email' => $to,
                'recipient_type' => $recipientType,
                'subject' => substr($subject, 0, 250),
                'template_name' => $relatedType,
                'status' => 'queued',
                'related_type' => $relatedType,
                'related_id' => $relatedId,
            ]);
        } catch (Throwable) {
            // Logging table optional during pre-install checks
        }

        $sent = false;
        $errorMsg = null;

        try {
            if ($cfg['driver'] === 'smtp' && $cfg['host'] !== '' && $cfg['username'] !== '') {
                $sent = self::sendViaSmtp($cfg, $to, $subject, $htmlBody, $textBody, $replyTo);
            } elseif ($cfg['driver'] === 'log' || PHP_SAPI === 'cli') {
                Logger::info('Email dispatched (log driver)', ['to' => $to, 'subject' => $subject]);
                $sent = true;
            } else {
                $headers = [
                    'MIME-Version: 1.0',
                    'Content-Type: text/html; charset=UTF-8',
                    'From: ' . self::formatAddress($cfg['from_address'], $cfg['from_name']),
                ];
                if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                    $headers[] = 'Reply-To: ' . $replyTo;
                }
                $sent = @mail($to, $subject, $htmlBody, implode("\r\n", $headers));
                if (!$sent) {
                    $errorMsg = 'PHP mail() returned false or local MTA is not configured.';
                }
            }
        } catch (Throwable $e) {
            $sent = false;
            $errorMsg = $e->getMessage();
            Logger::warning('Email delivery failed', ['to' => $to, 'error' => $errorMsg]);
        }

        if ($logId !== null) {
            try {
                Database::execute(
                    'UPDATE email_logs SET status = :s, error_message = :err, sent_at = :sa WHERE id = :id',
                    [
                        ':s' => $sent ? 'sent' : 'failed',
                        ':err' => $errorMsg,
                        ':sa' => $sent ? date('Y-m-d H:i:s') : null,
                        ':id' => $logId,
                    ]
                );
            } catch (Throwable) {
            }
        }

        return $sent;
    }

    /** @return array<string, string> */
    private static function resolveConfig(): array
    {
        $cfg = [
            'driver' => Env::get('MAIL_DRIVER', 'smtp'),
            'host' => Env::get('MAIL_HOST', ''),
            'port' => Env::get('MAIL_PORT', '587'),
            'encryption' => strtolower(Env::get('MAIL_ENCRYPTION', 'tls')),
            'username' => Env::get('MAIL_USERNAME', ''),
            'password' => Env::get('MAIL_PASSWORD', ''),
            'from_address' => Env::get('MAIL_FROM_ADDRESS', 'info@nexoratechnologies.example'),
            'from_name' => Env::get('MAIL_FROM_NAME', 'Nexora Technologies'),
        ];

        // Allow admin-configured email settings to override empty .env fields
        try {
            $rows = Database::fetchAll("SELECT setting_key, setting_value, is_encrypted FROM website_settings WHERE setting_group = 'email'");
            $dbMap = [];
            foreach ($rows as $row) {
                $val = (string) ($row['setting_value'] ?? '');
                if ((int) $row['is_encrypted'] === 1 && $val !== '') {
                    try {
                        $val = Crypto::decrypt($val);
                    } catch (Throwable) {
                        $val = '';
                    }
                }
                $dbMap[$row['setting_key']] = $val;
            }
            foreach (['smtp_host' => 'host', 'smtp_port' => 'port', 'smtp_encryption' => 'encryption', 'smtp_username' => 'username', 'smtp_password' => 'password', 'from_name' => 'from_name', 'info_email' => 'from_address'] as $dbKey => $cfgKey) {
                if (!empty($dbMap[$dbKey])) {
                    $cfg[$cfgKey] = $dbMap[$dbKey];
                }
            }
        } catch (Throwable) {
        }

        return $cfg;
    }

    /** @param array<string, string> $cfg */
    private static function sendViaSmtp(
        array $cfg,
        string $to,
        string $subject,
        string $htmlBody,
        string $textBody,
        ?string $replyTo
    ): bool {
        $host = $cfg['host'];
        $port = (int) ($cfg['port'] ?: 587);
        $enc = $cfg['encryption'];

        $remote = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
        $socket = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
        if (!$socket) {
            throw new \RuntimeException("SMTP connect failed ({$errno}): {$errstr}");
        }

        try {
            self::expectCode($socket, 220);
            $ehloHost = preg_replace('/[^a-zA-Z0-9.-]/', '', (string) ($_SERVER['SERVER_NAME'] ?? 'localhost')) ?: 'localhost';
            self::sendCmd($socket, "EHLO {$ehloHost}", 250);

            if ($enc === 'tls') {
                self::sendCmd($socket, 'STARTTLS', 220);
                if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                    throw new \RuntimeException('Failed to enable TLS encryption on SMTP stream.');
                }
                self::sendCmd($socket, "EHLO {$ehloHost}", 250);
            }

            if ($cfg['username'] !== '' && $cfg['password'] !== '') {
                self::sendCmd($socket, 'AUTH LOGIN', 334);
                self::sendCmd($socket, base64_encode($cfg['username']), 334);
                self::sendCmd($socket, base64_encode($cfg['password']), 235);
            }

            $fromEmail = filter_var($cfg['from_address'], FILTER_VALIDATE_EMAIL) ? $cfg['from_address'] : $cfg['username'];
            self::sendCmd($socket, "MAIL FROM:<{$fromEmail}>", 250);
            self::sendCmd($socket, "RCPT TO:<{$to}>", 250);
            self::sendCmd($socket, 'DATA', 354);

            $boundary = '=_nexora_' . bin2hex(random_bytes(8));
            $plain = $textBody !== '' ? $textBody : strip_tags(str_replace(['<br>', '<br/>', '</p>'], ["\n", "\n", "\n\n"], $htmlBody));

            $headers = [
                'Date: ' . date('r'),
                'From: ' . self::formatAddress($fromEmail, $cfg['from_name']),
                'To: <' . $to . '>',
                'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
                'MIME-Version: 1.0',
                'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
            ];
            if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                $headers[] = 'Reply-To: ' . $replyTo;
            }

            $message = implode("\r\n", $headers) . "\r\n\r\n"
                . "--{$boundary}\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\n"
                . "Content-Transfer-Encoding: base64\r\n\r\n"
                . chunk_split(base64_encode($plain)) . "\r\n"
                . "--{$boundary}\r\n"
                . "Content-Type: text/html; charset=UTF-8\r\n"
                . "Content-Transfer-Encoding: base64\r\n\r\n"
                . chunk_split(base64_encode($htmlBody)) . "\r\n"
                . "--{$boundary}--\r\n.";

            // Dot-stuffing safety is avoided by base64 bodies, send body + CRLF
            fwrite($socket, $message . "\r\n");
            self::expectCode($socket, 250);
            self::sendCmd($socket, 'QUIT', 221);
            return true;
        } finally {
            fclose($socket);
        }
    }

    /** @param resource $socket */
    private static function sendCmd($socket, string $cmd, int $expectedCode): void
    {
        fwrite($socket, $cmd . "\r\n");
        self::expectCode($socket, $expectedCode);
    }

    /** @param resource $socket */
    private static function expectCode($socket, int $expectedCode): void
    {
        $response = '';
        while (($line = fgets($socket, 512)) !== false) {
            $response .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') {
                break;
            }
        }
        $code = (int) substr($response, 0, 3);
        if ($code !== $expectedCode) {
            throw new \RuntimeException("Unexpected SMTP response (expected {$expectedCode}): " . trim($response));
        }
    }

    private static function formatAddress(string $email, string $name): string
    {
        $cleanName = preg_replace('/[\r\n"]/', '', $name) ?: 'Nexora Technologies';
        return '"' . $cleanName . '" <' . $email . '>';
    }
}

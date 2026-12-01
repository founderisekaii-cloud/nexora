<?php

declare(strict_types=1);

namespace Nexora\Core;

/**
 * HTTP Response helper supporting HTML, JSON, XML, redirects, and secure downloads.
 */
final class Response
{
    /** @param array<string, string> $headers */
    public function __construct(
        private string $body = '',
        private int $status = 200,
        private array $headers = ['Content-Type' => 'text/html; charset=UTF-8']
    ) {}

    public static function html(string $html, int $status = 200): self
    {
        return new self($html, $status, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    /** @param array<string, mixed> $data */
    public static function json(array $data, int $status = 200): self
    {
        $encoded = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return new self(
            $encoded === false ? '{"ok":false,"message":"Encoding error"}' : $encoded,
            $status,
            ['Content-Type' => 'application/json; charset=UTF-8']
        );
    }

    public static function xml(string $xml, int $status = 200): self
    {
        return new self($xml, $status, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public static function text(string $text, int $status = 200): self
    {
        return new self($text, $status, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public static function redirect(string $url, int $status = 302): self
    {
        return new self('', $status, ['Location' => $url]);
    }

    public static function csv(string $filename, string $csvContent): self
    {
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename) ?: 'export.csv';
        return new self($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $safeName . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function withHeader(string $name, string $value): self
    {
        $clone = clone $this;
        $clone->headers[$name] = $value;
        return $clone;
    }

    public function status(): int
    {
        return $this->status;
    }

    public function body(): string
    {
        return $this->body;
    }

    /** @return array<string, string> */
    public function headers(): array
    {
        return $this->headers;
    }

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $val) {
                header($name . ': ' . $val);
            }
        }
        echo $this->body;
    }
}

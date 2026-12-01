<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Crypto;
use Nexora\Core\Database;
use Nexora\Core\Env;
use Throwable;

/**
 * Website configuration store with transparent AEAD encryption for secret fields.
 */
final class Setting extends BaseModel
{
    protected static string $table = 'website_settings';

    /** @var array<string, array<string, string>>|null */
    private static ?array $cache = null;

    public static function resetCache(): void
    {
        self::$cache = null;
    }

    /** @return array<string, array<string, string>> */
    public static function allGrouped(bool $decryptSecrets = false): array
    {
        if (self::$cache !== null && !$decryptSecrets) {
            return self::$cache;
        }

        $grouped = [
            'company' => [
                'legal_name' => 'NEXORA TECHNOLOGIES PRIVATE LIMITED',
                'short_name' => 'Nexora Technologies',
                'tagline' => 'Innovate. Develop. Transform. Deliver.',
                'cin_placeholder' => '[Pending Verified CIN]',
                'registered_address' => '[Placeholder: Navi Mumbai Office Address, Maharashtra, India]',
                'delivery_regions' => 'Navi Mumbai, Mumbai, Thane, Pune, Pan-India, UAE & Middle East, Europe',
            ],
            'contact' => [
                'primary_phone' => '+91-00000-00000',
                'whatsapp_number' => Env::get('WHATSAPP_NUMBER', ''),
                'whatsapp_default_message' => 'Hello Nexora Technologies, I would like to discuss a project or service enquiry.',
                'google_business_profile_url' => '',
            ],
            'email' => [
                'info_email' => Env::get('MAIL_TO_INFO', 'info@nexoratechnologies.example'),
                'sales_email' => Env::get('MAIL_TO_SALES', 'sales@nexoratechnologies.example'),
                'hr_email' => Env::get('MAIL_TO_HR', 'hr@nexoratechnologies.example'),
                'careers_email' => Env::get('MAIL_TO_CAREERS', 'careers@nexoratechnologies.example'),
                'training_email' => Env::get('MAIL_TO_TRAINING', 'training@nexoratechnologies.example'),
                'support_email' => Env::get('MAIL_TO_SUPPORT', 'support@nexoratechnologies.example'),
                'smtp_host' => Env::get('MAIL_HOST', ''),
                'smtp_port' => Env::get('MAIL_PORT', '587'),
                'smtp_encryption' => Env::get('MAIL_ENCRYPTION', 'tls'),
                'smtp_username' => Env::get('MAIL_USERNAME', ''),
                'smtp_password' => '',
                'from_name' => Env::get('MAIL_FROM_NAME', 'Nexora Technologies'),
            ],
            'analytics' => [
                'ga4_id' => Env::get('GA4_MEASUREMENT_ID', ''),
                'gtm_id' => Env::get('GTM_CONTAINER_ID', ''),
                'gsc_verification' => Env::get('GSC_VERIFICATION_CODE', ''),
                'clarity_id' => Env::get('CLARITY_PROJECT_ID', ''),
                'meta_pixel_id' => Env::get('META_PIXEL_ID', ''),
            ],
            'security' => [
                'captcha_provider' => Env::get('CAPTCHA_PROVIDER', 'none'),
                'captcha_site_key' => Env::get('CAPTCHA_SITE_KEY', ''),
            ],
            'social' => [
                'linkedin_url' => '',
                'github_url' => '',
                'x_url' => '',
            ],
        ];

        try {
            $rows = Database::fetchAll('SELECT setting_group, setting_key, setting_value, is_encrypted FROM website_settings');
            foreach ($rows as $row) {
                $group = (string) $row['setting_group'];
                $key = (string) $row['setting_key'];
                $val = (string) ($row['setting_value'] ?? '');

                if ((int) $row['is_encrypted'] === 1) {
                    if ($decryptSecrets && $val !== '') {
                        try {
                            $val = Crypto::decrypt($val);
                        } catch (Throwable) {
                            $val = '';
                        }
                    } else {
                        $val = $val !== '' ? '********' : '';
                    }
                }

                $grouped[$group][$key] = $val;
            }
        } catch (Throwable) {
            // Return defaults gracefully if DB isn't initialized yet
        }

        if (!$decryptSecrets) {
            self::$cache = $grouped;
        }
        return $grouped;
    }

    /** @return array<string, array<string, string>> */
    public static function allPublic(): array
    {
        $all = self::allGrouped(false);
        unset($all['email']['smtp_host'], $all['email']['smtp_port'], $all['email']['smtp_encryption'], $all['email']['smtp_username'], $all['email']['smtp_password']);
        return $all;
    }

    public static function get(string $group, string $key, string $default = ''): string
    {
        $all = self::allGrouped(false);
        return $all[$group][$key] ?? $default;
    }

    public static function set(string $group, string $key, ?string $value, bool $encrypt = false, ?int $userId = null): void
    {
        $stored = (string) ($value ?? '');
        if ($encrypt && $stored !== '') {
            $stored = Crypto::encrypt($stored);
        }

        $existing = Database::fetchOne(
            'SELECT id FROM website_settings WHERE setting_group = :g AND setting_key = :k LIMIT 1',
            [':g' => $group, ':k' => $key]
        );

        if ($existing !== null) {
            Database::execute(
                'UPDATE website_settings SET setting_value = :v, is_encrypted = :enc, updated_by = :u WHERE id = :id',
                [':v' => $stored, ':enc' => $encrypt ? 1 : 0, ':u' => $userId, ':id' => $existing['id']]
            );
        } else {
            Database::insert('website_settings', [
                'setting_group' => $group,
                'setting_key' => $key,
                'setting_value' => $stored,
                'is_encrypted' => $encrypt ? 1 : 0,
                'updated_by' => $userId,
            ]);
        }

        self::resetCache();
    }
}

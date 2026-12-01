<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;
use Throwable;

/**
 * SEO metadata manager supporting route overrides and entity defaults.
 */
final class SeoMeta extends BaseModel
{
    protected static string $table = 'seo_metadata';

    /** @param array<string, mixed> $override
     *  @return array<string, mixed>
     */
    public static function resolveForRoute(string $routePath, array $override = []): array
    {
        $defaults = [
            'seo_title' => 'Nexora Technologies Private Limited | Innovate. Develop. Transform. Deliver.',
            'meta_description' => 'Nexora Technologies Private Limited provides custom software, web & mobile apps, AI solutions, Cloud & DevOps, IT consulting, technical training, and IT recruitment.',
            'canonical_url' => '',
            'og_title' => '',
            'og_description' => '',
            'og_image' => '/assets/img/brand/og-default.svg',
            'focus_topic' => 'IT Solutions & Technology Consulting',
            'robots_directive' => 'index, follow',
            'schema_type' => 'WebPage',
            'schema_json' => '',
        ];

        $dbRow = null;
        try {
            $dbRow = Database::fetchOne(
                'SELECT * FROM seo_metadata WHERE route_pattern = :rp LIMIT 1',
                [':rp' => $routePath]
            );
        } catch (Throwable) {
        }

        $merged = $defaults;
        if ($dbRow !== null) {
            foreach ($defaults as $k => $_) {
                if (!empty($dbRow[$k])) {
                    $merged[$k] = $dbRow[$k];
                }
            }
        }

        foreach ($override as $k => $v) {
            if ($v !== null && $v !== '') {
                $merged[$k] = $v;
            }
        }

        if (empty($merged['og_title'])) {
            $merged['og_title'] = $merged['seo_title'];
        }
        if (empty($merged['og_description'])) {
            $merged['og_description'] = $merged['meta_description'];
        }

        return $merged;
    }

    /** @return array<int, array<string, mixed>> */
    public static function allEntries(): array
    {
        return Database::fetchAll('SELECT * FROM seo_metadata ORDER BY route_pattern ASC');
    }

    /** @param array<string, mixed> $data */
    public static function upsertByRoute(string $routePattern, array $data, ?int $userId = null): void
    {
        $existing = Database::fetchOne('SELECT id FROM seo_metadata WHERE route_pattern = :rp LIMIT 1', [':rp' => $routePattern]);
        $payload = [
            'route_pattern' => $routePattern,
            'entity_type' => $data['entity_type'] ?? 'page',
            'seo_title' => (string) ($data['seo_title'] ?? ''),
            'meta_description' => (string) ($data['meta_description'] ?? ''),
            'canonical_url' => ($data['canonical_url'] ?? '') !== '' ? (string) $data['canonical_url'] : null,
            'og_title' => ($data['og_title'] ?? '') !== '' ? (string) $data['og_title'] : null,
            'og_description' => ($data['og_description'] ?? '') !== '' ? (string) $data['og_description'] : null,
            'og_image' => ($data['og_image'] ?? '') !== '' ? (string) $data['og_image'] : null,
            'focus_topic' => ($data['focus_topic'] ?? '') !== '' ? (string) $data['focus_topic'] : null,
            'robots_directive' => (string) ($data['robots_directive'] ?? 'index, follow'),
            'schema_type' => (string) ($data['schema_type'] ?? 'WebPage'),
            'schema_json' => ($data['schema_json'] ?? '') !== '' ? (string) $data['schema_json'] : null,
            'updated_by' => $userId,
        ];

        if ($existing !== null) {
            self::updateById((int) $existing['id'], $payload);
        } else {
            Database::insert('seo_metadata', $payload);
        }
    }
}

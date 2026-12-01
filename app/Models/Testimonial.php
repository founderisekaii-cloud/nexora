<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;

/**
 * Genuine verified testimonials repository (never fabricates unverified reviews).
 */
final class Testimonial extends BaseModel
{
    protected static string $table = 'testimonials';

    /** @return array<int, array<string, mixed>> */
    public static function publishedVerified(): array
    {
        return Database::fetchAll(
            "SELECT * FROM testimonials WHERE status = 'published' AND is_verified = 1 ORDER BY sort_order ASC, id DESC"
        );
    }

    /** @return array<int, array<string, mixed>> */
    public static function allForAdmin(): array
    {
        return Database::fetchAll('SELECT * FROM testimonials ORDER BY id DESC');
    }
}

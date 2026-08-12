<?php

namespace App\Support;

/**
 * Kategori dalam URL pemarkahan (negeri/puspen) dipetakan ke satu kunci storan
 * supaya tetapan dan markah dikongsi antara Negeri dan Puspen.
 */
final class MarkingStorageKategori
{
    /**
     * Kunci dalam jadual marking_* (kolum `kategori`).
     */
    public static function key(string $routeKategori): string
    {
        return match ($routeKategori) {
            'tilawah-negeri', 'tilawah-puspen', 'tilawah' => 'tilawah',
            'hafazan-negeri', 'hafazan-puspen', 'hafazan' => 'hafazan',
            'lagu-ketuhanan' => 'lagu-ketuhanan',
            default => $routeKategori,
        };
    }

    /**
     * Slug dibenarkan pada URL tetapan (satu baris sahaja bagi Tilawah / Hafazan).
     *
     * @return list<string>
     */
    public static function setupSlugs(): array
    {
        return ['tilawah', 'hafazan', 'lagu-ketuhanan'];
    }

    public static function isValidSetupSlug(string $slug): bool
    {
        return in_array($slug, self::setupSlugs(), true);
    }
}

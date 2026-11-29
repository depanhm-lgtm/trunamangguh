<?php

declare(strict_types=1);

namespace App\Services\Core;

use App\Models\System\PengaturanSistemModel;

/**
 * Feature Toggle / Feature Flags
 * 
 * Mengaktifkan/menonaktifkan fitur tanpa perlu deploy ulang.
 * Fitur bisa diaktifkan via database (pengaturan_sistem) atau environment variable.
 * 
 * Cara pakai:
 *   if (FeatureToggle::isEnabled('fitur_baru')) { ... }
 *   if (FeatureToggle::isEnabledForUser('fitur_baru', $userId)) { ... }
 */
class FeatureToggle
{
    private static ?array $cache = null;
    private static PengaturanSistemModel $settingsModel;

    private static function getModel(): PengaturanSistemModel
    {
        if (!isset(self::$settingsModel)) {
            self::$settingsModel = new PengaturanSistemModel();
        }
        return self::$settingsModel;
    }

    /**
     * Cek apakah fitur aktif (global)
     */
    public static function isEnabled(string $featureName): bool
    {
        // Priority 1: Environment variable (untuk development/emergency)
        $envKey = 'FEATURE_' . strtoupper($featureName);
        $envValue = $_ENV[$envKey] ?? $_SERVER[$envKey] ?? null;
        if ($envValue !== null) {
            return in_array(strtolower((string)$envValue), ['1', 'true', 'on', 'yes'], true);
        }

        // Priority 2: Database (pengaturan_sistem dengan prefix feature_)
        $dbKey = 'feature_' . $featureName;
        $value = self::getModel()->getVal($dbKey, '0');

        return in_array(strtolower((string)$value), ['1', 'true', 'on', 'yes'], true);
    }

    /**
     * Cek apakah fitur aktif untuk user tertentu (percentage rollout)
     */
    public static function isEnabledForUser(string $featureName, int $userId): bool
    {
        // Jika fitur aktif global, aktif untuk semua user
        if (self::isEnabled($featureName)) {
            return true;
        }

        // Jika fitur dalam mode "partial rollout"
        $percentageKey = 'feature_' . $featureName . '_percentage';
        $percentage = (int) self::getModel()->getVal($percentageKey, '0');

        if ($percentage <= 0) {
            return false;
        }

        if ($percentage >= 100) {
            return true;
        }

        // Deterministic hash untuk konsistensi per user
        $hash = crc32($featureName . '_' . $userId);
        return ($hash % 100) < $percentage;
    }

    /**
     * Aktifkan fitur (update database)
     */
    public static function enable(string $featureName): void
    {
        self::getModel()->setVal('feature_' . $featureName, '1');
        self::clearCache();
    }

    /**
     * Nonaktifkan fitur (update database)
     */
    public static function disable(string $featureName): void
    {
        self::getModel()->setVal('feature_' . $featureName, '0');
        self::clearCache();
    }

    /**
     * Set percentage rollout (0-100)
     */
    public static function setPercentage(string $featureName, int $percentage): void
    {
        self::getModel()->setVal('feature_' . $featureName . '_percentage', (string) max(0, min(100, $percentage)));
        self::clearCache();
    }

    /**
     * Clear cache (call after toggling)
     */
    public static function clearCache(): void
    {
        self::$cache = null;
    }

    /**
     * Dapatkan semua feature flags aktif
     */
    public static function getAllEnabled(): array
    {
        $db = \Config\Database::connect();
        $rows = $db->table('pengaturan_sistem')
            ->like('kunci', 'feature_%')
            ->where('nilai', '1')
            ->get()
            ->getResultArray();

        $features = [];
        foreach ($rows as $row) {
            $featureName = str_replace('feature_', '', $row['kunci']);
            $features[] = $featureName;
        }
        return $features;
    }
}
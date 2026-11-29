<?php

declare(strict_types=1);

namespace App\Services\Core;

/**
 * Lightweight Event Dispatcher (Observer Pattern)
 * 
 * Decouple sistem dengan event-driven architecture.
 * Contoh: Saat denda dibayar, trigger event yang akan:
 * - Update saldo kas
 * - Buat nota
 * - Kirim WhatsApp
 * - Invalidate cache
 * 
 * Tanpa event: Service A harus panggil Service B, C, D (tight coupling)
 * Dengan event: Service A trigger event, listener B, C, D react (loose coupling)
 */
class EventDispatcher
{
    private static array $listeners = [];

    /**
     * Register listener untuk event
     */
    public static function listen(string $event, callable $callback): void
    {
        self::$listeners[$event][] = $callback;
    }

    /**
     * Trigger event dengan data
     */
    public static function dispatch(string $event, array $data = []): void
    {
        if (!isset(self::$listeners[$event])) {
            return;
        }

        foreach (self::$listeners[$event] as $callback) {
            try {
                $callback($data);
            } catch (\Exception $e) {
                log_message('error', "Event listener error for {$event}: " . $e->getMessage());
            }
        }
    }

    /**
     * Hapus semua listener untuk event
     */
    public static function forget(string $event): void
    {
        unset(self::$listeners[$event]);
    }

    /**
     * Cek apakah ada listener untuk event
     */
    public static function hasListeners(string $event): bool
    {
        return isset(self::$listeners[$event]) && count(self::$listeners[$event]) > 0;
    }
}

/*
 * CONTOH PENGGUNAAN:
 * 
 * // Daftarkan listener (di bootstrap atau service provider)
 * EventDispatcher::listen('denda.dibayar', function($data) {
 *     $notaService = new NotaService();
 *     $notaService->buatNotaDenda($data);
 * });
 * 
 * EventDispatcher::listen('denda.dibayar', function($data) {
 *     $waService = new WhatsAppService();
 *     $waService->kirimNotifikasi($data['anggota_id'], "Denda Anda sebesar Rp {$data['jumlah']} telah dibayar.");
 * });
 * 
 * EventDispatcher::listen('denda.dibayar', function($data) {
 *     $cache = service('cache');
 *     $cache->delete('denda_belum_bayar_semua');
 * });
 * 
 * // Trigger event (di DendaService)
 * EventDispatcher::dispatch('denda.dibayar', [
 *     'anggota_id' => $anggotaId,
 *     'jumlah' => $jumlahBayar,
 *     'denda_ids' => $updatedIds,
 * ]);
 */
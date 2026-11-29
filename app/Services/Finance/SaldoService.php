<?php namespace App\Services\Finance;

use App\Models\Master\AnggotaModel;

class SaldoService
{
    protected $anggotaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    public function getSaldoAnggota(int $anggotaId): array
    {
        $m = $this->anggotaModel->find($anggotaId);
        if (!$m) {
            return [
                'saldo_kredit' => 0.0,
                'total_denda_belum_bayar' => 0,
                'total_denda_sudah_bayar' => 0,
                'sisa_pinjaman' => 0,
                'saldo_total' => 0.0,
            ];
        }

        return [
            'saldo_kredit' => (float) ($m['saldo_kredit'] ?? 0),
            'total_denda_belum_bayar' => (int) ($m['total_denda_belum_bayar'] ?? 0),
            'total_denda_sudah_bayar' => (int) ($m['total_denda_sudah_bayar'] ?? 0),
            'sisa_pinjaman' => (int) ($m['sisa_pinjaman'] ?? 0),
            'saldo_total' => (float) ($m['saldo_total'] ?? 0),
        ];
    }

    public function applyDelta(int $anggotaId, array $delta): array
    {
        $before = $this->getSaldoAnggota($anggotaId);

        $after = [
            'saldo_kredit' => $before['saldo_kredit'] + (float) ($delta['saldo_kredit'] ?? 0),
            'total_denda_belum_bayar' => $before['total_denda_belum_bayar'] + (int) ($delta['total_denda_belum_bayar'] ?? 0),
            'total_denda_sudah_bayar' => $before['total_denda_sudah_bayar'] + (int) ($delta['total_denda_sudah_bayar'] ?? 0),
            'sisa_pinjaman' => $before['sisa_pinjaman'] + (int) ($delta['sisa_pinjaman'] ?? 0),
        ];
        
        // FIX: Rumus yang benar untuk saldo_total
        // saldo_total = saldo_kredit - total_denda_belum_bayar - sisa_pinjaman
        // Denda yang sudah dibayar sudah masuk ke saldo_kredit, jadi tidak perlu dikurangi lagi
        $after['saldo_total'] = $after['saldo_kredit'] - $after['total_denda_belum_bayar'] - $after['sisa_pinjaman'];

        $this->anggotaModel->update($anggotaId, [
            'saldo_kredit' => $after['saldo_kredit'],
            'total_denda_belum_bayar' => $after['total_denda_belum_bayar'],
            'total_denda_sudah_bayar' => $after['total_denda_sudah_bayar'],
            'sisa_pinjaman' => $after['sisa_pinjaman'],
            'saldo_total' => $after['saldo_total'],
            'last_transaction_date' => date('Y-m-d H:i:s'),
        ]);

        return ['before' => $before, 'after' => $after];
    }
}

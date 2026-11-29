<?php namespace App\Services\Finance;

use App\Models\Finance\RiwayatTransaksiAnggotaModel;

class RiwayatService
{
    protected $model;

    public function __construct()
    {
        $this->model = new RiwayatTransaksiAnggotaModel();
    }

    public function catat(array $data): int
    {
        $payload = [
            'anggota_id' => $data['anggota_id'],
            'transaksi_keuangan_id' => $data['transaksi_keuangan_id'] ?? null,
            'nota_id' => $data['nota_id'] ?? null,
            'jenis_transaksi' => $data['jenis_transaksi'],
            'nominal' => $data['nominal'],
            'saldo_sebelum' => $data['saldo_sebelum'] ?? 0,
            'saldo_sesudah' => $data['saldo_sesudah'] ?? 0,
            'denda_dibayar' => $data['denda_dibayar'] ?? 0,
            'pinjaman_dibayar' => $data['pinjaman_dibayar'] ?? 0,
            'keterangan' => $data['keterangan'] ?? null,
            'dibuat_oleh' => $data['dibuat_oleh'] ?? null,
            'created_at' => $data['created_at'] ?? date('Y-m-d H:i:s'),
        ];

        return (int) $this->model->insert($payload, true);
    }
}

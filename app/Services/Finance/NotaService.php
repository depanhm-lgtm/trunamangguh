<?php namespace App\Services\Finance;

use App\Models\Finance\NotaModel;
use App\Services\Core\PembuatKode;

class NotaService
{
    protected $notaModel;

    public function __construct()
    {
        $this->notaModel = new NotaModel();
    }

    public function generate(array $data): int
    {
        $payload = [
            'kode_nota' => $data['kode_nota'] ?? PembuatKode::generate('NOTA', 'nota', 'kode_nota'),
            'nomor_struk' => $data['nomor_struk'] ?? PembuatKode::generateStruk(),
            'tanggal_nota' => $data['tanggal_nota'] ?? date('Y-m-d'),
            'jenis_nota' => $data['jenis_nota'] ?? 'umum',
            'total_nominal' => $data['total_nominal'] ?? 0,
            'total_bruto' => $data['total_bruto'] ?? null,
            'pajak_persen' => $data['pajak_persen'] ?? null,
            'pajak_nominal' => $data['pajak_nominal'] ?? 0,
            'potongan_admin' => $data['potongan_admin'] ?? 0,
            'potongan_lain' => $data['potongan_lain'] ?? 0,
            'total_netto' => $data['total_netto'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
            'status' => $data['status'] ?? 'selesai',
            'dibuat_oleh' => $data['dibuat_oleh'] ?? null,
            'anggota_id' => $data['anggota_id'] ?? null,
            'transaksi_keuangan_id' => $data['transaksi_keuangan_id'] ?? null,
            'pinjaman_id' => $data['pinjaman_id'] ?? null,
            'kehadiran_rotasi_id' => $data['kehadiran_rotasi_id'] ?? null,
            'saldo_sebelum' => $data['saldo_sebelum'] ?? null,
            'saldo_sesudah' => $data['saldo_sesudah'] ?? null,
            'file_path' => $data['file_path'] ?? null,
        ];

        return (int) $this->notaModel->insert($payload, true);
    }
}
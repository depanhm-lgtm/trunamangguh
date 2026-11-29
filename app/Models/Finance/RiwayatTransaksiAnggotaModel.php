<?php namespace App\Models\Finance;

use CodeIgniter\Model;

class RiwayatTransaksiAnggotaModel extends Model
{
    protected $table = 'riwayat_transaksi_anggota';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;

    protected $allowedFields = [
        'anggota_id',
        'transaksi_keuangan_id',
        'nota_id',
        'jenis_transaksi',
        'nominal',
        'saldo_sebelum',
        'saldo_sesudah',
        'denda_dibayar',
        'pinjaman_dibayar',
        'keterangan',
        'dibuat_oleh',
        'created_at',
    ];
}


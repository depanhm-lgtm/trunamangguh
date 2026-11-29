<?php namespace App\Models\Finance;

use CodeIgniter\Model;

class NotaModel extends Model
{
    protected $table = 'nota';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'kode_nota', 'nomor_struk', 'anggota_id', 
        'jenis_transaksi', 'jumlah', 'status',
        'tanggal_nota', 'jenis_nota', 'total_nominal', 'keterangan', 'dibuat_oleh',
        'transaksi_keuangan_id', 'pinjaman_id', 'kehadiran_rotasi_id',
        'saldo_sebelum', 'saldo_sesudah', 'file_path'
        , 'total_bruto', 'pajak_persen', 'pajak_nominal', 'potongan_admin', 'potongan_lain', 'total_netto'
    ];
}

<?php namespace App\Models\Finance;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'anggota_id', 'pinjaman_id', 'jumlah_pembayaran', 
        'jenis_pembayaran', 'tanggal_pembayaran', 'deskripsi', 
        'jumlah_denda', 'total_pembayaran'
    ];
}

<?php namespace App\Models\Finance;

use CodeIgniter\Model;

class PinjamanModel extends Model
{
    protected $table = 'pinjaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'kode_pinjaman', 'anggota_id', 'pemberi_pinjaman_id',
        'jumlah_pinjaman', 'jumlah_pembayaran', 'sisa_tagihan', 
        'status', 'tanggal_transaksi'
    ];
}

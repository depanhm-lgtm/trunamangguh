<?php namespace App\Models\Attendance;

use CodeIgniter\Model;

class KehadiranKegiatanModel extends Model
{
    protected $table = 'kehadiran_kegiatan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'kode_kehadiran', 'anggota_id', 'kegiatan_id',
        'status_kehadiran', 'jumlah_denda', 'jumlah_dibayar', 'sisa',
        'status_pembayaran'
    ];
}

<?php namespace App\Models\Attendance;

use CodeIgniter\Model;

class KehadiranRotasiModel extends Model
{
    protected $table = 'kehadiran_rotasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Soft delete disabled due to missing deleted_at column
    protected $useSoftDeletes = false;
    // protected $deletedField = 'deleted_at';
    
    protected $allowedFields = [
        'kode_kehadiran', 'rotasi_id', 'status_kehadiran',
        'streak_absen', 'pengali', 'jumlah_denda',
        'jumlah_dibayar', 'sisa', 'status_pembayaran', 'dibuat_oleh'
    ];
}

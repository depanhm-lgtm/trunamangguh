<?php namespace App\Models\Rotation;

use CodeIgniter\Model;

class JadwalRotasiModel extends Model
{
    protected $table = 'jadwal_rotasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'kode_rotasi', 'jenis_rotasi_kode', 'tanggal_rotasi', 
        'kuota', 'denda_dasar', 'status', 'dibuat_oleh',
        'auto_pengganti', 'maks_pengganti',
        'mode_grup', 'jumlah_grup', 'grup_ke'
        , 'sesi_ke'
    ];
}

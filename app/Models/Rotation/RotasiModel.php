<?php namespace App\Models\Rotation;

use CodeIgniter\Model;

class RotasiModel extends Model
{
    protected $table = 'rotasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'kode_penugasan', 'jadwal_rotasi_id', 'anggota_id', 
        'nomor_absen_saatiitu', 'status', 'denda_diperoleh',
        'is_pengganti', 'urutan_pengganti', 'grup_ke'
    ];
}

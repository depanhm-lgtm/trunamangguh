<?php namespace App\Models\Rotation;

use CodeIgniter\Model;

class JenisRotasiModel extends Model
{
    protected $table = 'jenis_rotasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'kode_jenis', 'nama', 'denda_dasar', 
        'maksimal_kelipatan', 'aktif'
    ];
}

<?php namespace App\Models\Attendance;

use CodeIgniter\Model;

class CatatanPesuanModel extends Model
{
    protected $table = 'catatan_pesuan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'rotasi_id', 'catatan_barang', 'dibawa', 
        'pengali', 'dibuat_oleh'
    ];
}

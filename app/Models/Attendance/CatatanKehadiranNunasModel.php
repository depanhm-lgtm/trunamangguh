<?php namespace App\Models\Attendance;

use CodeIgniter\Model;

class CatatanKehadiranNunasModel extends Model
{
    protected $table = 'catatan_kehadiran_nunas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'rotasi_id',
        'catatan',
        'dibuat_oleh',
    ];
}


<?php namespace App\Models\Attendance;

use CodeIgniter\Model;

class CatatanKehadiranKegiatanModel extends Model
{
    protected $table = 'catatan_kehadiran_kegiatan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'anggota_id',
        'kegiatan_id',
        'catatan',
        'dibuat_oleh',
    ];
}


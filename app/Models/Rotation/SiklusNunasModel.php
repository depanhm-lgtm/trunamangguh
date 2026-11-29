<?php

namespace App\Models\Rotation;

use CodeIgniter\Model;

class SiklusNunasModel extends Model
{
    protected $table            = 'siklus_nunas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'kode_siklus', 'tanggal_mulai', 'tanggal_selesai',
        'total_jadwal', 'total_hadir', 'denda_tertinggi', 'status'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

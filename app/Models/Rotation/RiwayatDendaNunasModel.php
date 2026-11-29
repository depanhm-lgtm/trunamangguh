<?php

namespace App\Models\Rotation;

use CodeIgniter\Model;

class RiwayatDendaNunasModel extends Model
{
    protected $table            = 'riwayat_denda_nunas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'siklus_nunas_id', 'rotasi_id', 'anggota_id',
        'urutan_dalam_siklus', 'denda_dasar', 'denda_aktual',
        'status_kehadiran', 'created_at'
    ];
    protected $useTimestamps = false;
    protected $returnType    = 'array';
}

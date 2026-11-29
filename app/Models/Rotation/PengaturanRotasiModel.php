<?php

namespace App\Models\Rotation;

use CodeIgniter\Model;

class PengaturanRotasiModel extends Model
{
    protected $table            = 'pengaturan_rotasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'jenis_rotasi_kode', 'nama', 'denda_dasar', 'kuota_default',
        'dengan_eskalasi', 'tipe_eskalasi', 'multiplier_eskalasi',
        'maksimal_kelipatan', 'harus_membawa_item', 'nama_item', 'aktif'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

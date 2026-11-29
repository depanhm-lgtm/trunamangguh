<?php

namespace App\Models\Rotation;

use CodeIgniter\Model;

class ItemRotasiModel extends Model
{
    protected $table            = 'item_rotasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'rotasi_id', 'jenis_item', 'nama_item',
        'jumlah_wajib', 'dibawa', 'catatan', 'denda_dilipat'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

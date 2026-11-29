<?php namespace App\Models\Rotation;

use CodeIgniter\Model;

class PenunjukRotasiModel extends Model
{
    protected $table = 'penunjuk_rotasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'jenis_rotasi_kode', 'anggota_id_terakhir', 'nomor_absen_terakhir'
    ];
}

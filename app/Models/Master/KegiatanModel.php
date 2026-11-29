<?php namespace App\Models\Master;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $allowedFields = [
        'kode_kegiatan', 'nama_kegiatan', 'lokasi', 
        'tanggal_kegiatan', 'jenis_kegiatan', 'denda_standar', 
        'status', 'dikunci'
    ];
}

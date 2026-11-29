<?php namespace App\Models\Member;

use CodeIgniter\Model;

class RiwayatSayyeModel extends Model
{
    protected $table = 'riwayat_sayye';
    protected $primaryKey = 'id';
    protected $allowedFields = ['anggota_id', 'sayye_lama', 'sayye_baru', 'alasan', 'dibuat_oleh'];
}

<?php namespace App\Models\System;

use CodeIgniter\Model;

class PenggunaSistemModel extends Model
{
    protected $table = 'pengguna_sistem';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $useSoftDeletes = true;
    
    protected $allowedFields = [
        'nama_pengguna', 'kata_sandi', 'peran', 
        'anggota_id', 'aktif'
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['kata_sandi'])) {
            $data['data']['kata_sandi'] = password_hash($data['data']['kata_sandi'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}

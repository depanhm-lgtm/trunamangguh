<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class MasterJenisKegiatanModel extends Model
{
    protected $table            = 'master_jenis_kegiatan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['nama', 'keterangan', 'denda_default', 'status'];
}

<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class MasterKategoriKeuanganModel extends Model
{
    protected $table            = 'master_kategori_keuangan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['nama', 'jenis', 'status'];
}

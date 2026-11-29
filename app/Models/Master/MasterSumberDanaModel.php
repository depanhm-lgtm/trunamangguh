<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class MasterSumberDanaModel extends Model
{
    protected $table            = 'master_sumber_dana';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['nama', 'nomor_rekening', 'saldo_awal', 'status'];
}

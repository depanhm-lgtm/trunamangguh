<?php

namespace App\Models\System;

use CodeIgniter\Model;

class PengaturanSistemModel extends Model
{
    protected $table            = 'pengaturan_sistem';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kunci', 'nilai', 'tipe', 'kategori', 'deskripsi'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get value by key
     */
    public function getVal($key, $default = null)
    {
        $item = $this->where('kunci', $key)->first();
        if (!$item) return $default;

        // Cast based on type
        switch ($item['tipe']) {
            case 'number': return (float)$item['nilai'];
            case 'boolean': return filter_var($item['nilai'], FILTER_VALIDATE_BOOLEAN);
            case 'json': return json_decode($item['nilai'], true);
            default: return $item['nilai'];
        }
    }

    /**
     * Set value by key (insert or update)
     */
    public function setVal(string $key, $value): bool
    {
        $existing = $this->where('kunci', $key)->first();
        if ($existing) {
            return $this->update($existing['id'], ['nilai' => $value]);
        }
        return (bool) $this->insert([
            'kunci' => $key,
            'nilai' => $value,
            'tipe'  => 'string',
        ]);
    }
}

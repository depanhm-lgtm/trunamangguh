<?php namespace App\Models\Attendance;

use CodeIgniter\Model;

class DendaAmbuTrackingModel extends Model
{
    protected $table = 'denda_ambu_tracking';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'anggota_id',
        'rotasi_id',
        'jumlah_ambu_dibutuhkan',
        'status_pembawaan',
        'denda_ambu',
        'urutan_ketidakhadiran',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'anggota_id' => 'required|numeric',
        'rotasi_id' => 'required|numeric',
        'status_pembawaan' => 'required|in_list[membawa,tidak_membawa,pending]',
        'denda_ambu' => 'required|numeric',
        'urutan_ketidakhadiran' => 'required|numeric'
    ];

    protected $validationMessages = [
        'anggota_id' => [
            'required' => 'ID anggota wajib diisi',
            'numeric' => 'ID anggota harus berupa angka'
        ],
        'rotasi_id' => [
            'required' => 'ID rotasi wajib diisi',
            'numeric' => 'ID rotasi harus berupa angka'
        ],
        'status_pembawaan' => [
            'required' => 'Status pembawaan wajib diisi',
            'in_list' => 'Status pembawaan tidak valid'
        ]
    ];
}

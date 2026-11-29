<?php

declare(strict_types=1);

namespace App\Models\System;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table = 'audit_log';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    // Set by database migration if not exists
    protected $allowedFields = [
        'user_id',
        'username',
        'action',
        'entity_type',
        'entity_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';

    // Action types
    public const ACTION_CREATE = 'create';
    public const ACTION_UPDATE = 'update';
    public const ACTION_DELETE = 'delete';
    public const ACTION_LOGIN = 'login';
    public const ACTION_LOGOUT = 'logout';
    public const ACTION_ACCESS = 'access';
    public const ACTION_EXPORT = 'export';
    public const ACTION_PAYMENT = 'payment';

    // Entity types
    public const ENTITY_ANGGOTA = 'anggota';
    public const ENTITY_KEGIATAN = 'kegiatan';
    public const ENTITY_ROTASI = 'rotasi';
    public const ENTITY_TRANSAKSI = 'transaksi';
    public const ENTITY_DENDA = 'denda';
    public const ENTITY_PINJAMAN = 'pinjaman';
    public const ENTITY_PENGGUNA = 'pengguna';

    /**
     * Log an audit event
     */
    public function log(
        ?int $userId,
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $username = null
    ): int {
        $data = [
            'user_id' => $userId,
            'username' => $username ?? ($userId ? session()->get('username') : 'anonymous'),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => service('request')->getUserAgent()->getAgentString(),
        ];

        return (int) $this->insert($data);
    }

    /**
     * Get audit logs for a specific entity
     */
    public function getEntityHistory(string $entityType, int $entityId, int $limit = 50): array
    {
        return $this->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get audit logs by user
     */
    public function getUserActivity(int $userId, int $limit = 100): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get recent audit logs
     */
    public function getRecentLogs(int $limit = 100): array
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Search audit logs
     * SECURITY: Semua input divalidasi sebelum digunakan dalam query
     */
    public function search(
        ?string $action = null,
        ?string $entityType = null,
        ?int $userId = null,
        ?string $fromDate = null,
        ?string $toDate = null,
        int $limit = 100
    ): array {
        // SECURITY: Validasi dan sanitize input
        $action = $action ? preg_replace('/[^a-z_]/', '', strtolower($action)) : null;
        $entityType = $entityType ? preg_replace('/[^a-z_]/', '', strtolower($entityType)) : null;
        $userId = $userId && $userId > 0 ? (int) $userId : null;
        $limit = max(1, min(1000, (int) $limit));
        
        // SECURITY: Validasi format tanggal
        $fromDateValid = null;
        if ($fromDate) {
            $parsed = \DateTime::createFromFormat('Y-m-d', $fromDate);
            if ($parsed && $parsed->format('Y-m-d') === $fromDate) {
                $fromDateValid = $fromDate;
            }
        }
        
        $toDateValid = null;
        if ($toDate) {
            $parsed = \DateTime::createFromFormat('Y-m-d', $toDate);
            if ($parsed && $parsed->format('Y-m-d') === $toDate) {
                $toDateValid = $toDate . ' 23:59:59';
            }
        }
        
        $builder = $this->builder();

        if ($action) {
            $builder->where('action', $action);
        }
        if ($entityType) {
            $builder->where('entity_type', $entityType);
        }
        if ($userId) {
            $builder->where('user_id', $userId);
        }
        if ($fromDateValid) {
            $builder->where('created_at >=', $fromDateValid);
        }
        if ($toDateValid) {
            $builder->where('created_at <=', $toDateValid);
        }

        return $builder->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}

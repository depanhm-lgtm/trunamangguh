<?php

declare(strict_types=1);

namespace App\Services\Core;

use App\Models\System\AuditLogModel;

/**
 * Service for recording audit trail / activity logs
 */
class AuditService
{
    protected AuditLogModel $auditLogModel;

    public function __construct()
    {
        $this->auditLogModel = new AuditLogModel();
    }

    /**
     * Log a create action
     */
    public function logCreate(
        string $entityType,
        int $entityId,
        array $data,
        ?int $userId = null
    ): int {
        return $this->auditLogModel->log(
            $userId,
            AuditLogModel::ACTION_CREATE,
            $entityType,
            $entityId,
            null,
            $data
        );
    }

    /**
     * Log an update action with old/new values
     */
    public function logUpdate(
        string $entityType,
        int $entityId,
        array $oldValues,
        array $newValues,
        ?int $userId = null
    ): int {
        // Only log changed fields
        $changed = [];
        foreach ($newValues as $key => $newVal) {
            $oldVal = $oldValues[$key] ?? null;
            if ($oldVal !== $newVal) {
                $changed[$key] = [
                    'from' => $oldVal,
                    'to' => $newVal,
                ];
            }
        }

        return $this->auditLogModel->log(
            $userId,
            AuditLogModel::ACTION_UPDATE,
            $entityType,
            $entityId,
            $oldValues,
            $changed
        );
    }

    /**
     * Log a delete action
     */
    public function logDelete(
        string $entityType,
        int $entityId,
        array $deletedData,
        ?int $userId = null
    ): int {
        return $this->auditLogModel->log(
            $userId,
            AuditLogModel::ACTION_DELETE,
            $entityType,
            $entityId,
            $deletedData,
            null
        );
    }

    /**
     * Log a login action
     */
    public function logLogin(int $userId, string $username): int
    {
        return $this->auditLogModel->log(
            $userId,
            AuditLogModel::ACTION_LOGIN,
            AuditLogModel::ENTITY_PENGGUNA,
            $userId,
            null,
            ['username' => $username]
        );
    }

    /**
     * Log a logout action
     */
    public function logLogout(int $userId): int
    {
        return $this->auditLogModel->log(
            $userId,
            AuditLogModel::ACTION_LOGOUT,
            AuditLogModel::ENTITY_PENGGUNA,
            $userId
        );
    }

    /**
     * Log an export action
     */
    public function logExport(
        string $exportType,
        ?int $userId = null,
        ?array $filters = null
    ): int {
        return $this->auditLogModel->log(
            $userId,
            AuditLogModel::ACTION_EXPORT,
            $exportType,
            null,
            null,
            $filters
        );
    }

    /**
     * Log a payment action
     */
    public function logPayment(
        string $entityType,
        int $entityId,
        float $amount,
        ?int $userId = null
    ): int {
        return $this->auditLogModel->log(
            $userId,
            AuditLogModel::ACTION_PAYMENT,
            $entityType,
            $entityId,
            null,
            ['amount' => $amount]
        );
    }

    /**
     * Get entity history
     */
    public function getEntityHistory(string $entityType, int $entityId): array
    {
        return $this->auditLogModel->getEntityHistory($entityType, $entityId);
    }

    /**
     * Get user activity
     */
    public function getUserActivity(int $userId): array
    {
        return $this->auditLogModel->getUserActivity($userId);
    }

    /**
     * Get recent activity
     */
    public function getRecentActivity(int $limit = 100): array
    {
        return $this->auditLogModel->getRecentLogs($limit);
    }
}

<?php

namespace App\Traits;

use App\Services\Core\AuditService;

/**
 * Trait untuk integrasi audit logging di Controller
 * Gunakan trait ini di controller yang butuh audit trail
 */
trait Auditable
{
    protected AuditService $auditService;

    /**
     * Inisialisasi audit service
     */
    protected function initAudit(): void
    {
        $this->auditService = new AuditService();
    }

    /**
     * Log create action
     */
    protected function logCreate(string $entityType, int $entityId, array $data): int
    {
        if (!isset($this->auditService)) {
            $this->initAudit();
        }
        return $this->auditService->logCreate($entityType, $entityId, $data, $this->getCurrentUserId());
    }

    /**
     * Log update action
     */
    protected function logUpdate(string $entityType, int $entityId, array $oldValues, array $newValues): int
    {
        if (!isset($this->auditService)) {
            $this->initAudit();
        }
        return $this->auditService->logUpdate($entityType, $entityId, $oldValues, $newValues, $this->getCurrentUserId());
    }

    /**
     * Log delete action
     */
    protected function logDelete(string $entityType, int $entityId, array $deletedData): int
    {
        if (!isset($this->auditService)) {
            $this->initAudit();
        }
        return $this->auditService->logDelete($entityType, $entityId, $deletedData, $this->getCurrentUserId());
    }

    /**
     * Log payment action
     */
    protected function logPayment(string $entityType, int $entityId, float $amount): int
    {
        if (!isset($this->auditService)) {
            $this->initAudit();
        }
        return $this->auditService->logPayment($entityType, $entityId, $amount, $this->getCurrentUserId());
    }

    /**
     * Log access/action
     */
    protected function logAccess(string $entityType, ?int $entityId = null, ?array $data = null): int
    {
        if (!isset($this->auditService)) {
            $this->initAudit();
        }
        if (!isset($this->auditService)) {
            return 0;
        }
        
        $userId = $this->getCurrentUserId();
        return $this->auditService->log(
            $userId,
            \App\Models\System\AuditLogModel::ACTION_ACCESS,
            $entityType,
            $entityId,
            null,
            $data
        );
    }
}

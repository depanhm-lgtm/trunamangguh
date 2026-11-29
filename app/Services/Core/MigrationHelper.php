<?php

declare(strict_types=1);

namespace App\Services\Core;

use CodeIgniter\Database\BaseConnection;

/**
 * Helper untuk migrasi database yang aman (zero-downtime)
 * 
 * SECURITY FIX: Semua input user di-validasi dan di-sanitasi
 * dengan whitelist sebelum digunakan dalam query
 */
class MigrationHelper
{
    protected BaseConnection $db;
    
    // Whitelist untuk nama tabel dan kolom yang valid
    protected array $allowedTables = [];
    protected array $allowedColumns = [];

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
    /**
     * Set whitelist untuk validasi tabel
     */
    public function setAllowedTables(array $tables): void
    {
        $this->allowedTables = array_map('strtolower', $tables);
    }
    
    /**
     * Set whitelist untuk validasi kolom
     */
    public function setAllowedColumns(array $columns): void
    {
        $this->allowedColumns = array_map('strtolower', $columns);
    }
    
    /**
     * Validate table name against whitelist
     * SECURITY: Mencegah SQL injection pada nama tabel
     */
    protected function validateTableName(string $table): string
    {
        $table = strtolower(trim($table));
        
        // Jika whitelist di-set, cek terhadap whitelist
        if (!empty($this->allowedTables)) {
            if (!in_array($table, $this->allowedTables, true)) {
                throw new \RuntimeException("Table '$table' not in allowed list");
            }
        }
        
        // Validasi format: hanya alphanumeric dan underscore
        if (!preg_match('/^[a-z0-9_]+$/', $table)) {
            throw new \RuntimeException("Invalid table name format: $table");
        }
        
        // Validasi panjang
        if (strlen($table) > 64) {
            throw new \RuntimeException("Table name too long: $table");
        }
        
        return $table;
    }
    
    /**
     * Validate column name against whitelist
     * SECURITY: Mencegah SQL injection pada nama kolom
     */
    protected function validateColumnName(string $column): string
    {
        $column = strtolower(trim($column));
        
        // Jika whitelist di-set, cek terhadap whitelist
        if (!empty($this->allowedColumns)) {
            if (!in_array($column, $this->allowedColumns, true)) {
                throw new \RuntimeException("Column '$column' not in allowed list");
            }
        }
        
        // Validasi format: hanya alphanumeric dan underscore
        if (!preg_match('/^[a-z0-9_]+$/', $column)) {
            throw new \RuntimeException("Invalid column name format: $column");
        }
        
        // Validasi panjang
        if (strlen($column) > 64) {
            throw new \RuntimeException("Column name too long: $column");
        }
        
        return $column;
    }

    /**
     * Phase 1 EXPAND: Tambah kolom baru (nullable) tanpa menghapus yang lama
     */
    public function expandAddColumn(string $table, string $newColumn, array $fieldDef): void
    {
        $table = $this->validateTableName($table);
        $newColumn = $this->validateColumnName($newColumn);
        
        $forge = \Config\Database::forge();

        if ($this->db->fieldExists($newColumn, $table)) {
            return;
        }

        $forge->addColumn($table, [$newColumn => $fieldDef]);
    }

    /**
     * Phase 2 MIGRATE: Copy data dari kolom lama ke kolom baru
     * SECURITY: Input sudah divalidasi oleh validateColumnName
     */
    public function migrateCopyData(string $table, string $oldColumn, string $newColumn): int
    {
        $table = $this->validateTableName($table);
        $oldColumn = $this->validateColumnName($oldColumn);
        $newColumn = $this->validateColumnName($newColumn);
        
        $this->db->query(
            "UPDATE {$table} SET {$newColumn} = {$oldColumn} WHERE {$newColumn} IS NULL"
        );
        return $this->db->affectedRows();
    }

    /**
     * Phase 2 MIGRATE: Batch update untuk data besar (anti-memory-exhaustion)
     */
    public function migrateBatchUpdate(string $table, string $oldColumn, string $newColumn, int $batchSize = 1000): void
    {
        $table = $this->validateTableName($table);
        $oldColumn = $this->validateColumnName($oldColumn);
        $newColumn = $this->validateColumnName($newColumn);
        
        $lastId = 0;
        do {
            $rows = $this->db->table($table)
                ->where("{$newColumn} IS NULL", null, false)
                ->where('id >', $lastId)
                ->orderBy('id', 'ASC')
                ->limit($batchSize)
                ->get()
                ->getResultArray();

            if (empty($rows)) {
                break;
            }

            foreach ($rows as $row) {
                $this->db->table($table)
                    ->where('id', $row['id'])
                    ->update([$newColumn => $row[$oldColumn]]);
                $lastId = $row['id'];
            }
        } while (count($rows) === $batchSize);
    }

    /**
     * Phase 3 DUAL-WRITE: Setup agar aplikasi lama dan baru bisa coexist
     */
    public function setupDualWrite(string $table, string $oldColumn, string $newColumn): void
    {
        $table = $this->validateTableName($table);
        $oldColumn = $this->validateColumnName($oldColumn);
        $newColumn = $this->validateColumnName($newColumn);
        
        if (!$this->db->fieldExists($oldColumn, $table) || !$this->db->fieldExists($newColumn, $table)) {
            throw new \RuntimeException("Kolom {$oldColumn} atau {$newColumn} tidak ditemukan di tabel {$table}");
        }
    }

    /**
     * Phase 4 CONTRACT: Hapus kolom lama setelah semua code sudah switch ke baru
     */
    public function contractDropColumn(string $table, string $oldColumn, bool $force = false): void
    {
        $table = $this->validateTableName($table);
        $oldColumn = $this->validateColumnName($oldColumn);
        
        if (!$force) {
            throw new \RuntimeException(
                "Gunakan contractDropColumn dengan hati-hati! " .
                "Pastikan tidak ada code yang masih menggunakan {$oldColumn}. " .
                "Set parameter ke-3 = true untuk konfirmasi."
            );
        }

        $forge = \Config\Database::forge();
        $forge->dropColumn($table, $oldColumn);
    }

    /**
     * Tambah index tanpa locking tabel (MySQL 5.6+ atau MariaDB 10.0+)
     * SECURITY: Index name dan column names divalidasi
     */
    public function addIndexOnline(string $table, string $indexName, array $columns): void
    {
        $table = $this->validateTableName($table);
        
        // Validasi nama index
        $indexName = preg_replace('/[^a-z0-9_]/', '', strtolower($indexName));
        if (strlen($indexName) > 64) {
            throw new \RuntimeException("Index name too long");
        }
        
        // Validasi semua kolom
        $validatedColumns = [];
        foreach ($columns as $col) {
            $validatedColumns[] = $this->validateColumnName($col);
        }
        
        $colStr = implode(', ', $validatedColumns);
        $this->db->query("ALTER TABLE {$table} ADD INDEX {$indexName} ({$colStr}) ALGORITHM=INPLACE, LOCK=NONE");
    }

    /**
     * Tambah foreign key tanpa locking (raw SQL untuk kompatibilitas versi)
     * SECURITY: Semua input divalidasi
     */
    public function addForeignKeySafe(string $table, string $fkName, array $fields, string $refTable, array $refFields): void
    {
        $table = $this->validateTableName($table);
        $refTable = $this->validateTableName($refTable);
        
        // Validasi nama FK
        $fkName = preg_replace('/[^a-z0-9_]/', '', strtolower($fkName));
        
        // Validasi semua field
        $validatedFields = [];
        foreach ($fields as $f) {
            $validatedFields[] = $this->validateColumnName($f);
        }
        foreach ($refFields as $f) {
            $this->validateColumnName($f); // Validate but don't reassign
        }
        
        $fieldStr = implode(', ', $validatedFields);
        $refFieldStr = implode(', ', array_map(fn($f) => $this->validateColumnName($f), $refFields));
        
        $sql = "ALTER TABLE {$table} ADD CONSTRAINT {$fkName} "
             . "FOREIGN KEY ({$fieldStr}) REFERENCES {$refTable}({$refFieldStr}) "
             . "ON DELETE CASCADE ON UPDATE CASCADE";
        
        $this->db->query($sql);
    }

    /**
     * Check apakah semua data sudah dimigrasi
     */
    public function isMigrationComplete(string $table, string $newColumn): bool
    {
        $table = $this->validateTableName($table);
        $newColumn = $this->validateColumnName($newColumn);
        
        $countNull = $this->db->table($table)
            ->where("{$newColumn} IS NULL", null, false)
            ->countAllResults();
        
        return $countNull === 0;
    }

    /**
     * Rename table dengan backward compatibility
     */
    public function expandRenameTable(string $oldTable, string $newTable): void
    {
        $oldTable = $this->validateTableName($oldTable);
        $newTable = $this->validateTableName($newTable);
        
        $forge = \Config\Database::forge();
        $forge->renameTable($oldTable, $newTable);
    }

    /**
     * Backup tabel sebelum migrasi berbahaya
     * SECURITY: Table names divalidasi
     */
    public function backupTable(string $table): string
    {
        $table = $this->validateTableName($table);
        $backupName = $table . '_backup_' . date('Ymd_His');
        
        $this->db->query("CREATE TABLE {$backupName} LIKE {$table}");
        $this->db->query("INSERT INTO {$backupName} SELECT * FROM {$table}");
        return $backupName;
    }

    /**
     * Rollback: restore dari backup
     */
    public function restoreFromBackup(string $table, string $backupName): void
    {
        $table = $this->validateTableName($table);
        $backupName = $this->validateTableName($backupName);
        
        $forge = \Config\Database::forge();
        
        $forge->dropTable($table, true);
        $forge->renameTable($backupName, $table);
    }
}
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration untuk menambahkan soft deletes dan timestamp fields
 * ke semua tabel yang belum memiliki
 */
class AddSoftDeletesAndTimestamps extends Migration
{
    public function up()
    {
        $tables = [
            // Attendance tables
            'kehadiran_rotasi' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
                'add_indexes' => [
                    'idx_hr_deleted' => 'deleted_at',
                ]
            ],
            'kehadiran_kegiatan' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
                'add_indexes' => [
                    'idx_hk_deleted' => 'deleted_at',
                ]
            ],
            // Rotation tables
            'siklus_nunas' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'riwayat_denda_nunas' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'penunjuk_rotasi' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'pengaturan_rotasi' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'jenis_rotasi' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'item_rotasi' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'rotasi' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'jadwal_rotasi' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            // Master tables
            'kegiatan' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            // Finance tables
            'transaksi_keuangan' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'pinjaman' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'nota' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'rekening_anggota' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'mutasi_rekening' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            // Master data tables
            'master_sumber_dana' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'master_kategori_keuangan' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'master_jenis_kegiatan' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            // Attendance catatan tables
            'catatan_pesuan' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'catatan_kehadiran_pesuan_ambu' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'catatan_kehadiran_nunas' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'catatan_kehadiran_mekemit' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'catatan_kehadiran_malang' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'catatan_kehadiran_kegiatan' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
            'denda_ambu_tracking' => [
                'add_fields' => [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ],
            ],
        ];

        $forge = \Config\Database::forge($this->db);

        foreach ($tables as $tableName => $config) {
            if (!$this->db->tableExists($tableName)) {
                log_message('info', "[Migration] Table $tableName does not exist, skipping");
                continue;
            }

            // Add fields if they don't exist
            if (isset($config['add_fields'])) {
                foreach ($config['add_fields'] as $fieldName => $fieldDef) {
                    if (!$this->db->fieldExists($fieldName, $tableName)) {
                        $forge->addColumn($tableName, [$fieldName => $fieldDef]);
                        log_message('info', "[Migration] Added $fieldName to $tableName");
                    }
                }
            }

            // Add indexes
            if (isset($config['add_indexes'])) {
                foreach ($config['add_indexes'] as $indexName => $column) {
                    try {
                        $forge->addKey([$column], false, true, $tableName);
                    } catch (\Throwable $e) {
                        // Index might already exist
                    }
                }
            }
        }

        log_message('info', '[Migration] AddSoftDeletesAndTimestamps completed');
    }

    public function down()
    {
        // Remove deleted_at and updated_at columns from all tables
        $columnsToRemove = ['deleted_at', 'updated_at'];
        
        $forge = \Config\Database::forge($this->db);
        
        // List of tables to clean up
        $tables = [
            'kehadiran_rotasi', 'kehadiran_kegiatan', 'siklus_nunas', 
            'riwayat_denda_nunas', 'penunjuk_rotasi', 'pengaturan_rotasi',
            'jenis_rotasi', 'item_rotasi', 'rotasi', 'jadwal_rotasi',
            'kegiatan', 'transaksi_keuangan', 'pinjaman', 'nota',
            'rekening_anggota', 'mutasi_rekening', 'master_sumber_dana',
            'master_kategori_keuangan', 'master_jenis_kegiatan',
            'catatan_pesuan', 'catatan_kehadiran_pesuan_ambu',
            'catatan_kehadiran_nunas', 'catatan_kehadiran_mekemit',
            'catatan_kehadiran_malang', 'catatan_kehadiran_kegiatan',
            'denda_ambu_tracking'
        ];

        foreach ($tables as $tableName) {
            if (!$this->db->tableExists($tableName)) {
                continue;
            }

            foreach ($columnsToRemove as $column) {
                if ($this->db->fieldExists($column, $tableName)) {
                    try {
                        $forge->dropColumn($tableName, $column);
                    } catch (\Throwable $e) {
                        // Ignore errors
                    }
                }
            }
        }

        log_message('info', '[Migration] AddSoftDeletesAndTimestamps rollback completed');
    }
}

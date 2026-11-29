<?php

/**
 * Add Balance Sync Triggers Migration
 *
 * Creates database triggers to automatically synchronize denormalized
 * balance fields in the anggota table when financial transactions occur.
 * This prevents race conditions that can occur when using only service layer
 * for balance updates.
 *
 * Triggers created:
 * 1. tr_after_transaksi_keuangan_insert - Updates saldo_total on insert
 * 2. tr_after_transaksi_keuangan_update - Updates saldo_total on update (if amounts change)
 * 3. tr_after_transaksi_keuangan_delete - Decrements saldo_total on delete
 * 4. tr_after_keuangan_anggota_insert - Updates saldo_kredit on insert
 * 5. tr_after_keuangan_anggota_update - Updates saldo_kredit on update
 * 6. tr_after_keuangan_anggota_delete - Updates saldo_kredit on delete
 *
 * Run: php spark migrate
 */

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBalanceSyncTriggers extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $dbName = $db->getDatabase();

        // Drop existing triggers if they exist (for idempotency)
        $this->dropTriggers();

        // ============================================
        // TRIGGER 1: After INSERT on transaksi_keuangan
        // Syncs anggota.saldo_total when new financial transaction is added
        // ============================================
        $triggerSql1 = "
            CREATE TRIGGER tr_after_transaksi_keuangan_insert
            AFTER INSERT ON transaksi_keuangan
            FOR EACH ROW
            BEGIN
                -- Only update if anggota_id is set
                IF NEW.anggota_id IS NOT NULL THEN
                    -- Update saldo_total based on transaction type
                    IF NEW.jumlah_pemasukan > 0 THEN
                        UPDATE anggota
                        SET saldo_total = saldo_total + NEW.jumlah_pemasukan,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    ELSEIF NEW.jumlah_pengeluaran > 0 THEN
                        UPDATE anggota
                        SET saldo_total = saldo_total - NEW.jumlah_pengeluaran,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    END IF;
                END IF;
            END
        ";
        $db->query($triggerSql1);

        // ============================================
        // TRIGGER 2: After UPDATE on transaksi_keuangan
        // Syncs anggota.saldo_total when transaction is modified
        // ============================================
        $triggerSql2 = "
            CREATE TRIGGER tr_after_transaksi_keuangan_update
            AFTER UPDATE ON transaksi_keuangan
            FOR EACH ROW
            BEGIN
                -- Only update if anggota_id is set and amounts changed
                IF NEW.anggota_id IS NOT NULL THEN
                    -- Calculate difference for pemasukan
                    IF OLD.jumlah_pemasukan != NEW.jumlah_pemasukan THEN
                        UPDATE anggota
                        SET saldo_total = saldo_total - OLD.jumlah_pemasukan + NEW.jumlah_pemasukan,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    END IF;

                    -- Calculate difference for pengeluaran
                    IF OLD.jumlah_pengeluaran != NEW.jumlah_pengeluaran THEN
                        UPDATE anggota
                        SET saldo_total = saldo_total + OLD.jumlah_pengeluaran - NEW.jumlah_pengeluaran,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    END IF;
                END IF;
            END
        ";
        $db->query($triggerSql2);

        // ============================================
        // TRIGGER 3: After DELETE on transaksi_keuangan
        // Decrements anggota.saldo_total when transaction is deleted
        // ============================================
        $triggerSql3 = "
            CREATE TRIGGER tr_after_transaksi_keuangan_delete
            AFTER DELETE ON transaksi_keuangan
            FOR EACH ROW
            BEGIN
                -- Only update if anggota_id is set
                IF OLD.anggota_id IS NOT NULL THEN
                    IF OLD.jumlah_pemasukan > 0 THEN
                        UPDATE anggota
                        SET saldo_total = saldo_total - OLD.jumlah_pemasukan,
                            last_transaction_date = NOW()
                        WHERE id = OLD.anggota_id;
                    ELSEIF OLD.jumlah_pengeluaran > 0 THEN
                        UPDATE anggota
                        SET saldo_total = saldo_total + OLD.jumlah_pengeluaran,
                            last_transaction_date = NOW()
                        WHERE id = OLD.anggota_id;
                    END IF;
                END IF;
            END
        ";
        $db->query($triggerSql3);

        // ============================================
        // TRIGGER 4: After INSERT on keuangan_anggota
        // Syncs anggota.saldo_kredit when member financial entry is added
        // ============================================
        $triggerSql4 = "
            CREATE TRIGGER tr_after_keuangan_anggota_insert
            AFTER INSERT ON keuangan_anggota
            FOR EACH ROW
            BEGIN
                DECLARE v_jenis VARCHAR(50);
                DECLARE v_nominal DECIMAL(12,2);

                IF NEW.anggota_id IS NOT NULL THEN
                    SET v_jenis = NEW.jenis_transaksi;
                    SET v_nominal = ABS(NEW.nominal);

                    -- Update based on transaction type
                    IF v_jenis = 'pemasukan' THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit + v_nominal,
                            saldo_total = saldo_total + v_nominal,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    ELSEIF v_jenis IN ('pengeluaran', 'denda_kehadiran', 'denda_rotasi', 'denda_ambu', 'pinjaman') THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit - v_nominal,
                            saldo_total = saldo_total - v_nominal,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    END IF;
                END IF;
            END
        ";
        $db->query($triggerSql4);

        // ============================================
        // TRIGGER 5: After UPDATE on keuangan_anggota
        // Syncs anggota.saldo_kredit when member financial entry is modified
        // ============================================
        $triggerSql5 = "
            CREATE TRIGGER tr_after_keuangan_anggota_update
            AFTER UPDATE ON keuangan_anggota
            FOR EACH ROW
            BEGIN
                DECLARE v_old_nominal DECIMAL(12,2);
                DECLARE v_new_nominal DECIMAL(12,2);
                DECLARE v_old_jenis VARCHAR(50);
                DECLARE v_new_jenis VARCHAR(50);

                IF NEW.anggota_id IS NOT NULL THEN
                    SET v_old_nominal = ABS(OLD.nominal);
                    SET v_new_nominal = ABS(NEW.nominal);
                    SET v_old_jenis = OLD.jenis_transaksi;
                    SET v_new_jenis = NEW.jenis_transaksi;

                    -- Reverse old transaction effect
                    IF v_old_jenis = 'pemasukan' THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit - v_old_nominal,
                            saldo_total = saldo_total - v_old_nominal
                        WHERE id = NEW.anggota_id;
                    ELSEIF v_old_jenis IN ('pengeluaran', 'denda_kehadiran', 'denda_rotasi', 'denda_ambu', 'pinjaman') THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit + v_old_nominal,
                            saldo_total = saldo_total + v_old_nominal
                        WHERE id = NEW.anggota_id;
                    END IF;

                    -- Apply new transaction effect
                    IF v_new_jenis = 'pemasukan' THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit + v_new_nominal,
                            saldo_total = saldo_total + v_new_nominal,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    ELSEIF v_new_jenis IN ('pengeluaran', 'denda_kehadiran', 'denda_rotasi', 'denda_ambu', 'pinjaman') THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit - v_new_nominal,
                            saldo_total = saldo_total - v_new_nominal,
                            last_transaction_date = NOW()
                        WHERE id = NEW.anggota_id;
                    END IF;
                END IF;
            END
        ";
        $db->query($triggerSql5);

        // ============================================
        // TRIGGER 6: After DELETE on keuangan_anggota
        // Reverses anggota.saldo_kredit when member financial entry is deleted
        // ============================================
        $triggerSql6 = "
            CREATE TRIGGER tr_after_keuangan_anggota_delete
            AFTER DELETE ON keuangan_anggota
            FOR EACH ROW
            BEGIN
                DECLARE v_jenis VARCHAR(50);
                DECLARE v_nominal DECIMAL(12,2);

                IF OLD.anggota_id IS NOT NULL THEN
                    SET v_jenis = OLD.jenis_transaksi;
                    SET v_nominal = ABS(OLD.nominal);

                    -- Reverse the transaction effect
                    IF v_jenis = 'pemasukan' THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit - v_nominal,
                            saldo_total = saldo_total - v_nominal,
                            last_transaction_date = NOW()
                        WHERE id = OLD.anggota_id;
                    ELSEIF v_jenis IN ('pengeluaran', 'denda_kehadiran', 'denda_rotasi', 'denda_ambu', 'pinjaman') THEN
                        UPDATE anggota
                        SET saldo_kredit = saldo_kredit + v_nominal,
                            saldo_total = saldo_total + v_nominal,
                            last_transaction_date = NOW()
                        WHERE id = OLD.anggota_id;
                    END IF;
                END IF;
            END
        ";
        $db->query($triggerSql6);

        // ============================================
        // TRIGGER 7: After UPDATE on keuangan_anggota (sisa sync)
        // Updates anggota.total_denda_belum_bayar when fine payment is made
        // ============================================
        $triggerSql7 = "
            CREATE TRIGGER tr_after_keuangan_anggota_sisa_sync
            AFTER UPDATE ON keuangan_anggota
            FOR EACH ROW
            BEGIN
                IF (OLD.status_pembayaran != NEW.status_pembayaran OR OLD.sisa != NEW.sisa) THEN
                    -- Update fine payment counters
                    IF NEW.referensi_tipe = 'kehadiran_rotasi' AND NEW.anggota_id IS NOT NULL THEN
                        -- Sync total_denda counters based on payment status change
                        IF OLD.status_pembayaran = 'belum_bayar' AND NEW.status_pembayaran IN ('sebagian', 'lunas') THEN
                            UPDATE anggota
                            SET total_denda_belum_bayar = GREATEST(0, total_denda_belum_bayar - NEW.sisa),
                                total_denda_sudah_bayar = total_denda_sudah_bayar + NEW.sisa
                            WHERE id = NEW.anggota_id;
                        END IF;
                    END IF;
                END IF;
            END
        ";
        $db->query($triggerSql7);

        log_message('info', '[AddBalanceSyncTriggers] All balance sync triggers created successfully');
    }

    public function down()
    {
        $this->dropTriggers();
        log_message('info', '[AddBalanceSyncTriggers] All balance sync triggers dropped');
    }

    /**
     * Drop all triggers created by this migration
     */
    private function dropTriggers(): void
    {
        $db = \Config\Database::connect();

        $triggers = [
            'tr_after_transaksi_keuangan_insert',
            'tr_after_transaksi_keuangan_update',
            'tr_after_transaksi_keuangan_delete',
            'tr_after_keuangan_anggota_insert',
            'tr_after_keuangan_anggota_update',
            'tr_after_keuangan_anggota_delete',
            'tr_after_keuangan_anggota_sisa_sync',
        ];

        foreach ($triggers as $trigger) {
            try {
                $db->query("DROP TRIGGER IF EXISTS {$trigger}");
            } catch (\Exception $e) {
                // Ignore errors for non-existent triggers
                log_message('debug', "[AddBalanceSyncTriggers] Could not drop trigger {$trigger}: " . $e->getMessage());
            }
        }
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Services\Core\PembuatKode;

class RealignMemberIds extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        // 1. Temporarily set all absen numbers to NULL to avoid UNIQUE conflicts
        $db->table('anggota')->where('deleted_at IS NULL')->update(['nomor_absen' => null]);
        
        // 2. Realign nomor_absen for active members (sequential from 1)
        $members = $db->table('anggota')
            ->where('status_aktif', 1)
            ->where('deleted_at IS NULL')
            ->orderBy('tanggal_gabung', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
        
        $counter = 1;
        foreach ($members as $member) {
            $updateData = ['nomor_absen' => $counter];
            $counter++;
            
            // 3. Update old kode_anggota format (e.g. TM001) to new format (TM-YYYYMMDD-XXXXXX)
            $kode = $member['kode_anggota'];
            if (!preg_match('/^TM-\d{8}-[A-Z0-9]{6}$/', $kode)) {
                $updateData['kode_anggota'] = PembuatKode::generate('TM', 'anggota', 'kode_anggota');
            }
            
            $db->table('anggota')->where('id', $member['id'])->update($updateData);
        }
        
        log_message('info', 'RealignMemberIds: Updated ' . count($members) . ' active members');
    }

    public function down()
    {
        // Not reversible
    }
}

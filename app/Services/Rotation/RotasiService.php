<?php namespace App\Services\Rotation;

use App\Models\Master\AnggotaModel;
use App\Models\Rotation\JadwalRotasiModel;
use App\Models\Rotation\RotasiModel;
use App\Models\Rotation\PenunjukRotasiModel;
use App\Models\Rotation\PengaturanRotasiModel;
use App\Models\Rotation\SiklusNunasModel;
use App\Models\Rotation\RiwayatDendaNunasModel;
use App\Models\Rotation\ItemRotasiModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Attendance\CatatanKehadiranMekemitModel;
use App\Models\Attendance\CatatanKehadiranNunasModel;
use App\Models\Attendance\CatatanKehadiranMalangModel;
use App\Models\Attendance\CatatanKehadiranPesuanAmbuModel;
use App\Services\Attendance\KalkulatorDenda;
use App\Services\Core\PembuatKode;

class RotasiService
{
    protected $anggotaModel;
    protected $jadwalModel;
    protected $rotasiModel;
    protected $db;
    protected $pointerModel;
    protected $pengaturanModel; // PengaturanSistemModel (Central)
    protected $siklusNunasModel;
    protected $riwayatDendaNunasModel;
    protected $itemRotasiModel;
    protected $jabatanService;
    protected $kehadiranRotasiModel;
    protected $kalkulatorDenda;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->anggotaModel = new AnggotaModel();
        $this->jadwalModel = new JadwalRotasiModel();
        $this->rotasiModel = new RotasiModel();
        $this->pointerModel = new PenunjukRotasiModel();
        $this->pengaturanModel = new \App\Models\System\PengaturanSistemModel();
        $this->siklusNunasModel = new SiklusNunasModel();
        $this->riwayatDendaNunasModel = new RiwayatDendaNunasModel();
        $this->itemRotasiModel = new ItemRotasiModel();
        $this->jabatanService = new JabatanService();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->kalkulatorDenda = new KalkulatorDenda();
    }

    /**
     * Sinkronisasi record kehadiran_rotasi berdasarkan rotasi
     * FIX: Sekarang sinkronkan total_denda ke tabel anggota
     */
    private function syncKehadiranRotasi(int $rotasiId, string $status = 'Menunggu', int $denda = 0): void
    {
        $existing = $this->kehadiranRotasiModel->where('rotasi_id', $rotasiId)->first();
        
        // Ambil rotasi untuk mendapatkan anggota_id
        $rotasi = $this->rotasiModel->find($rotasiId);
        if (!$rotasi) {
            return;
        }
        
        $anggotaId = (int) $rotasi['anggota_id'];
        $dendaLama = 0;
        
        if ($existing) {
            $dendaLama = (int) ($existing['jumlah_denda'] ?? 0);
            $dibayarLama = (int) ($existing['jumlah_dibayar'] ?? 0);
            
            $this->kehadiranRotasiModel->update($existing['id'], [
                'status_kehadiran' => $status,
                'jumlah_denda' => $denda,
                'sisa' => max(0, $denda - $dibayarLama),
            ]);
        } else {
            $this->kehadiranRotasiModel->insert([
                'kode_kehadiran' => PembuatKode::generate('KHR', 'kehadiran_rotasi', 'kode_kehadiran'),
                'rotasi_id' => $rotasiId,
                'status_kehadiran' => $status,
                'streak_absen' => 0,
                'pengali' => 1,
                'jumlah_denda' => $denda,
                'status_pembayaran' => $denda > 0 ? 'belum_bayar' : 'lunas',
                'jumlah_dibayar' => 0,
                'sisa' => $denda,
            ]);
        }
        
        // FIX: Sinkronkan total_denda ke tabel anggota
        $selisihDenda = $denda - $dendaLama;
        if ($selisihDenda != 0) {
            $anggota = $this->anggotaModel->find($anggotaId);
            if ($anggota) {
                $totalDendaBaru = (int) ($anggota['total_denda'] ?? 0) + $selisihDenda;
                $totalDendaBelumBayarBaru = (int) ($anggota['total_denda_belum_bayar'] ?? 0) + $selisihDenda;
                
                $this->anggotaModel->update($anggotaId, [
                    'total_denda' => max(0, $totalDendaBaru),
                    'total_denda_belum_bayar' => max(0, $totalDendaBelumBayarBaru),
                    'last_transaction_date' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    /**
     * Perbarui pointer berdasarkan kehadiran aktual
     * FIX: Sekarang menghitung ANGGOTA BERIKUTNYA yang harusnya giliran,
     * bukan anggota terakhir yang hadir (mencegah Pointer Terlewat)
     */
    public function perbaruiPenunjukBerdasarkanKehadiran(string $jenis): void
    {
        $db = $this->db;

        // Ambil pointer saat ini
        $pointer = $this->pointerModel->where('jenis_rotasi_kode', $jenis)->first();
        $currentAbsen = 0;
        if ($pointer) {
            if (!empty($pointer['anggota_id_terakhir'])) {
                $memberCurrent = $this->anggotaModel->find($pointer['anggota_id_terakhir']);
                $currentAbsen = $memberCurrent ? (int)$memberCurrent['nomor_absen'] : (int)($pointer['nomor_absen_terakhir'] ?? 0);
            } else {
                $currentAbsen = (int)($pointer['nomor_absen_terakhir'] ?? 0);
            }
        }
        $modeGrup = $pointer && isset($pointer['grup_ke']) ? (int) $pointer['grup_ke'] : 0;

        // Ambil semua anggota eligible saat ini (untuk menghitung siapa berikutnya)
        $eligible = $this->getEligibleMembersForRotation($jenis);
        if (empty($eligible)) {
            log_message('warning', '[RotasiService] No eligible members for rotation type: ' . $jenis);
            return;
        }

        // Sort by nomor_absen
        usort($eligible, fn($a, $b) => (int) ($a['nomor_absen'] ?? 0) <=> (int) ($b['nomor_absen'] ?? 0));

        // Tentukan grup saat ini (jika mode grup aktif)
        $currentGroupIndex = 0;
        $jumlahGrup = count($eligible);
        if ($modeGrup > 0 && $modeGrup <= $jumlahGrup) {
            $currentGroupIndex = $modeGrup - 1;
        }

        // Hitung anggota BERIKUTNYA yang harusnya giliran
        $nextMember = $this->calculateNextInLine($eligible, $currentAbsen, $modeGrup, $currentGroupIndex);

        if (!$nextMember) {
            // Fallback: ambil anggota pertama yang eligible
            $nextMember = $eligible[0];
        }

        // Validasi anggota berikutnya adalah aktif
        $member = $this->anggotaModel->find($nextMember['id']);
        if (!$member) {
            log_message('warning', '[RotasiService] Next member ID ' . $nextMember['id'] . ' not found');
            return;
        }
        if ((int) ($member['status_aktif'] ?? 0) !== 1 || (int) ($member['status_pending'] ?? 0) === 1) {
            log_message('warning', '[RotasiService] Next member ID ' . $nextMember['id'] . ' is not active');
            // Skip ke anggota aktif berikutnya
            $nextValid = $this->findNextActiveMember($eligible, (int) $nextMember['nomor_absen']);
            if ($nextValid) {
                $nextMember = $nextValid;
            } else {
                return;
            }
        }

        // Update pointer dengan anggota berikutnya (bukan anggota terakhir hadir)
        $pointerValue = ($modeGrup > 0)
            ? $modeGrup
            : (int) ($nextMember['nomor_absen'] ?? 0);

        if ($pointer) {
            $this->pointerModel->update($pointer['id'], [
                'anggota_id_terakhir' => $nextMember['id'],
                'nomor_absen_terakhir' => $pointerValue
            ]);
        } else {
            $this->pointerModel->insert([
                'jenis_rotasi_kode' => $jenis,
                'anggota_id_terakhir' => $nextMember['id'],
                'nomor_absen_terakhir' => $pointerValue
            ]);
        }

        log_message('info', '[RotasiService] Pointer updated for ' . $jenis . ' to member ID ' . $nextMember['id'] . ' (absen: ' . $pointerValue . ')');
    }

    /**
     * Ambil daftar anggota eligible untuk jenis rotasi tertentu
     * FIX: Menyertakan validasi status_aktif dan status_pending
     */
    private function getEligibleMembersForRotation(string $jenis): array
    {
        // Kelian exempt untuk jenis tertentu
        $exemptKelian = !in_array($jenis, ['malang', 'pesuan-ambu']);

        $query = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0);

        if ($exemptKelian) {
            $query->where('jabatan !=', 'Kelian');
        }

        $anggota = $query->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')->findAll();

        return $anggota ?? [];
    }

    /**
     * Hitung anggota berikutnya dalam antrian rotasi
     * FIX: Algoritma yang lebih robust untuk menghitungnext-in-line
     */
    protected function calculateNextInLine(array $eligible, int $currentAbsen, int $modeGrup, int $currentGroupIndex): ?array
    {
        if (empty($eligible)) {
            return null;
        }

        // Untuk mode grup, cari anggota di grup berikutnya
        if ($modeGrup > 0) {
            $nextGroupIndex = ($currentGroupIndex + 1) % count($eligible);
            // Untuk simplicity, bagi anggota ke grup sama rata
            $groupSize = ceil(count($eligible) / max(1, $modeGrup));
            $startIdx = $currentGroupIndex * $groupSize;
            $endIdx = min($startIdx + $groupSize, count($eligible));

            if ($startIdx < count($eligible)) {
                return $eligible[$startIdx];
            }
        }

        // Untuk mode non-grup, cari anggota dengan nomor_absen > currentAbsen
        $currentIndex = -1;
        foreach ($eligible as $i => $a) {
            if ((int) ($a['nomor_absen'] ?? 0) === $currentAbsen) {
                $currentIndex = $i;
                break;
            }
        }

        // Cari anggota berikutnya setelah yang sekarang
        $nextIndex = $currentIndex + 1;
        if ($nextIndex < count($eligible)) {
            return $eligible[$nextIndex];
        }

        // Wrap around ke awal (FIFO)
        return $eligible[0];
    }

    /**
     * Cari anggota aktif berikutnya setelah nomor_absen tertentu
     * FIX: Handle kasus anggota non-aktif/keluar di tengah siklus
     */
    protected function findNextActiveMember(array $eligible, int $afterAbsen): ?array
    {
        // Sort ascending
        usort($eligible, fn($a, $b) => (int) ($a['nomor_absen'] ?? 0) <=> (int) ($b['nomor_absen'] ?? 0));

        foreach ($eligible as $a) {
            $absen = (int) ($a['nomor_absen'] ?? 0);
            if ($absen > $afterAbsen) {
                // Verifikasi masih aktif di database
                $member = $this->anggotaModel->find($a['id']);
                if ($member && (int) ($member['status_aktif'] ?? 0) === 1) {
                    return $a;
                }
            }
        }

        // Wrap around
        foreach ($eligible as $a) {
            $member = $this->anggotaModel->find($a['id']);
            if ($member && (int) ($member['status_aktif'] ?? 0) === 1) {
                return $a;
            }
        }

        return null;
    }
    
    /**
     * Buat jadwal rotasi dengan logika spesifik per jenis
     */
    public function buatJadwal($jenis_rotasi_kode, $tanggal, $kuota = null, $dibuat_oleh = null, $denda_dasar = null, array $options = [])
    {
        $db = $this->db;
        $db->transStart();
        
        try {
            // Ambil pengaturan default dari PengaturanSistemModel
            $keySuffix = str_replace('-', '_', $jenis_rotasi_kode);
            if ($keySuffix == 'pesuan_ambu') $keySuffix = 'pesuan';
            
            $kuotaDefault = $this->pengaturanModel->getVal('kuota_' . $keySuffix, 1);
            $dendaDefault = $this->pengaturanModel->getVal('denda_' . $keySuffix, 0);
            
            $config = [
                'kuota_default' => $kuotaDefault,
                'denda_dasar' => $dendaDefault,
                'tipe_eskalasi' => $this->pengaturanModel->getVal('eskalasi_denda', true) ? 'doubling' : 'flat',
                'multiplier_eskalasi' => 2,
                'harus_membawa_item' => in_array($jenis_rotasi_kode, ['malang', 'pesuan-ambu']),
                'nama_item' => $jenis_rotasi_kode == 'malang' ? 'Barang Malang' : 'Ambu'
            ];
            
            $dendaDasarEfektif = (is_numeric($denda_dasar) && (int) $denda_dasar >= 0)
                ? (int) $denda_dasar
                : (int) $config['denda_dasar'];
            $config['denda_dasar'] = $dendaDasarEfektif;

            // Mode Peserta: 'kuota', 'semua', 'grup'
            $modePeserta = $options['mode_peserta'] ?? ((!empty($options['mode_grup'])) ? 'grup' : 'kuota');
            $jumlahPertemuan = max(1, (int) ($options['jumlah_pertemuan'] ?? 1));
            $intervalHari = max(1, (int) ($options['interval_hari'] ?? 1));
            $statusAwal = ($options['status_awal'] ?? '') === 'Tidak Hadir' ? 'Tidak Hadir' : 'Menunggu';

            $autoPengganti = (int) ($options['auto_pengganti'] ?? 0);
            $maksPengganti = (int) ($options['maks_pengganti'] ?? 0);
            if (!in_array($jenis_rotasi_kode, ['nunas', 'mekemit', 'dudonan-banten', 'dudonan-mendak'])) {
                $autoPengganti = 0;
                $maksPengganti = 0;
            }
            if ($autoPengganti !== 1 || $maksPengganti < 0) {
                $autoPengganti = 0;
                $maksPengganti = 0;
            }

            // Ambil anggota aktif
            $anggotaAktif = $this->anggotaModel
                ->where('status_aktif', 1)
                ->where('status_pending', 0)
                ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
                ->findAll();
            
            if (empty($anggotaAktif)) {
                throw new \Exception('Tidak ada anggota aktif untuk rotasi');
            }

            $eligible = $this->filterEligible($anggotaAktif);
            if (empty($eligible)) {
                throw new \Exception('Tidak ada anggota yang memenuhi syarat untuk rotasi (cek status pending/jabatan kelian)');
            }

            // Pointer terakhir untuk rotasi kuota
            $pointer = $this->pointerModel
                ->where('jenis_rotasi_kode', $jenis_rotasi_kode)
                ->first();
            
            $nomor_absen_terakhir = 0;
            if ($pointer) {
                if (!empty($pointer['anggota_id_terakhir'])) {
                    $memberCurrent = $this->anggotaModel->find($pointer['anggota_id_terakhir']);
                    $nomor_absen_terakhir = $memberCurrent ? (int)$memberCurrent['nomor_absen'] : (int)$pointer['nomor_absen_terakhir'];
                } else {
                    $nomor_absen_terakhir = (int)$pointer['nomor_absen_terakhir'];
                }
            }

            $lastAssigned = $this->rotasiModel
                ->select('rotasi.nomor_absen_saatiitu, rotasi.anggota_id')
                ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
                ->where('jadwal_rotasi.jenis_rotasi_kode', $jenis_rotasi_kode)
                ->where('jadwal_rotasi.tanggal_rotasi', $tanggal)
                ->orderBy('jadwal_rotasi.sesi_ke', 'DESC')
                ->orderBy('rotasi.id', 'DESC')
                ->first();

            if (!$lastAssigned) {
                $lastAssigned = $this->rotasiModel
                    ->select('rotasi.nomor_absen_saatiitu, rotasi.anggota_id')
                    ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
                    ->where('jadwal_rotasi.jenis_rotasi_kode', $jenis_rotasi_kode)
                    ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
                    ->orderBy('jadwal_rotasi.sesi_ke', 'DESC')
                    ->orderBy('rotasi.id', 'DESC')
                    ->first();
            }

            if ($lastAssigned) {
                $memberCurrent = $this->anggotaModel->find($lastAssigned['anggota_id']);
                if ($memberCurrent) {
                    $nomor_absen_terakhir = (int) $memberCurrent['nomor_absen'];
                } else {
                    $nomor_absen_terakhir = (int) $lastAssigned['nomor_absen_saatiitu'];
                }
            }

            // Pembagian grup jika mode grup
            $pembagianGrup = [];
            $jumlahGrup = 0;
            $currGrup = 1;
            if ($modePeserta === 'grup') {
                $jumlahGrup = max(2, (int) ($options['jumlah_grup'] ?? 4));
                $pembagianGrup = $this->dapatkanPembagianGrup($jumlahGrup);
                $jumlahGrup = count($pembagianGrup);

                $pilihanGrup = (int) ($options['grup_ke'] ?? $options['grup_mulai'] ?? 0);
                if ($pilihanGrup > 0 && $pilihanGrup <= $jumlahGrup) {
                    $currGrup = $pilihanGrup;
                } else {
                    $lastGroupJadwal = $this->jadwalModel
                        ->where('jenis_rotasi_kode', $jenis_rotasi_kode)
                        ->where('mode_grup', 1)
                        ->orderBy('tanggal_rotasi', 'DESC')
                        ->orderBy('sesi_ke', 'DESC')
                        ->first();
                    if ($lastGroupJadwal && !empty($lastGroupJadwal['grup_ke'])) {
                        $currGrup = ((int) $lastGroupJadwal['grup_ke'] % $jumlahGrup) + 1;
                    } else {
                        $currGrup = 1;
                    }
                }
            }

            // Kuota untuk mode kuota
            $kuotaVal = $kuota ?? $config['kuota_default'];
            $kuotaVal = max(1, (int) $kuotaVal);

            // Determine jenis_denda based on rotation type
            $jenisDenda = 'uang';
            if ($jenis_rotasi_kode === 'malang') {
                $jenisDenda = 'barang';
            } elseif ($jenis_rotasi_kode === 'pesuan-ambu') {
                $jenisDenda = 'ambu';
            }

            // Hitung sesi_ke untuk tanggal ini
            $lastSesi = $this->jadwalModel
                ->select('sesi_ke')
                ->where('jenis_rotasi_kode', $jenis_rotasi_kode)
                ->where('tanggal_rotasi', $tanggal)
                ->orderBy('sesi_ke', 'DESC')
                ->first();
            $nextSesiKe = $lastSesi ? ((int) ($lastSesi['sesi_ke'] ?? 1) + 1) : 1;

            $anggotaDipilih = [];
            $grupKeForInsert = 0;

            if ($modePeserta === 'grup') {
                $anggotaDipilih = $pembagianGrup[$currGrup] ?? [];
                $grupKeForInsert = $currGrup;
                $kuotaCurrent = count($anggotaDipilih);
            } elseif ($modePeserta === 'semua') {
                $anggotaDipilih = $eligible;
                $grupKeForInsert = 0;
                $kuotaCurrent = count($anggotaDipilih);
            } else {
                // Mode kuota
                $anggotaDipilih = $this->tentukanGiliran(
                    $anggotaAktif,
                    $nomor_absen_terakhir,
                    $jenis_rotasi_kode === 'nunas' ? 1 : $kuotaVal,
                    $jenis_rotasi_kode
                );
                $kuotaCurrent = count($anggotaDipilih);
            }

            if (empty($anggotaDipilih)) {
                throw new \Exception('Tidak ada anggota yang memenuhi syarat untuk jadwal ini');
            }

            // Data rotasi & denda potensial
            $dataRotasi = [];
            if ($jenis_rotasi_kode === 'nunas') {
                $dataRotasi = $this->prosesNunas($anggotaDipilih, $config);
            } elseif ($jenis_rotasi_kode === 'pesuan-ambu') {
                $dataRotasi = $this->prosesPesuan($anggotaDipilih, $config);
            } else {
                foreach ($anggotaDipilih as $anggota) {
                    $dataRotasi[] = [
                        'anggota_id' => $anggota['id'],
                        'nomor_absen' => $anggota['nomor_absen'],
                        'denda_potensial' => $dendaDasarEfektif,
                        'catatan' => null
                    ];
                }
            }

            $jadwalData = [
                'kode_rotasi' => PembuatKode::generate('RTS-' . strtoupper(substr($jenis_rotasi_kode, 0, 3)), 'jadwal_rotasi', 'kode_rotasi'),
                'jenis_rotasi_kode' => $jenis_rotasi_kode,
                'tanggal_rotasi' => $tanggal,
                'kuota' => $kuotaCurrent,
                'denda_dasar' => $dendaDasarEfektif,
                'status' => 'aktif',
                'dibuat_oleh' => $dibuat_oleh,
                'auto_pengganti' => $autoPengganti,
                'maks_pengganti' => $maksPengganti,
                'mode_grup' => ($modePeserta === 'grup') ? 1 : 0,
                'jumlah_grup' => ($modePeserta === 'grup') ? $jumlahGrup : 0,
                'grup_ke' => $grupKeForInsert,
                'sesi_ke' => $nextSesiKe,
                'jenis_denda' => $jenisDenda
            ];

            if ($jenis_rotasi_kode === 'malang') {
                $jadwalData['jumlah_barang'] = (int) ($options['jumlah_barang'] ?? 0);
                $jadwalData['keterangan_barang'] = $options['keterangan_barang'] ?? null;
            } elseif ($jenis_rotasi_kode === 'pesuan-ambu') {
                $jadwalData['jumlah_ambu_target'] = (int) ($options['jumlah_ambu_target'] ?? 0);
            }

            $jadwalId = $this->jadwalModel->insert($jadwalData);
            if (!$jadwalId) {
                throw new \Exception('Gagal menyimpan jadwal rotasi');
            }

            // Insert detail rotasi
            foreach ($dataRotasi as $item) {
                $statusItem = ($statusAwal === 'Tidak Hadir') ? 'Tidak Hadir' : 'Menunggu';
                $dendaItem = ($statusItem === 'Tidak Hadir') ? $item['denda_potensial'] : 0;

                $rotasiId = $this->rotasiModel->insert([
                    'jadwal_rotasi_id' => $jadwalId,
                    'anggota_id' => $item['anggota_id'],
                    'nomor_absen_saatiitu' => $item['nomor_absen'] ?? 0,
                    'status' => $statusItem,
                    'denda_diperoleh' => $dendaItem,
                    'is_pengganti' => 0,
                    'urutan_pengganti' => 0,
                    'grup_ke' => $grupKeForInsert
                ]);
                if (!$rotasiId) {
                    throw new \Exception('Gagal menyimpan detail rotasi');
                }

                $this->syncKehadiranRotasi((int) $rotasiId, $statusItem, $dendaItem);

                if ($config['harus_membawa_item']) {
                    $this->itemRotasiModel->insert([
                        'rotasi_id' => $rotasiId,
                        'jenis_item' => $jenis_rotasi_kode,
                        'nama_item' => $config['nama_item'],
                        'jumlah_wajib' => 1,
                        'dibawa' => 0,
                        'denda_dilipat' => isset($item['is_doubled']) ? $item['is_doubled'] : 0,
                        'catatan' => $item['catatan'] ?? null
                    ]);
                }

                if ($jenis_rotasi_kode === 'nunas') {
                    $siklus = $this->getSiklusNunasAktif();
                    $this->riwayatDendaNunasModel->insert([
                        'siklus_nunas_id' => $siklus['id'],
                        'rotasi_id' => $rotasiId,
                        'anggota_id' => $item['anggota_id'],
                        'urutan_dalam_siklus' => $item['urutan_siklus'],
                        'denda_dasar' => $dendaDasarEfektif,
                        'denda_aktual' => $item['denda_potensial'],
                        'status_kehadiran' => $statusItem
                    ]);

                    $this->siklusNunasModel->update($siklus['id'], [
                        'total_jadwal' => $siklus['total_jadwal'] + 1,
                        'denda_tertinggi' => max($siklus['denda_tertinggi'], $item['denda_potensial'])
                    ]);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception("Gagal menyimpan transaksi database");
            }

            $pesanSukses = ($modePeserta === 'grup') 
                ? "Jadwal berhasil dibuat untuk Grup {$grupKeForInsert} ({$kuotaCurrent} truna)." 
                : "Jadwal berhasil dibuat.";

            return ['success' => true, 'message' => $pesanSukses, 'total_jadwal' => 1, 'jadwal_id' => $jadwalId];

        } catch (\Exception $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function filterEligible(array $anggotaAktif): array
    {
        $eligible = [];
        foreach ($anggotaAktif as $anggota) {
            $isKelian = (($anggota['jabatan'] ?? '') === 'Kelian');
            $isPending = (int) ($anggota['status_pending'] ?? 0) === 1;
            // Exclude Kelian dari rotasi (kecuali untuk jenis rotasi tertentu)
            // Exclude member dengan status pending
            if (!$isKelian && !$isPending) {
                $eligible[] = $anggota;
            }
        }
        return $eligible;
    }

    private function bagiKelompok(int $total, int $jumlahGrup): array
    {
        $jumlahGrup = max(1, $jumlahGrup);
        $base = intdiv($total, $jumlahGrup);
        $sisa = $total % $jumlahGrup;
        $sizes = [];
        for ($i = 0; $i < $jumlahGrup; $i++) {
            $sizes[] = $base + ($i >= ($jumlahGrup - $sisa) ? 1 : 0);
        }
        return $sizes;
    }

    /**
     * Membagi seluruh anggota eligible menjadi N kelompok berimbang
     */
    public function dapatkanPembagianGrup(int $jumlahGrup): array
    {
        $anggotaAktif = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        $eligible = $this->filterEligible($anggotaAktif);
        $total = count($eligible);
        if ($total === 0) return [];

        $jumlahGrup = max(1, min($jumlahGrup, $total));
        $sizes = $this->bagiKelompok($total, $jumlahGrup);

        $groups = [];
        $offset = 0;
        for ($g = 1; $g <= $jumlahGrup; $g++) {
            $count = $sizes[$g - 1];
            $groups[$g] = array_slice($eligible, $offset, $count);
            $offset += $count;
        }
        return $groups;
    }

    /**
     * Preview pembagian grup untuk UI
     */
    public function previewPembagianGrup(int $jumlahGrup): array
    {
        $groups = $this->dapatkanPembagianGrup($jumlahGrup);
        $result = [];
        foreach ($groups as $grupKe => $members) {
            $result[] = [
                'grup_ke' => $grupKe,
                'jumlah_anggota' => count($members),
                'anggota' => array_map(function($m) {
                    return [
                        'id' => (int) $m['id'],
                        'nama' => $m['nama_lengkap'],
                        'nomor_absen' => (int) $m['nomor_absen'],
                        'jabatan' => $m['jabatan'] ?? 'Anggota',
                    ];
                }, $members)
            ];
        }
        return $result;
    }
    
    // --- HELPER LOGIC ---
    
    /**
     * Tentukan anggota yang mendapat giliran rotasi
     * FIX: Algoritma yang lebih robust dan efisien (O(n) vs O(n^2))
     *
     * @param array $anggotaAktif Semua anggota aktif
     * @param int $lastAbsen Nomor absen terakhir (pointer)
     * @param int $kuota Jumlah anggota yang dibutuhkan
     * @param string $jenisRotasi Jenis rotasi
     * @return array Daftar anggota yang dipilih
     */
    private function tentukanGiliran($anggotaAktif, $lastAbsen, $kuota, $jenisRotasi = ''): array
    {
        // FILTER: Exclude Kelian & Pending
        $isExemptKelian = !in_array($jenisRotasi, ['malang', 'pesuan-ambu']);

        $anggotaEligible = [];
        $eligibleIds = []; // Set untuk O(1) lookup

        foreach ($anggotaAktif as $anggota) {
            $isKelian = ($anggota['jabatan'] === 'Kelian');
            $isPending = ($anggota['status_pending'] == 1);

            if ($isKelian && $isExemptKelian) {
                continue;
            }
            if ($isPending) {
                continue;
            }

            $anggotaEligible[] = $anggota;
            $eligibleIds[(int) $anggota['id']] = true;
        }

        if (empty($anggotaEligible)) {
            return [];
        }

        // Sort eligible members by nomor_absen
        usort($anggotaEligible, fn($a, $b) => (int) ($a['nomor_absen'] ?? 0) <=> (int) ($b['nomor_absen'] ?? 0));

        $dipilih = [];
        $currentAbsen = (int) $lastAbsen;
        $currentIndex = -1;

        // Cari index awal dari pointer
        foreach ($anggotaEligible as $i => $a) {
            if ((int) ($a['nomor_absen'] ?? 0) === $currentAbsen) {
                $currentIndex = $i;
                break;
            }
        }

        // Jika pointer tidak ditemukan, cari yang terbesar < currentAbsen
        if ($currentIndex < 0) {
            for ($i = count($anggotaEligible) - 1; $i >= 0; $i--) {
                if ((int) ($anggotaEligible[$i]['nomor_absen'] ?? 0) < $currentAbsen) {
                    $currentIndex = $i;
                    break;
                }
            }
        }

        // Pilih anggota berikutnya
        for ($i = 0; $i < $kuota; $i++) {
            $nextIndex = $currentIndex + 1;

            // Wrap around jika perlu
            if ($nextIndex >= count($anggotaEligible)) {
                $nextIndex = 0;
            }

            // Cek apakah sudah dipilih (loop detection)
            $attempts = 0;
            $maxAttempts = count($anggotaEligible);

            while ($attempts < $maxAttempts) {
                $candidate = $anggotaEligible[$nextIndex];

                if (!isset($eligibleIds[(int) $candidate['id']])) {
                    // Sudah dipilih, skip
                    $nextIndex = ($nextIndex + 1) % count($anggotaEligible);
                    $attempts++;
                    continue;
                }

                // Pilih anggota ini
                $dipilih[] = $candidate;
                unset($eligibleIds[(int) $candidate['id']]); // Mark sebagai dipilih
                $currentAbsen = (int) ($candidate['nomor_absen'] ?? 0);
                $currentIndex = $nextIndex;
                break;
            }

            // Jika tidak ada yang bisa dipilih lagi, stop
            if (count($dipilih) < $i + 1) {
                break;
            }
        }

        return $dipilih;
    }

    /**
     * Reset pointer ke anggota pertama jika terjadi perubahan keanggotaan
     * FIX: Handle kasus anggota baru bergabung atau keluar saat siklus aktif
     */
    public function resetPointerIfNeeded(string $jenis): array
    {
        $pointer = $this->pointerModel->where('jenis_rotasi_kode', $jenis)->first();

        if (!$pointer) {
            return ['success' => true, 'message' => 'No pointer to reset'];
        }

        $pointerMemberId = $pointer['anggota_id_terakhir'] ?? null;

        // Cek apakah anggota pointer masih valid
        if ($pointerMemberId) {
            $member = $this->anggotaModel->find($pointerMemberId);
            if (!$member || (int) ($member['status_aktif'] ?? 0) !== 1) {
                // Pointer menunjuk ke anggota yang tidak valid, reset ke awal
                $eligible = $this->getEligibleMembersForRotation($jenis);
                if (!empty($eligible)) {
                    $firstMember = $eligible[0];
                    $this->pointerModel->update($pointer['id'], [
                        'anggota_id_terakhir' => $firstMember['id'],
                        'nomor_absen_terakhir' => (int) ($firstMember['nomor_absen'] ?? 0)
                    ]);
                    log_message('info', '[RotasiService] Pointer reset for ' . $jenis . ' due to invalid member');
                    return ['success' => true, 'message' => 'Pointer reset to first eligible member'];
                }
            }
        }

        return ['success' => true, 'message' => 'Pointer is valid'];
    }

    /**
     * Sinkronisasi ulang semua pointer untuk semua jenis rotasi
     * FIX: Untuk recovery setelah perubahan keanggotaan massal
     */
    public function resyncAllPointers(): array
    {
        $jenisList = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        $results = [];

        foreach ($jenisList as $jenis) {
            $result = $this->resetPointerIfNeeded($jenis);
            $results[$jenis] = $result;
        }

        return ['success' => true, 'results' => $results];
    }
    
    private function prosesNunas($anggotaDipilih, $pengaturan)
    {
        $result = [];
        $siklus = $this->getSiklusNunasAktif();
        $currentDenda = $pengaturan['denda_dasar'];
        $streak = 1;
        
        foreach ($anggotaDipilih as $anggota) {
            $result[] = [
                'anggota_id' => $anggota['id'],
                'nomor_absen' => $anggota['nomor_absen'],
                'denda_potensial' => $currentDenda,
                'urutan_siklus' => $streak,
                'catatan' => "Potensi denda: Rp " . number_format($currentDenda)
            ];
            
            // Jika kuota > 1 (jarang untuk Nunas), eskalasi berlanjut ke anggota berikutnya di hari yg sama?
            // Asumsi Nunas kuota 1. Jika > 1, logika perlu disesuaikan.
            if ($pengaturan['tipe_eskalasi'] == 'doubling') {
                $currentDenda *= $pengaturan['multiplier_eskalasi'];
                $streak++;
            }
        }
        
        return $result;
    }
    
    private function prosesPesuan($anggotaDipilih, $pengaturan)
    {
        // Mirip Nunas tapi tidak pakai tabel siklus terpisah, pakai item_rotasi history
        $result = [];

        // Ambil rotasi terakhir Pesuan
        $lastRotasi = $this->jadwalModel
            ->join('rotasi', 'rotasi.jadwal_rotasi_id = jadwal_rotasi.id')
            ->join('item_rotasi', 'item_rotasi.rotasi_id = rotasi.id', 'left')
            ->where('jadwal_rotasi.jenis_rotasi_kode', 'pesuan-ambu')
            ->where('rotasi.status !=', 'Menunggu')
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
            ->findAll();

        $denda = $pengaturan['denda_dasar'];
        $isDoubled = 0;
        $penaltyFromNunas = false;

        // Check if the last Pesuan had a penalty marker from Nunas non-attendance
        if (!empty($lastRotasi)) {
            $lastItem = end($lastRotasi);
            // Check for 2x penalty marker from Nunas non-attendance
            if (isset($lastItem['denda_dilipat']) && $lastItem['denda_dilipat'] == 1) {
                $denda = $pengaturan['denda_dasar'] * 2;
                $isDoubled = 1;
                $penaltyFromNunas = true;
            }
            // Also check if previously didn't bring (dibawa = 0)
            elseif (isset($lastItem['dibawa']) && $lastItem['dibawa'] == 0) {
                $lastFine = (int) ($lastItem['denda_diperoleh'] ?? 0);
                $denda = $lastFine > 0 ? $lastFine * 2 : $pengaturan['denda_dasar'] * 2;
                $isDoubled = 1;
            } else {
                $denda = $pengaturan['denda_dasar']; // Reset
            }
        }

        foreach ($anggotaDipilih as $anggota) {
            $catatanText = $penaltyFromNunas
                ? "Eskalasi 2x karena tidak hadir di Nunas"
                : ($isDoubled ? "Eskalasi 2x karena sebelumnya tidak membawa" : "Tarif normal");

            $result[] = [
                'anggota_id' => $anggota['id'],
                'nomor_absen' => $anggota['nomor_absen'],
                'denda_potensial' => $denda,
                'is_doubled' => $isDoubled,
                'catatan' => $catatanText
            ];

            // Next person in same schedule (if quota > 1)
            if ($pengaturan['tipe_eskalasi'] == 'doubling') {
                $denda *= 2;
                $isDoubled = 1;
            }
        }

        return $result;
    }
    
    private function getSiklusNunasAktif()
    {
        $siklus = $this->siklusNunasModel->where('status', 'aktif')->first();
        if (!$siklus) {
            $id = $this->siklusNunasModel->insert([
                'kode_siklus' => PembuatKode::generate('NUN-CYC', 'siklus_nunas', 'kode_siklus'),
                'tanggal_mulai' => date('Y-m-d'),
                'status' => 'aktif'
            ]);
            $siklus = $this->siklusNunasModel->find($id);
        }
        return $siklus;
    }

    /**
     * Tandai kehadiran rotasi dan kelola pengganti / denda / item
     */
    public function tandaiKehadiranRotasi(string $type, string $date, int $sesi, int $memberId, string $action): array
    {
        $qJadwal = $this->jadwalModel
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi', $date);
        if ($sesi > 0) {
            $qJadwal->where('sesi_ke', $sesi);
        }
        $jadwal = $qJadwal->orderBy('sesi_ke', 'DESC')->first();

        if (!$jadwal) {
            return ['success' => false, 'message' => 'Jadwal tidak ditemukan'];
        }

        $rotasi = $this->rotasiModel
            ->where('jadwal_rotasi_id', $jadwal['id'])
            ->where('anggota_id', $memberId)
            ->first();

        if (!$rotasi) {
            return ['success' => false, 'message' => 'Anggota tidak ada di jadwal ini'];
        }

        $newStatus = ($action === 'hadir') ? 'Hadir' : 'Tidak Hadir';

        // Hitung denda final berdasarkan jenis rotasi
        $dendaFinal = $this->hitungDendaFinal($type, $rotasi, $jadwal, $newStatus);

        // Update rotasi
        $this->rotasiModel->update($rotasi['id'], [
            'status' => $newStatus,
            'denda_diperoleh' => $dendaFinal,
        ]);
        $this->syncKehadiranRotasi((int) $rotasi['id'], $newStatus, $dendaFinal);

        // Jika Hadir untuk nunas/mekemit: hapus pengganti yang masih menunggu
        if (in_array($type, ['nunas', 'mekemit', 'dudonan-banten', 'dudonan-mendak'], true) && $newStatus === 'Hadir') {
            $this->bersihkanPenggantiMenunggu($type, $jadwal['id'], $rotasi['id']);
        }

        // Jika Tidak Hadir dengan auto_pengganti: cari pengganti
        if (in_array($type, ['nunas', 'mekemit', 'dudonan-banten', 'dudonan-mendak'], true) && $newStatus === 'Tidak Hadir') {
            $this->tambahPenggantiJikaPerlu($type, $jadwal, $rotasi, $dendaFinal);
        }

        // Update item tracking untuk malang / pesuan-ambu
        if ($type === 'malang' || $type === 'pesuan-ambu') {
            $item = $this->itemRotasiModel->where('rotasi_id', $rotasi['id'])->first();
            if ($item) {
                $this->itemRotasiModel->update($item['id'], ['dibawa' => ($newStatus === 'Hadir' ? 1 : 0)]);
            }
        }

        // Update pointer berdasarkan kehadiran aktual
        $this->perbaruiPenunjukBerdasarkanKehadiran($type);

        return ['success' => true];
    }

    /**
     * Hitung denda final berdasarkan jenis rotasi dan status
     */
    private function hitungDendaFinal(string $type, array $rotasi, array $jadwal, string $newStatus): int
    {
        if ($newStatus === 'Hadir') {
            if ($type === 'nunas') {
                $riwayat = $this->riwayatDendaNunasModel->where('rotasi_id', $rotasi['id'])->first();
                if ($riwayat) {
                    $this->riwayatDendaNunasModel->update($riwayat['id'], ['status_kehadiran' => 'Hadir']);
                }
            }
            return 0;
        }

        // newStatus === 'Tidak Hadir'
        if ($type === 'mekemit') {
            return (int) ($jadwal['denda_dasar'] ?? 0);
        }

        if ($type === 'nunas') {
            $riwayat = $this->riwayatDendaNunasModel->where('rotasi_id', $rotasi['id'])->first();
            $dendaFinal = $riwayat ? (int) $riwayat['denda_aktual'] : (int) ($jadwal['denda_dasar'] ?? 0);
            if ($riwayat) {
                $this->riwayatDendaNunasModel->update($riwayat['id'], ['status_kehadiran' => 'Tidak Hadir']);
            }
            return $dendaFinal;
        }

        if ($type === 'pesuan-ambu') {
            $item = $this->itemRotasiModel->where('rotasi_id', $rotasi['id'])->first();
            $dendaFinal = (int) ($jadwal['denda_dasar'] ?? 0);
            if ($item && (int) $item['denda_dilipat'] === 1) {
                $dendaFinal *= 2;
            }
            return $dendaFinal;
        }

        return (int) ($jadwal['denda_dasar'] ?? 0);
    }

    /**
     * Hapus pengganti yang masih menunggu ketika anggota asli hadir
     */
    private function bersihkanPenggantiMenunggu(string $type, int $jadwalId, int $rotasiId): void
    {
        if ($type === 'nunas') {
            $riwayat = $this->riwayatDendaNunasModel->where('rotasi_id', $rotasiId)->first();
            if ($riwayat) {
                $this->riwayatDendaNunasModel->update($riwayat['id'], ['status_kehadiran' => 'Hadir']);
            }
        }

        $others = $this->rotasiModel
            ->select('id')
            ->where('jadwal_rotasi_id', $jadwalId)
            ->where('id !=', $rotasiId)
            ->where('status', 'Menunggu')
            ->where('is_pengganti', 1)
            ->findAll();

        $otherIds = array_map(static fn($r) => (int) $r['id'], $others);
        if (!empty($otherIds)) {
            if ($type === 'nunas') {
                $this->riwayatDendaNunasModel->whereIn('rotasi_id', $otherIds)->delete();
            }
            $this->rotasiModel->whereIn('id', $otherIds)->delete();
        }
    }

    /**
     * Tambah pengganti otomatis jika kuota belum penuh
     */
    private function tambahPenggantiJikaPerlu(string $type, array $jadwal, array $rotasi, int $dendaFinal): void
    {
        $auto = (int) ($jadwal['auto_pengganti'] ?? 0);
        $maks = (int) ($jadwal['maks_pengganti'] ?? 0);
        if ($auto !== 1 || $maks < 0) {
            return;
        }

        $countPengganti = $this->rotasiModel->where('jadwal_rotasi_id', $jadwal['id'])->where('is_pengganti', 1)->countAllResults();
        if ($maks > 0 && $countPengganti >= $maks) {
            return;
        }

        $urutanNext = $countPengganti + 1;
        $lastNomor = (int) ($rotasi['nomor_absen_saatiitu'] ?? 0);
        $used = $this->rotasiModel->select('anggota_id')->where('jadwal_rotasi_id', $jadwal['id'])->findAll();
        $usedIds = array_map(static fn($r) => (int) $r['anggota_id'], $used);

        $db = \Config\Database::connect();
        $q = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('jabatan !=', 'Kelian')
            ->orderBy('nomor_absen', 'ASC');
        if ($db->fieldExists('status_pending', 'anggota')) {
            $q->where('status_pending', 0);
        }
        $eligible = $q->findAll();

        $pick = null;
        foreach ($eligible as $a) {
            if ((int) $a['nomor_absen'] > $lastNomor && !in_array((int) $a['id'], $usedIds, true)) {
                $pick = $a;
                break;
            }
        }
        if (!$pick) {
            foreach ($eligible as $a) {
                if (!in_array((int) $a['id'], $usedIds, true)) {
                    $pick = $a;
                    break;
                }
            }
        }

        if (!$pick) {
            return;
        }

        $this->rotasiModel->insert([
            'jadwal_rotasi_id' => $jadwal['id'],
            'anggota_id' => $pick['id'],
            'nomor_absen_saatiitu' => $pick['nomor_absen'],
            'status' => 'Menunggu',
            'denda_diperoleh' => 0,
            'is_pengganti' => 1,
            'urutan_pengganti' => $urutanNext,
            'grup_ke' => 0,
        ]);
        $newRotasiId = (int) $this->rotasiModel->getInsertID();

        if ($type === 'nunas') {
            $siklus = $this->getSiklusNunasAktif();
            $lastFine = $dendaFinal;
            $nextFine = $lastFine > 0 ? $lastFine * 2 : (int) ($jadwal['denda_dasar'] ?? 0);
            if ($nextFine <= 0) {
                $nextFine = (int) ($jadwal['denda_dasar'] ?? 0);
            }

            $this->riwayatDendaNunasModel->insert([
                'siklus_nunas_id' => $siklus['id'],
                'rotasi_id' => $newRotasiId,
                'anggota_id' => (int) $pick['id'],
                'urutan_dalam_siklus' => $urutanNext + 1,
                'denda_dasar' => (int) ($jadwal['denda_dasar'] ?? 0),
                'denda_aktual' => $nextFine,
                'status_kehadiran' => 'Tidak Hadir',
            ]);

            $this->siklusNunasModel->update($siklus['id'], [
                'total_jadwal' => ($siklus['total_jadwal'] ?? 0) + 1,
                'denda_tertinggi' => max(($siklus['denda_tertinggi'] ?? 0), $nextFine),
            ]);
        }
    }

    /**
     * Simpan absen rotasi dalam batch
     */
    public function simpanAbsenRotasi(string $type, array $items): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($items as $it) {
                $rotasiId = (int) ($it['rotation_id'] ?? 0);
                $status = ($it['status'] === 'Hadir') ? 'Hadir' : 'Tidak Hadir';

                $rotasi = $this->rotasiModel->find($rotasiId);
                if (!$rotasi) {
                    continue;
                }

                $jadwal = $this->jadwalModel->find($rotasi['jadwal_rotasi_id']);
                if (!$jadwal) {
                    continue;
                }

                $dendaFinal = 0;
                if ($status === 'Tidak Hadir') {
                    if ($type === 'nunas') {
                        $riwayat = $this->riwayatDendaNunasModel->where('rotasi_id', $rotasiId)->first();
                        $dendaFinal = $riwayat ? (int) $riwayat['denda_aktual'] : (int) ($jadwal['denda_dasar'] ?? 0);
                        if ($riwayat) {
                            $this->riwayatDendaNunasModel->update($riwayat['id'], ['status_kehadiran' => 'Tidak Hadir']);
                        }

                        // Marker untuk denda 2x Pesuan Ambu
                        $existingMarker = $this->itemRotasiModel
                            ->where('rotasi_id', $rotasiId)
                            ->where('jenis_item', 'pesuan-ambu')
                            ->first();

                        if (!$existingMarker) {
                            $this->itemRotasiModel->insert([
                                'rotasi_id' => $rotasiId,
                                'jenis_item' => 'pesuan-ambu',
                                'nama_item' => 'Ambu',
                                'jumlah_wajib' => 1,
                                'dibawa' => 0,
                                'denda_dilipat' => 1,
                                'catatan' => 'Denda 2x karena tidak hadir di Nunas',
                            ]);
                        }
                    } else {
                        $dendaFinal = (int) ($jadwal['denda_dasar'] ?? 0);
                    }
                } else {
                    // Status Hadir
                    if ($type === 'nunas') {
                        $riwayat = $this->riwayatDendaNunasModel->where('rotasi_id', $rotasiId)->first();
                        if ($riwayat) {
                            $this->riwayatDendaNunasModel->update($riwayat['id'], ['status_kehadiran' => 'Hadir']);
                        }
                    }
                }

                $this->rotasiModel->update($rotasiId, [
                    'status' => $status,
                    'denda_diperoleh' => $dendaFinal,
                ]);
                $this->syncKehadiranRotasi($rotasiId, $status, $dendaFinal);
            }

            $db->transComplete();

            // Update pointer berdasarkan kehadiran aktual
            $this->perbaruiPenunjukBerdasarkanKehadiran($type);

            return ['success' => true];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Batch set kehadiran untuk seluruh anggota dalam satu jadwal
     */
    public function bulkSetKehadiran(int $jadwalId, string $status): array
    {
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal) {
            return ['success' => false, 'message' => 'Jadwal tidak ditemukan'];
        }

        $statusNormalized = ($status === 'Hadir') ? 'Hadir' : 'Tidak Hadir';
        $dendaDasar = (int) ($jadwal['denda_dasar'] ?? 0);
        $dendaDiperoleh = ($statusNormalized === 'Hadir') ? 0 : $dendaDasar;

        $rotasiList = $this->rotasiModel->where('jadwal_rotasi_id', $jadwalId)->findAll();
        if (empty($rotasiList)) {
            return ['success' => false, 'message' => 'Tidak ada anggota dalam jadwal ini'];
        }

        $db = $this->db;
        $db->transStart();
        try {
            foreach ($rotasiList as $r) {
                $rotasiId = (int) $r['id'];
                $this->rotasiModel->update($rotasiId, [
                    'status' => $statusNormalized,
                    'denda_diperoleh' => $dendaDiperoleh
                ]);
                $this->syncKehadiranRotasi($rotasiId, $statusNormalized, $dendaDiperoleh);

                if (in_array($jadwal['jenis_rotasi_kode'], ['malang', 'pesuan-ambu'], true)) {
                    $item = $this->itemRotasiModel->where('rotasi_id', $rotasiId)->first();
                    if ($item) {
                        $this->itemRotasiModel->update($item['id'], ['dibawa' => ($statusNormalized === 'Hadir' ? 1 : 0)]);
                    }
                }
            }

            $db->transComplete();
            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menyimpan perubahan massal');
            }

            $this->perbaruiPenunjukBerdasarkanKehadiran($jadwal['jenis_rotasi_kode']);

            return [
                'success' => true,
                'message' => "Semua anggota berhasil ditandai {$statusNormalized}",
                'status' => $statusNormalized
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Ambil data jadwal rotasi beserta anggota dan ringkasan
     */
    public function ambilJadwalRotasi(string $type, string $date, int $sesi): array
    {
        $jadwals = $this->jadwalModel
            ->select('id, sesi_ke')
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi', $date)
            ->orderBy('sesi_ke', 'ASC')
            ->findAll();

        $availableSessions = array_map(static fn($r) => (int) ($r['sesi_ke'] ?? 1), $jadwals);

        if (empty($jadwals)) {
            return [
                'success' => true,
                'items' => [],
                'summary' => ['hadir' => 0, 'tidak_hadir' => 0, 'total_denda' => 0],
                'schedule' => ['id' => 0, 'sesi' => 1, 'available_sessions' => []],
            ];
        }

        $jadwal = null;
        if ($sesi > 0) {
            foreach ($jadwals as $j) {
                if ((int) ($j['sesi_ke'] ?? 0) === $sesi) {
                    $jadwal = $this->jadwalModel->find((int) $j['id']);
                    break;
                }
            }
        }
        if (!$jadwal) {
            $last = end($jadwals);
            $jadwal = $this->jadwalModel->find((int) ($last['id'] ?? 0));
            $sesi = (int) ($last['sesi_ke'] ?? 1);
        }

        $catTable = null;
        if ($type === 'mekemit') {
            $catTable = 'catatan_kehadiran_mekemit';
        } elseif ($type === 'nunas') {
            $catTable = 'catatan_kehadiran_nunas';
        } elseif ($type === 'malang') {
            $catTable = 'catatan_kehadiran_malang';
        } elseif ($type === 'pesuan-ambu') {
            $catTable = 'catatan_kehadiran_pesuan_ambu';
        }

        $qRotasi = $this->rotasiModel
            ->select('rotasi.*, anggota.nama_lengkap as full_name, anggota.nomor_absen, anggota.jabatan, item_rotasi.nama_item, item_rotasi.dibawa, item_rotasi.catatan')
            ->join('anggota', 'anggota.id = rotasi.anggota_id', 'left')
            ->join('item_rotasi', 'item_rotasi.rotasi_id = rotasi.id', 'left')
            ->where('jadwal_rotasi_id', $jadwal['id'])
            ->orderBy('rotasi.id', 'ASC');

        if ($catTable) {
            $qRotasi
                ->select($catTable . '.catatan as catatan_kehadiran')
                ->join($catTable, $catTable . '.rotasi_id = rotasi.id', 'left');
        } else {
            $qRotasi->select('NULL as catatan_kehadiran', false);
        }

        $rotasi = $qRotasi->findAll();

        $items = [];
        $hadir = 0;
        $tidakHadir = 0;
        $totalDenda = 0;

        foreach ($rotasi as $r) {
            $fine = 0;
            if ($r['status'] === 'Tidak Hadir') {
                $fine = (int) ($jadwal['denda_dasar'] ?? 0);
                $savedFine = (int) ($r['denda_diperoleh'] ?? 0);
                if ($savedFine > 0) {
                    $fine = $savedFine;
                }
                $totalDenda += $fine;
                $tidakHadir++;
            } elseif ($r['status'] === 'Hadir') {
                $hadir++;
            }

            $items[] = [
                'id' => $r['id'],
                'member_id' => $r['anggota_id'],
                'full_name' => $r['full_name'] ?: '-',
                'status' => $r['status'] ?: 'Menunggu',
                'fine' => $fine,
                'catatan' => (string) ($r['catatan_kehadiran'] ?? ''),
                'item_info' => $r['nama_item'] ? [
                    'nama' => $r['nama_item'],
                    'dibawa' => (bool) $r['dibawa'],
                    'catatan' => $r['catatan']
                ] : null
            ];
        }

        return [
            'success' => true,
            'items' => $items,
            'summary' => [
                'hadir' => $hadir,
                'tidak_hadir' => $tidakHadir,
                'total_denda' => $totalDenda
            ],
            'schedule' => [
                'id' => (int) ($jadwal['id'] ?? 0),
                'sesi' => (int) ($jadwal['sesi_ke'] ?? $sesi ?: 1),
                'mode_grup' => (int) ($jadwal['mode_grup'] ?? 0),
                'grup_ke' => (int) ($jadwal['grup_ke'] ?? 0),
                'jumlah_grup' => (int) ($jadwal['jumlah_grup'] ?? 0),
                'available_sessions' => $availableSessions,
            ],
        ];
    }

    /**
     * Ambil riwayat kehadiran rotasi per bulan untuk semua anggota
     */
    public function riwayatBulananRotasi(string $type, string $year, string $month): array
    {
        $startDate = "$year-$month-01";
        $endDate = date('Y-m-t', strtotime($startDate));

        $jadwals = $this->jadwalModel
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi >=', $startDate)
            ->where('tanggal_rotasi <=', $endDate)
            ->orderBy('tanggal_rotasi', 'ASC')
            ->orderBy('sesi_ke', 'ASC')
            ->findAll();

        $columns = [];
        $jadwalIds = [];
        foreach ($jadwals as $j) {
            $jadwalIds[] = $j['id'];
            $dateObj = new \DateTime($j['tanggal_rotasi']);
            $label = $dateObj->format('d/m');
            $columns[] = [
                'key' => (string) $j['id'],
                'date' => $j['tanggal_rotasi'],
                'session' => (int) ($j['sesi_ke'] ?? 1),
                'label' => $label
            ];
        }

        $allMembers = $this->anggotaModel
            ->where('status_aktif', 1)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        if (empty($jadwalIds)) {
            $membersMap = [];
            foreach ($allMembers as $m) {
                $membersMap[] = [
                    'id' => $m['id'],
                    'full_name' => $m['nama_lengkap'],
                    'nomor_absen' => (int) $m['nomor_absen']
                ];
            }
            usort($membersMap, static fn($a, $b) => $a['nomor_absen'] - $b['nomor_absen']);
            return ['success' => true, 'members' => $membersMap, 'dates' => [], 'data' => []];
        }

        $rotasis = $this->rotasiModel
            ->select('rotasi.*, anggota.nama_lengkap, anggota.nomor_absen, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.denda_dasar')
            ->join('anggota', 'anggota.id = rotasi.anggota_id')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->whereIn('jadwal_rotasi_id', $jadwalIds)
            ->findAll();

        $membersMap = [];
        $dataMatrix = [];
        $totalFines = [];

        foreach ($allMembers as $m) {
            $mId = $m['id'];
            $membersMap[$mId] = [
                'id' => $mId,
                'full_name' => $m['nama_lengkap'],
                'nomor_absen' => (int) $m['nomor_absen']
            ];
            $totalFines[$mId] = 0;
            $dataMatrix[$mId] = [];
        }

        foreach ($rotasis as $r) {
            $mId = $r['anggota_id'];
            if (!isset($membersMap[$mId])) {
                $membersMap[$mId] = [
                    'id' => $mId,
                    'full_name' => $r['nama_lengkap'],
                    'nomor_absen' => (int) ($r['nomor_absen'] ?? 999)
                ];
                $totalFines[$mId] = 0;
                $dataMatrix[$mId] = [];
            }

            $savedFine = (int) ($r['denda_diperoleh'] ?? 0);
            $fine = ($r['status'] === 'Tidak Hadir') ? ($savedFine > 0 ? $savedFine : $r['denda_dasar']) : 0;
            $colKey = (string) $r['jadwal_rotasi_id'];

            $dataMatrix[$mId][$colKey] = [
                'status' => $r['status'] ?: 'Menunggu',
                'fine' => $fine,
            ];

            $totalFines[$mId] += $fine;
        }

        usort($membersMap, static fn($a, $b) => $a['nomor_absen'] - $b['nomor_absen']);

        return [
            'success' => true,
            'members' => array_values($membersMap),
            'dates' => $columns,
            'data' => $dataMatrix,
            'total_fines' => $totalFines,
        ];
    }

    /**
     * Ambil statistik rotasi untuk dashboard
     */
    /**
     * Sinkronisasi penunjuk_rotasi berdasarkan anggota terakhir yang bertugas di jadwal_rotasi
     */
    public function sinkronkanSemuaPointer(): array
    {
        $types = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        $synced = [];

        foreach ($types as $t) {
            $lastAssigned = $this->rotasiModel
                ->select('rotasi.anggota_id, rotasi.nomor_absen_saatiitu, anggota.nomor_absen, anggota.nama_lengkap')
                ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
                ->join('anggota', 'anggota.id = rotasi.anggota_id')
                ->where('jadwal_rotasi.jenis_rotasi_kode', $t)
                ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
                ->orderBy('jadwal_rotasi.sesi_ke', 'DESC')
                ->orderBy('rotasi.id', 'DESC')
                ->first();

            if ($lastAssigned) {
                $memberId = (int) $lastAssigned['anggota_id'];
                $absen = (int) ($lastAssigned['nomor_absen'] ?? $lastAssigned['nomor_absen_saatiitu'] ?? 0);

                $pointer = $this->pointerModel->where('jenis_rotasi_kode', $t)->first();
                if ($pointer) {
                    $this->pointerModel->update($pointer['id'], [
                        'anggota_id_terakhir' => $memberId,
                        'nomor_absen_terakhir' => $absen,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                } else {
                    $this->pointerModel->insert([
                        'jenis_rotasi_kode' => $t,
                        'anggota_id_terakhir' => $memberId,
                        'nomor_absen_terakhir' => $absen,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
                $synced[$t] = $lastAssigned['nama_lengkap'] . " (Absen $absen)";
            }
        }

        return ['success' => true, 'synced' => $synced];
    }

    public function ambilStatistikRotasi(): array
    {
        $this->sinkronkanSemuaPointer();

        $jenisRotasi = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        $statistik = [];

        foreach ($jenisRotasi as $jenis) {
            $penunjuk = $this->pointerModel->where('jenis_rotasi_kode', $jenis)->first();
            $anggotaTerakhir = ($penunjuk && !empty($penunjuk['anggota_id_terakhir'])) 
                ? $this->anggotaModel->find($penunjuk['anggota_id_terakhir']) 
                : null;

            $jumlahHariIni = $this->jadwalModel
                ->where('jenis_rotasi_kode', $jenis)
                ->where('tanggal_rotasi', date('Y-m-d'))
                ->countAllResults();

            $statistik[] = [
                'type' => $jenis,
                'label' => ucwords(str_replace('-', ' ', $jenis)),
                'last_member_name' => $anggotaTerakhir ? $anggotaTerakhir['nama_lengkap'] : '-',
                'pointer_id' => $penunjuk ? $penunjuk['id'] : 0,
                'active_count' => $jumlahHariIni,
            ];
        }

        return $statistik;
    }

    /**
     * Ambil kegiatan rotasi terbaru per jenis
     */
    public function ambilKegiatanRotasiTerbaru(): array
    {
        $jenis = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        $barisPerJenis = [];
        foreach ($jenis as $t) {
            $barisPerJenis[$t] = $this->jadwalModel
                ->where('jenis_rotasi_kode', $t)
                ->orderBy('tanggal_rotasi', 'DESC')
                ->orderBy('sesi_ke', 'DESC')
                ->findAll(50);
        }
        return $barisPerJenis;
    }

    /**
     * Perbarui jadwal rotasi
     */
    public function perbaruiJadwalRotasi(int $id, array $data): array
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return ['success' => false, 'message' => 'Jadwal tidak ditemukan'];
        }

        try {
            $this->jadwalModel->update($id, $data);
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Hapus relasi anak dari rotasi sebelum menghapus rotasi
     */
    private function hapusRelasiAnakRotasi(array $rotasiIds): void
    {
        if (empty($rotasiIds)) {
            return;
        }

        $db = $this->db;
        $inList = implode(',', array_map('intval', $rotasiIds));

        // 1. Catatan kehadiran berbagai rotasi
        $db->query("DELETE FROM catatan_kehadiran_malang WHERE rotasi_id IN ($inList)");
        $db->query("DELETE FROM catatan_kehadiran_mekemit WHERE rotasi_id IN ($inList)");
        $db->query("DELETE FROM catatan_kehadiran_nunas WHERE rotasi_id IN ($inList)");
        $db->query("DELETE FROM catatan_kehadiran_pesuan_ambu WHERE rotasi_id IN ($inList)");
        $db->query("DELETE FROM catatan_pesuan WHERE rotasi_id IN ($inList)");

        // 2. Item rotasi & riwayat denda nunas
        $db->query("DELETE FROM item_rotasi WHERE rotasi_id IN ($inList)");
        $db->query("DELETE FROM riwayat_denda_nunas WHERE rotasi_id IN ($inList)");

        // 3. Transaksi keuangan referensi kehadiran_rotasi
        $db->query("UPDATE transaksi_keuangan SET kehadiran_rotasi_id = NULL WHERE kehadiran_rotasi_id IN (SELECT id FROM kehadiran_rotasi WHERE rotasi_id IN ($inList))");

        // 4. Kehadiran rotasi
        $db->query("DELETE FROM kehadiran_rotasi WHERE rotasi_id IN ($inList)");
    }

    /**
     * Hapus jadwal rotasi beserta detailnya
     */
    public function hapusJadwalRotasi(int $id): array
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return ['success' => false, 'message' => 'Jadwal tidak ditemukan'];
        }

        $this->db->transStart();
        try {
            $rotasiRows = $this->rotasiModel->where('jadwal_rotasi_id', $id)->findAll();
            $rotasiIds = array_column($rotasiRows, 'id');
            if (!empty($rotasiIds)) {
                $this->hapusRelasiAnakRotasi($rotasiIds);
                $this->rotasiModel->where('jadwal_rotasi_id', $id)->delete();
            }
            $this->jadwalModel->delete($id);
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return ['success' => false, 'message' => 'Gagal menghapus jadwal rotasi'];
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Hapus detail rotasi tunggal
     */
    public function hapusDetailRotasi(int $id): array
    {
        $rotasi = $this->rotasiModel->find($id);
        if (!$rotasi) {
            return ['success' => false, 'message' => 'Data tidak ditemukan'];
        }

        $this->db->transStart();
        try {
            $this->hapusRelasiAnakRotasi([(int)$id]);
            $this->rotasiModel->delete($id);
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return ['success' => false, 'message' => 'Gagal menghapus detail rotasi'];
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Hapus jadwal rotasi berdasarkan tanggal dan jenis
     */
    public function hapusJadwalBerdasarkanTanggal(string $type, string $date, int $sesi): array
    {
        $q = $this->jadwalModel
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi', $date);
        if ($sesi > 0) {
            $q->where('sesi_ke', $sesi);
        }
        $jadwals = $q->findAll();

        if (empty($jadwals)) {
            return ['success' => false, 'message' => 'Jadwal tidak ditemukan'];
        }

        $this->db->transStart();
        try {
            foreach ($jadwals as $jadwal) {
                $rotasiRows = $this->rotasiModel->where('jadwal_rotasi_id', $jadwal['id'])->findAll();
                $rotasiIds = array_column($rotasiRows, 'id');
                if (!empty($rotasiIds)) {
                    $this->hapusRelasiAnakRotasi($rotasiIds);
                    $this->rotasiModel->where('jadwal_rotasi_id', $jadwal['id'])->delete();
                }
                $this->jadwalModel->delete($jadwal['id']);
            }
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return ['success' => false, 'message' => 'Gagal menghapus jadwal rotasi'];
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Pindahkan jadwal rotasi ke tanggal baru
     */
    public function pindahkanJadwalRotasi(string $type, string $oldDate, string $newDate, int $sesi): array
    {
        $qOld = $this->jadwalModel
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi', $oldDate);
        if ($sesi > 0) {
            $qOld->where('sesi_ke', $sesi);
        }
        $jadwal = $qOld->first();

        if (!$jadwal) {
            return ['success' => false, 'message' => 'Jadwal lama tidak ditemukan'];
        }

        $qNew = $this->jadwalModel
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi', $newDate);
        $sesiCek = $sesi > 0 ? (int) ($jadwal['sesi_ke'] ?? $sesi) : (int) ($jadwal['sesi_ke'] ?? 1);
        $qNew->where('sesi_ke', $sesiCek);
        $exist = $qNew->first();

        if ($exist) {
            return ['success' => false, 'message' => 'Tanggal baru sudah ada jadwal'];
        }

        try {
            $this->jadwalModel->update($jadwal['id'], ['tanggal_rotasi' => $newDate]);
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Tukar jadwal rotasi antara dua anggota
     */
    public function tukarJadwalRotasi(string $type, string $date, int $sesi, int $a, int $b): array
    {
        if ($type === '' || $date === '' || $a <= 0 || $b <= 0 || $a === $b) {
            return ['success' => false, 'message' => 'Data tukar jadwal tidak valid'];
        }

        $qJadwal = $this->jadwalModel
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi', $date);
        if ($sesi > 0) {
            $qJadwal->where('sesi_ke', $sesi);
        }
        $jadwal = $qJadwal->orderBy('sesi_ke', 'DESC')->first();

        if (!$jadwal) {
            return ['success' => false, 'message' => 'Jadwal tidak ditemukan'];
        }

        $ra = $this->rotasiModel
            ->where('jadwal_rotasi_id', $jadwal['id'])
            ->where('anggota_id', $a)
            ->first();
        $rb = $this->rotasiModel
            ->where('jadwal_rotasi_id', $jadwal['id'])
            ->where('anggota_id', $b)
            ->first();

        if (!$ra || !$rb) {
            return ['success' => false, 'message' => 'Anggota tidak ada di jadwal ini'];
        }

        if (($ra['status'] ?? '') !== 'Menunggu' || ($rb['status'] ?? '') !== 'Menunggu') {
            return ['success' => false, 'message' => 'Tukar hanya bisa untuk status Menunggu'];
        }

        $ma = $this->anggotaModel->find($a);
        $mb = $this->anggotaModel->find($b);
        $absenA = $ma ? (int) ($ma['nomor_absen'] ?? 0) : 0;
        $absenB = $mb ? (int) ($mb['nomor_absen'] ?? 0) : 0;

        $db = $this->db;
        $db->transStart();
        try {
            $this->rotasiModel->update($ra['id'], [
                'anggota_id' => $b,
                'nomor_absen_saatiitu' => $absenB,
            ]);
            $this->rotasiModel->update($rb['id'], [
                'anggota_id' => $a,
                'nomor_absen_saatiitu' => $absenA,
            ]);

            if ($type === 'nunas') {
                $this->riwayatDendaNunasModel->where('rotasi_id', $ra['id'])->set(['anggota_id' => $b])->update();
                $this->riwayatDendaNunasModel->where('rotasi_id', $rb['id'])->set(['anggota_id' => $a])->update();
            }

            $db->transComplete();
            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menyimpan tukar jadwal');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Simpan atau perbarui penunjuk rotasi
     */
    public function simpanPenunjukRotasi(string $type, ?int $memberId): array
    {
        $allowed = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        if (!in_array($type, $allowed, true)) {
            return ['success' => false, 'message' => 'Jenis rotasi tidak valid'];
        }

        $member = $memberId > 0 ? $this->anggotaModel->find($memberId) : null;
        $absen = $member ? (int) ($member['nomor_absen'] ?? 0) : 0;

        $pointer = $this->pointerModel->where('jenis_rotasi_kode', $type)->first();

        try {
            if ($pointer) {
                $this->pointerModel->update($pointer['id'], [
                    'anggota_id_terakhir' => $memberId > 0 ? $memberId : null,
                    'nomor_absen_terakhir' => $memberId > 0 ? $absen : 0,
                ]);
            } else {
                $this->pointerModel->insert([
                    'jenis_rotasi_kode' => $type,
                    'anggota_id_terakhir' => $memberId > 0 ? $memberId : null,
                    'nomor_absen_terakhir' => $memberId > 0 ? $absen : 0,
                ]);
            }
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Simpan item rotasi
     */
    public function simpanItemRotasi(int $rotasiId, string $namaItem, ?string $catatan): array
    {
        $item = $this->itemRotasiModel->where('rotasi_id', $rotasiId)->first();

        try {
            if ($item) {
                $this->itemRotasiModel->update($item['id'], [
                    'nama_item' => $namaItem,
                    'catatan' => $catatan,
                ]);
            } else {
                $this->itemRotasiModel->insert([
                    'rotasi_id' => $rotasiId,
                    'nama_item' => $namaItem,
                    'catatan' => $catatan,
                    'dibawa' => 0,
                ]);
            }
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Simpan catatan kehadiran rotasi
     */
    public function simpanCatatanKehadiranRotasi(int $rotasiId, string $type, string $catatan, int $dibuatOleh): array
    {
        $model = $this->getCatatanModelForType($type);
        if (!$model) {
            return ['success' => false, 'message' => 'Jenis rotasi tidak valid'];
        }

        try {
            $existing = $model->where('rotasi_id', $rotasiId)->first();
            if ($existing) {
                $model->update((int) $existing['id'], [
                    'catatan' => $catatan,
                    'dibuat_oleh' => $dibuatOleh,
                ]);
            } else {
                $model->insert([
                    'rotasi_id' => $rotasiId,
                    'catatan' => $catatan,
                    'dibuat_oleh' => $dibuatOleh,
                ]);
            }
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return ['success' => true];
    }

    /**
     * Ambil catatan kehadiran untuk suatu rotasi
     */
    public function ambilCatatanKehadiran(int $rotasiId, string $type): ?string
    {
        $model = $this->getCatatanModelForType($type);
        if (!$model) {
            return null;
        }
        $note = $model->where('rotasi_id', $rotasiId)->first();
        return $note ? (string) ($note['catatan'] ?? '') : null;
    }

    private function getCatatanModelForType(string $type)
    {
        if ($type === 'mekemit') return new CatatanKehadiranMekemitModel();
        if ($type === 'nunas') return new CatatanKehadiranNunasModel();
        if ($type === 'malang') return new CatatanKehadiranMalangModel();
        if ($type === 'pesuan-ambu') return new CatatanKehadiranPesuanAmbuModel();
        return null;
    }

    /**
     * Return Bootstrap color class for a rotation type
     */
    public function dapatkanWarnaJenis(string $jenis): string
    {
        return match ($jenis) {
            'mekemit' => 'primary',
            'nunas' => 'success',
            'malang' => 'warning',
            'pesuan-ambu' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Build update payload for jadwal rotasi from POST data
     */
    public function bangunPayloadPerbaruiJadwal(array $jadwal, array $postData): array
    {
        $update = [
            'tanggal_rotasi' => (string) ($postData['tanggal_rotasi'] ?? ''),
            'status' => (string) ($postData['status'] ?? ''),
        ];

        $dendaDasar = $postData['denda_dasar'] ?? null;
        if ($dendaDasar !== null && $dendaDasar !== '') {
            $update['denda_dasar'] = (int) $dendaDasar;
        }

        if (($jadwal['jenis_rotasi_kode'] ?? '') === 'nunas') {
            $auto = (int) ($postData['auto_pengganti'] ?? 0);
            $maks = (int) ($postData['maks_pengganti'] ?? 0);
            $update['auto_pengganti'] = $auto ? 1 : 0;
            $update['maks_pengganti'] = $auto ? max(0, $maks) : 0;
        }

        if (($jadwal['jenis_rotasi_kode'] ?? '') === 'malang') {
            $jumlahBarang = $postData['jumlah_barang'] ?? null;
            $keteranganBarang = $postData['keterangan_barang'] ?? null;
            if ($jumlahBarang !== null && $jumlahBarang !== '') {
                $update['jumlah_barang'] = (int) $jumlahBarang;
            }
            if ($keteranganBarang !== null) {
                $update['keterangan_barang'] = $keteranganBarang;
            }
        }

        if (($jadwal['jenis_rotasi_kode'] ?? '') === 'pesuan-ambu') {
            $jumlahAmbuTarget = $postData['jumlah_ambu_target'] ?? null;
            if ($jumlahAmbuTarget !== null && $jumlahAmbuTarget !== '') {
                $update['jumlah_ambu_target'] = (int) $jumlahAmbuTarget;
            }
        }

        return $update;
    }

    /**
     * Fetch data for edit-jadwal form
     */
    public function ambilDataFormUbahJadwal(int $id): ?array
    {
        $jadwal = $this->jadwalModel->find($id);
        return $jadwal ?: null;
    }

    /**
     * Fetch data for tukar-jadwal form
     */
    public function ambilDataFormTukarJadwal(string $type, string $date, int $sesi, int $memberA): array
    {
        $jadwals = $this->jadwalModel
            ->select('id, sesi_ke')
            ->where('jenis_rotasi_kode', $type)
            ->where('tanggal_rotasi', $date)
            ->orderBy('sesi_ke', 'ASC')
            ->findAll();

        if (empty($jadwals)) {
            return [
                'success' => false,
                'message' => 'Jadwal tidak ditemukan',
                'jadwalId' => 0,
                'sesi' => 0,
                'sesiTersedia' => [],
                'daftarRotasi' => [],
            ];
        }

        $availableSessions = array_map(static fn($r) => (int) ($r['sesi_ke'] ?? 1), $jadwals);
        $jadwalId = 0;
        if ($sesi > 0) {
            foreach ($jadwals as $j) {
                if ((int) ($j['sesi_ke'] ?? 0) === $sesi) {
                    $jadwalId = (int) $j['id'];
                    break;
                }
            }
        }
        if ($jadwalId <= 0) {
            $last = end($jadwals);
            $jadwalId = (int) ($last['id'] ?? 0);
            $sesi = (int) ($last['sesi_ke'] ?? 1);
        }

        $items = $this->rotasiModel
            ->select('rotasi.id, rotasi.anggota_id, rotasi.status, anggota.nama_lengkap')
            ->join('anggota', 'anggota.id = rotasi.anggota_id', 'left')
            ->where('rotasi.jadwal_rotasi_id', $jadwalId)
            ->orderBy('anggota.nama_lengkap', 'ASC')
            ->findAll();

        return [
            'success' => true,
            'jadwalId' => $jadwalId,
            'sesi' => $sesi,
            'sesiTersedia' => $availableSessions,
            'daftarRotasi' => $items,
            'idAnggotaA' => $memberA,
        ];
    }

    /**
     * Ambil data kehadiran rotasi untuk attendance matrix (KehadiranController)
     */
    public function ambilDataKehadiranRotasi(string $start, string $end): array
    {
        $rotationEvents = [];
        $rotationColumns = [];
        $rotationCells = [];
        $rotationFinePerMember = [];

        $jadwal = $this->jadwalModel
            ->where('tanggal_rotasi >=', $start)
            ->where('tanggal_rotasi <=', $end)
            ->findAll();

        foreach ($jadwal as $j) {
            $colKey = $j['jenis_rotasi_kode'] . '|' . $j['tanggal_rotasi'] . '|' . $j['id'];
            $rotationColumns[] = [
                'key' => $colKey,
                'jadwal_id' => $j['id'],
                'jenis_rotasi' => $j['jenis_rotasi_kode'],
                'label' => $j['jenis_rotasi_kode'],
                'rotation_date' => $j['tanggal_rotasi'],
                'sesi_ke' => (int) ($j['sesi_ke'] ?? 1),
                'quota' => $j['kuota'],
                'base_fine' => $j['denda_dasar'],
                'is_multiplier' => 1
            ];

            $penugasan = $this->rotasiModel->where('jadwal_rotasi_id', $j['id'])->findAll();
            foreach ($penugasan as $p) {
                $absenRotasi = $this->kehadiranRotasiModel->where('rotasi_id', $p['id'])->first();

                $statusRotasi = $absenRotasi['status_kehadiran'] ?? ($p['status'] ?? 'Menunggu');
                $fineRotasi = 0;
                $dendaAmbu = 0;

                if ($absenRotasi) {
                    $fineRotasi = (int) ($absenRotasi['jumlah_denda'] ?? 0);
                    $dendaAmbu = (int) ($absenRotasi['denda_ambu'] ?? 0);
                } else {
                    $hasilDenda = $this->kalkulatorDenda->hitung(
                        $p['anggota_id'],
                        $j['jenis_rotasi_kode'],
                        $statusRotasi,
                        $j['denda_dasar'] ?? 0,
                        10,
                        $p['id']
                    );

                    $fineRotasi = $hasilDenda['jumlah_denda'] ?? 0;
                    $dendaAmbu = $hasilDenda['denda_ambu'] ?? 0;

                    if ($j['jenis_rotasi_kode'] === 'pesuan-ambu' && $dendaAmbu > 0) {
                        $fineRotasi = $dendaAmbu;
                    }

                    $this->kehadiranRotasiModel->insert([
                        'kode_kehadiran' => PembuatKode::generate('KHR', 'kehadiran_rotasi', 'kode_kehadiran'),
                        'rotasi_id' => $p['id'],
                        'status_kehadiran' => $statusRotasi,
                        'streak_absen' => 0,
                        'pengali' => 1,
                        'jumlah_denda' => $fineRotasi,
                        'jumlah_dibayar' => 0,
                        'sisa' => $fineRotasi,
                        'status_pembayaran' => $fineRotasi > 0 ? 'belum_bayar' : 'lunas',
                    ]);
                }

                $rotationCells[$p['anggota_id']][$colKey] = [
                    'rotation_id' => $p['id'],
                    'attendance_status' => $statusRotasi,
                    'jumlah_denda' => $fineRotasi,
                    'denda_ambu' => $dendaAmbu,
                    'jenis_denda' => $j['jenis_denda'] ?? 'uang'
                ];

                if (!isset($rotationFinePerMember[$p['anggota_id']])) {
                    $rotationFinePerMember[$p['anggota_id']] = 0;
                }
                if ($statusRotasi !== 'Hadir' && $statusRotasi !== 'Membawa') {
                    if (($j['jenis_denda'] ?? 'uang') !== 'barang') {
                        $rotationFinePerMember[$p['anggota_id']] += $fineRotasi;
                    }
                }
            }
        }

        return [
            'rotationEvents' => $rotationEvents,
            'rotationColumns' => $rotationColumns,
            'rotationCells' => $rotationCells,
            'rotationFinePerMember' => $rotationFinePerMember,
        ];
    }
}
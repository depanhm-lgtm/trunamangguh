<?php

declare(strict_types=1);

namespace App\Services\Setting;

use App\Models\System\PengaturanSistemModel;
use App\Models\Rotation\JenisRotasiModel;
use App\Models\Rotation\PengaturanRotasiModel;
use Config\Database;

class PengaturanService
{
    protected PengaturanSistemModel $pengaturanModel;
    protected JenisRotasiModel $jenisRotasiModel;
    protected PengaturanRotasiModel $pengaturanRotasiModel;

    public function __construct()
    {
        $this->pengaturanModel = new PengaturanSistemModel();
        $this->jenisRotasiModel = new JenisRotasiModel();
        $this->pengaturanRotasiModel = new PengaturanRotasiModel();
    }

    /**
     * Ambil semua pengaturan sebagai array key-value
     */
    public function ambilSemuaPengaturan(): array
    {
        $raw = $this->pengaturanModel->findAll();
        $settings = [];
        foreach ($raw as $s) {
            $settings[$s['kunci']] = $s['nilai'];
        }
        return $settings;
    }

    /**
     * Simpan pengaturan denda dengan sinkronisasi ke jenis_rotasi dan pengaturan_rotasi
     */
    public function simpanPengaturanDenda(array $denda): array
    {
        $db = Database::connect();
        $db->transStart();

        try {
            foreach ($denda as $kunci => $nilai) {
                $this->simpanAtauUpdatePengaturan($kunci, $nilai, 'number', 'denda');

                // Sinkronisasi ke tabel jenis_rotasi
                if (strpos($kunci, 'denda_') === 0) {
                    $jenisKode = str_replace('denda_', '', $kunci);
                    if ($jenisKode === 'pesuan') {
                        $jenisKode = 'pesuan-ambu';
                    }

                    $rotasiType = $this->jenisRotasiModel->where('kode_jenis', $jenisKode)->first();
                    if ($rotasiType) {
                        $this->jenisRotasiModel->update($rotasiType['id'], ['denda_dasar' => $nilai]);
                    }

                    // Sinkronisasi ke pengaturan_rotasi
                    $newSetting = $this->pengaturanRotasiModel->where('jenis_rotasi_kode', $jenisKode)->first();
                    if ($newSetting) {
                        $this->pengaturanRotasiModel->update($newSetting['id'], ['denda_dasar' => $nilai]);
                    }
                } elseif ($kunci === 'maksimal_kelipatan') {
                    $this->pengaturanRotasiModel->set(['maksimal_kelipatan' => $nilai])->update();
                }
            }

            $db->transComplete();
            return ['success' => true, 'message' => 'Pengaturan denda berhasil disimpan'];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()];
        }
    }

    /**
     * Simpan pengaturan kuota dengan sinkronisasi ke pengaturan_rotasi
     */
    public function simpanPengaturanKuota(array $kuota): array
    {
        foreach ($kuota as $kunci => $nilai) {
            $this->simpanAtauUpdatePengaturan($kunci, $nilai, 'number', 'kuota');

            if (strpos($kunci, 'kuota_') === 0) {
                $jenisKode = str_replace('kuota_', '', $kunci);
                if ($jenisKode === 'pesuan') {
                    $jenisKode = 'pesuan-ambu';
                }

                $rotasiSetting = $this->pengaturanRotasiModel->where('jenis_rotasi_kode', $jenisKode)->first();
                if ($rotasiSetting) {
                    $this->pengaturanRotasiModel->update($rotasiSetting['id'], ['kuota_default' => $nilai]);
                }
            }
        }

        return ['success' => true, 'message' => 'Pengaturan kuota berhasil disimpan'];
    }

    /**
     * Simpan pengaturan umum (general / membership)
     */
    public function simpanPengaturanBatch(array $settings, string $tipe = 'text', string $kategori = 'umum'): array
    {
        foreach ($settings as $key => $val) {
            $this->simpanAtauUpdatePengaturan($key, $val, $tipe, $kategori);
        }
        return ['success' => true];
    }

    /**
     * Helper: simpan atau update pengaturan key-value
     */
    private function simpanAtauUpdatePengaturan(string $kunci, $nilai, string $tipe, string $kategori): void
    {
        $existing = $this->pengaturanModel->where('kunci', $kunci)->first();
        if ($existing) {
            $this->pengaturanModel->update($existing['id'], ['nilai' => $nilai]);
        } else {
            $this->pengaturanModel->insert([
                'kunci' => $kunci,
                'nilai' => $nilai,
                'tipe' => $tipe,
                'kategori' => $kategori,
            ]);
        }
    }
}
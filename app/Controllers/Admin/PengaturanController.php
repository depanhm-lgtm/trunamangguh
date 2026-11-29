<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\System\PengaturanSistemModel;
use App\Models\Rotation\JenisRotasiModel;
use App\Models\Master\KegiatanModel;
use App\Models\Rotation\PengaturanRotasiModel;
use App\Models\Master\MasterJenisKegiatanModel;
use App\Models\Master\MasterKategoriKeuanganModel;
use App\Models\Master\MasterSumberDanaModel;

/**
 * Controller untuk pengaturan sistem
 * Mengelola semua konfigurasi aplikasi
 */
class PengaturanController extends BaseController
{
    protected $pengaturanModel;
    protected $jenisRotasiModel;
    protected $kegiatanModel;
    protected $pengaturanRotasiModel;
    protected $masterJenisKegiatanModel;
    protected $masterKategoriKeuanganModel;
    protected $masterSumberDanaModel;
    protected $pengaturanService;
    
    public function __construct()
    {
        $this->pengaturanModel = new PengaturanSistemModel();
        $this->jenisRotasiModel = new JenisRotasiModel();
        $this->kegiatanModel = new KegiatanModel();
        $this->pengaturanRotasiModel = new PengaturanRotasiModel();
        $this->masterJenisKegiatanModel = new MasterJenisKegiatanModel();
        $this->masterKategoriKeuanganModel = new MasterKategoriKeuanganModel();
        $this->masterSumberDanaModel = new MasterSumberDanaModel();
        $this->pengaturanService = new \App\Services\Setting\PengaturanService();
    }
    
    /**
     * Tampilkan halaman pengaturan utama
     */
    public function tampil()
    {
        $settings = $this->pengaturanService->ambilSemuaPengaturan();
        $rawSettings = $this->pengaturanModel->findAll();

        $data = [
            'judulHalaman' => 'Pengaturan Sistem',
            'pengaturan' => $settings, // Key-Value pair
            'rawPengaturan' => $rawSettings, // Full array
            'jenisRotasi' => $this->jenisRotasiModel->findAll(),
            'kegiatan' => $this->kegiatanModel->orderBy('id', 'DESC')->findAll(),
            'masterJenisKegiatan' => $this->masterJenisKegiatanModel->orderBy('nama', 'ASC')->findAll(),
            'masterKategoriKeuangan' => $this->masterKategoriKeuanganModel->orderBy('jenis', 'ASC')->orderBy('nama', 'ASC')->findAll(),
            'masterSumberDana' => $this->masterSumberDanaModel->orderBy('nama', 'ASC')->findAll(),
        ];
        
        return $this->renderView('pengaturan/index', $data);
    }
    
    /**
     * Simpan pengaturan denda rotasi
     */
    public function simpanDenda()
    {
        $rules = [
            'denda_mekemit' => 'required|numeric',
            'denda_nunas' => 'required|numeric',
            'denda_malang' => 'required|numeric',
            'denda_pesuan' => 'required|numeric',
            'maksimal_kelipatan' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $denda = [
            'denda_mekemit' => $this->request->getPost('denda_mekemit'),
            'denda_nunas' => $this->request->getPost('denda_nunas'),
            'denda_malang' => $this->request->getPost('denda_malang'),
            'denda_pesuan' => $this->request->getPost('denda_pesuan'),
            'maksimal_kelipatan' => $this->request->getPost('maksimal_kelipatan')
        ];

        $result = $this->pengaturanService->simpanPengaturanDenda($denda);

        if ($result['success']) {
            return redirect()->to('admin/settings')->with('success', $result['message']);
        }
        return redirect()->back()->with('error', $result['message']);
    }
    
    /**
     * Simpan pengaturan kuota rotasi
     */
    public function simpanKuota()
    {
        $rules = [
            'kuota_mekemit' => 'required|numeric',
            'kuota_nunas' => 'required|numeric',
            'kuota_malang' => 'required|numeric',
            'kuota_pesuan' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kuota = [
            'kuota_mekemit' => $this->request->getPost('kuota_mekemit'),
            'kuota_nunas' => $this->request->getPost('kuota_nunas'),
            'kuota_malang' => $this->request->getPost('kuota_malang'),
            'kuota_pesuan' => $this->request->getPost('kuota_pesuan')
        ];

        $result = $this->pengaturanService->simpanPengaturanKuota($kuota);

        if ($result['success']) {
            return redirect()->to('admin/settings')->with('success', $result['message']);
        }
        return redirect()->back()->with('error', $result['message']);
    }
    
    /**
     * Tambah jenis kegiatan baru
     */
    public function tambahKegiatan()
    {
        $rules = [
            'nama_kegiatan' => 'required|min_length[3]',
            'jenis_kegiatan' => 'required',
            'denda_standar' => 'required|numeric'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Ensure class exists or use helper
        $kode = 'KGTN-' . date('ymd') . rand(100,999);
        
        $this->kegiatanModel->insert([
            'kode_kegiatan' => $kode,
            'nama_kegiatan' => $this->request->getPost('nama_kegiatan'),
            'jenis_kegiatan' => $this->request->getPost('jenis_kegiatan'),
            'denda_standar' => $this->request->getPost('denda_standar'),
            'status' => 'aktif',
            'tanggal_kegiatan' => date('Y-m-d')
        ]);
        
        return redirect()->to('admin/settings')->with('success', 'Kegiatan berhasil ditambahkan');
    }

    // --- CRUD JENIS ROTASI ---

    public function tambahJenisRotasi()
    {
        // CRUD CREATE for Rotation Types
        $rules = [
            'kode_jenis' => 'required|min_length[3]|is_unique[jenis_rotasi.kode_jenis]',
            'nama' => 'required|min_length[3]',
            'denda_dasar' => 'required|numeric'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->jenisRotasiModel->insert([
            'kode_jenis' => url_title($this->request->getPost('kode_jenis'), '-', true),
            'nama' => $this->request->getPost('nama'),
            'denda_dasar' => $this->request->getPost('denda_dasar'),
            'maksimal_kelipatan' => 1, // Default
            'aktif' => 1
        ]);
        
        return redirect()->to('admin/settings')->with('success', 'Jenis rotasi baru berhasil ditambahkan');
    }

    public function updateJenisRotasi($id)
    {
        // CRUD UPDATE for Rotation Types
        $jenis = $this->jenisRotasiModel->find($id);
        if (!$jenis) return redirect()->back()->with('error', 'Data tidak ditemukan');
        
        $this->jenisRotasiModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'denda_dasar' => $this->request->getPost('denda_dasar')
        ]);
        
        return redirect()->to('admin/settings')->with('success', 'Jenis rotasi berhasil diperbarui');
    }

    public function hapusJenisRotasi($id)
    {
        // CRUD DELETE for Rotation Types
        // Check if used? Ideally yes. But simple delete for now.
        $this->jenisRotasiModel->delete($id);
        return redirect()->to('admin/settings')->with('success', 'Jenis rotasi berhasil dihapus');
    }

    // --- GENERAL & MEMBERSHIP SETTINGS ---
    
    public function simpanGeneral()
    {
        $settings = [
            'app_name' => $this->request->getPost('app_name'),
            'app_address' => $this->request->getPost('app_address'),
            'app_phone' => $this->request->getPost('app_phone'),
        ];

        $this->pengaturanService->simpanPengaturanBatch($settings, 'text', 'umum');
        return redirect()->to('admin/settings')->with('success', 'Identitas organisasi berhasil disimpan');
    }

    public function simpanMembership()
    {
        $settings = [
            'member_grace_period' => $this->request->getPost('member_grace_period'),
            'member_initial_fee' => $this->request->getPost('member_initial_fee'),
            'member_resignation_notice' => $this->request->getPost('member_resignation_notice'),
        ];

        $this->pengaturanService->simpanPengaturanBatch($settings, 'number', 'keanggotaan');
        return redirect()->to('admin/settings')->with('success', 'Aturan keanggotaan berhasil disimpan');
    }

    // --- CRUD MASTER DATA ---

    public function simpanMaster($type)
    {
        $type = strtolower($type);
        
        switch ($type) {
            case 'jenis-kegiatan':
                $this->masterJenisKegiatanModel->insert([
                    'nama' => $this->request->getPost('nama'),
                    'keterangan' => $this->request->getPost('keterangan'),
                    'denda_default' => $this->request->getPost('denda_default'),
                    'status' => 'aktif'
                ]);
                break;
            case 'kategori-keuangan':
                $this->masterKategoriKeuanganModel->insert([
                    'nama' => $this->request->getPost('nama'),
                    'jenis' => $this->request->getPost('jenis'),
                    'status' => 'aktif'
                ]);
                break;
            case 'sumber-dana':
                $this->masterSumberDanaModel->insert([
                    'nama' => $this->request->getPost('nama'),
                    'nomor_rekening' => $this->request->getPost('nomor_rekening'),
                    'saldo_awal' => $this->request->getPost('saldo_awal'),
                    'status' => 'aktif'
                ]);
                break;
            default:
                return redirect()->back()->with('error', 'Tipe master data tidak valid');
        }
        
        return redirect()->to('admin/settings')->with('success', 'Data berhasil ditambahkan');
    }

    public function updateMaster($type, $id)
    {
        $type = strtolower($type);
        $id = (int)$id;
        
        switch ($type) {
            case 'jenis-kegiatan':
                $this->masterJenisKegiatanModel->update($id, [
                    'nama' => $this->request->getPost('nama'),
                    'keterangan' => $this->request->getPost('keterangan'),
                    'denda_default' => $this->request->getPost('denda_default'),
                    'status' => $this->request->getPost('status')
                ]);
                break;
            case 'kategori-keuangan':
                $this->masterKategoriKeuanganModel->update($id, [
                    'nama' => $this->request->getPost('nama'),
                    'jenis' => $this->request->getPost('jenis'),
                    'status' => $this->request->getPost('status')
                ]);
                break;
            case 'sumber-dana':
                $this->masterSumberDanaModel->update($id, [
                    'nama' => $this->request->getPost('nama'),
                    'nomor_rekening' => $this->request->getPost('nomor_rekening'),
                    'saldo_awal' => $this->request->getPost('saldo_awal'),
                    'status' => $this->request->getPost('status')
                ]);
                break;
            default:
                return redirect()->back()->with('error', 'Tipe master data tidak valid');
        }
        
        return redirect()->to('admin/settings')->with('success', 'Data berhasil diperbarui');
    }

    public function hapusMaster($type, $id)
    {
        $type = strtolower($type);
        $id = (int)$id;
        
        switch ($type) {
            case 'jenis-kegiatan':
                $this->masterJenisKegiatanModel->delete($id);
                break;
            case 'kategori-keuangan':
                $this->masterKategoriKeuanganModel->delete($id);
                break;
            case 'sumber-dana':
                $this->masterSumberDanaModel->delete($id);
                break;
            default:
                return redirect()->back()->with('error', 'Tipe master data tidak valid');
        }
        
        return redirect()->to('admin/settings')->with('success', 'Data berhasil dihapus');
    }
}
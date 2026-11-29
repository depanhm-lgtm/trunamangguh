<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Master\AnggotaModel;
use App\Services\Rotation\JabatanService;

class AnggotaController extends BaseController
{
    protected $anggotaModel;
    protected $jabatanService;
    protected $anggotaService;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->jabatanService = new JabatanService();
        $this->anggotaService = new \App\Services\Member\AnggotaService();
    }

    public function daftar()
    {
        // Pagination setup
        $perPage = (int) ($this->request->getGet('per_page') ?? 1000); // Default 1000 untuk menampilkan semua
        $perPage = max(5, min(5000, $perPage)); // Batas: 5-5000 per halaman
        
        // Filter
        $jabatan = $this->request->getGet('jabatan');
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        // Build query with proper filters
        $builder = $this->anggotaModel->builder();
        
        if ($status === 'non_aktif') {
            $builder = $this->anggotaModel->where('status_aktif', 0);
        } elseif ($status === 'pending') {
            $builder = $this->anggotaModel->where('status_aktif', 1)->where('status_pending', 1);
        } elseif ($jabatan) {
            $builder = $this->anggotaModel->where('status_aktif', 1)->where('status_pending', 0)->where('jabatan', $jabatan);
        } else {
            $builder = $this->anggotaModel->where('status_aktif', 1)->where('status_pending', 0);
        }
        
        // Search filter
        if (!empty($search)) {
            $builder = $this->anggotaModel->groupStart()
                ->like('nama_lengkap', $search)
                ->orLike('kode_anggota', $search)
                ->orLike('nomor_telepon', $search)
                ->groupEnd();
        }
        
        $builder->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC');
        
        // Pagination
        $data['daftarAnggota'] = $this->anggotaModel->paginate($perPage, 'anggota');
        $data['pager'] = $this->anggotaModel->pager;
        $data['perPage'] = $perPage;
        $data['currentPage'] = $this->anggotaModel->pager->getCurrentPage('anggota');
        $data['totalPages'] = $this->anggotaModel->pager->getPageCount('anggota');
        $data['totalRows'] = $this->anggotaModel->pager->getTotal('anggota');
        
        // Filter info untuk view
        $data['filterStatus'] = $status;
        $data['filterJabatan'] = $jabatan;
        $data['searchQuery'] = $search;
        
        $data['title'] = 'Daftar Anggota';
        $data['daftarKelian'] = $this->jabatanService->getDaftarKelian();

        return $this->renderView('anggota/daftar', $data);
    }

    public function detail($id)
    {
        $result = $this->anggotaService->ambilRingkasanAnggota((int) $id);

        if (!($result['success'] ?? false)) {
            return redirect()->to('admin/members')->with('error', $result['message']);
        }

        $data = [
            'title' => 'Detail Anggota',
            'anggota' => $result['anggota'],
            'total_kehadiran_kegiatan' => $result['total_kehadiran_kegiatan'],
            'total_kehadiran_rotasi' => $result['total_kehadiran_rotasi'],
            'saldo' => $result['saldo'],
            'total_denda_belum_bayar' => $result['total_denda_belum_bayar'],
            'riwayat_transaksi' => $result['riwayat_transaksi'],
            'riwayatTransaksi' => $result['riwayat_transaksi'],
            'pinjaman_aktif' => $result['pinjaman_aktif'],
            'pinjamanAktif' => $result['pinjaman_aktif']
        ];

        return $this->renderView('anggota/detail', $data);
    }

    public function tetapkanStatusPending()
    {
        $validasi = $this->validate([
            'anggota_id' => 'required|is_natural_no_zero',
            'alasan' => 'required|min_length[5]'
        ]);

        if (!$validasi) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jabatanService->setStatusPending(
            $this->request->getPost('anggota_id'),
            $this->request->getPost('alasan')
        );

        return redirect()->to('admin/members')->with('success', 'Status pending berhasil ditetapkan');
    }

    public function arsipkanAnggota()
    {
        $validasi = $this->validate([
            'anggota_id' => 'required|is_natural_no_zero',
            'alasan' => 'required|min_length[5]'
        ]);

        if (!$validasi) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jabatanService->setNonAktif(
            $this->request->getPost('anggota_id'),
            $this->request->getPost('alasan')
        );

        // Auto-refresh nomor absen setelah archive
        $this->anggotaService->refreshNomorAbsen();

        return redirect()->to('admin/members')->with('success', 'Anggota berhasil diarsipkan');
    }

    public function resignAnggota()
    {
        $validasi = $this->validate([
            'anggota_id' => 'required|is_natural_no_zero',
            'alasan_nonaktif' => 'required|min_length[5]'
        ]);

        if (!$validasi) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $anggotaId = (int) $this->request->getPost('anggota_id');
        $alasanResign = (string) $this->request->getPost('alasan_nonaktif');

        $result = $this->anggotaService->resignAnggota($anggotaId, $alasanResign);

        if ($result['success']) {
            return redirect()->to('admin/members')->with('success', $result['message']);
        }
        return redirect()->back()->with('error', $result['message']);
    }

    public function perbaruiSayye()
    {
        $hasil = $this->jabatanService->updateSayyeBulanan();

        if ($hasil['success']) {
            return redirect()->to('admin/members')->with('success', $hasil['message']);
        }

        return redirect()->to('admin/members')->with('error', $hasil['message']);
    }

    public function formTambah()
    {
        return $this->renderView('anggota/tambah', ['title' => 'Tambah Anggota']);
    }

    public function simpan()
    {
        // Validation rules
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'nomor_telepon' => 'required|numeric',
            'jabatan' => 'required',
            'tanggal_gabung' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $simpanData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'nomor_telepon' => $this->request->getPost('nomor_telepon'),
            'jabatan' => $this->request->getPost('jabatan'),
            'tanggal_gabung' => $this->request->getPost('tanggal_gabung'),
            'surel' => $this->request->getPost('email'), // Optional, might be null
            'status_aktif' => 1,
            'status_pending' => 0
        ];

        $nomor_absen = $this->request->getPost('nomor_absen');
        if ($nomor_absen !== null && $nomor_absen !== '') {
            $new_pos = (int) $nomor_absen;
            $simpanData['nomor_absen'] = null; // Set null dulu agar insert aman dari duplicate

            $this->anggotaModel->insert($simpanData);
            $newId = $this->anggotaModel->getInsertID();

            // Re-sequence
            $allOther = $this->anggotaModel->where('nomor_absen IS NOT NULL')
                             ->where('id !=', $newId)
                             ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
                             ->findAll();

            foreach ($allOther as $m) {
                $this->anggotaModel->update($m['id'], ['nomor_absen' => null]);
            }

            $newSequence = [];
            $inserted = false;
            $current_pos = 1;
            
            foreach ($allOther as $m) {
                if ($current_pos == $new_pos && !$inserted) {
                    $newSequence[] = ['id' => $newId, 'nomor_absen' => $current_pos];
                    $current_pos++;
                    $inserted = true;
                }
                $newSequence[] = ['id' => $m['id'], 'nomor_absen' => $current_pos];
                $current_pos++;
            }
            if (!$inserted) {
                $newSequence[] = ['id' => $newId, 'nomor_absen' => $current_pos];
            }

            foreach ($newSequence as $seq) {
                $this->anggotaModel->update($seq['id'], ['nomor_absen' => $seq['nomor_absen']]);
            }
        } else {
            $this->anggotaModel->insert($simpanData);
        }

        return redirect()->to('admin/members')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function formUbah($id)
    {
        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['anggota'] = $anggota;
        $data['title'] = 'Ubah Anggota';

        return $this->renderView('anggota/ubah', $data);
    }

    public function perbarui($id)
    {
        // Validation rules
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'nomor_telepon' => 'required|numeric',
            'jabatan' => 'required',
            'tanggal_gabung' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil data lama untuk cek perubahan status
        $anggotaLama = $this->anggotaModel->find($id);
        $statusLama = $anggotaLama['status_aktif'] ?? 1;

        $updateData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'nomor_telepon' => $this->request->getPost('nomor_telepon'),
            'jabatan' => $this->request->getPost('jabatan'),
            'tanggal_gabung' => $this->request->getPost('tanggal_gabung'),
            'surel' => $this->request->getPost('email'),
        ];

        $nomor_absen_baru = $this->request->getPost('nomor_absen');
        $nomor_absen_lama = $anggotaLama['nomor_absen'] ?? null;
        
        $db = \Config\Database::connect();
        $db->transStart();

        if ($nomor_absen_baru !== null && $nomor_absen_baru !== '' && $nomor_absen_baru != $nomor_absen_lama) {
            $new_pos = (int) $nomor_absen_baru;

            // Set sementara ke null agar tidak terjadi duplicate key
            $this->anggotaModel->update($id, ['nomor_absen' => null]);
            
            // Ambil semua anggota lain yang memiliki nomor absen
            $allOther = $this->anggotaModel->where('nomor_absen IS NOT NULL')
                             ->where('id !=', $id)
                             ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
                             ->findAll();

            // Set semua yang lain ke null sementara untuk menghindari bentrok UNIQUE constraint
            foreach ($allOther as $m) {
                $this->anggotaModel->update($m['id'], ['nomor_absen' => null]);
            }

            // Sisipkan anggota yang diedit ke posisi yang diinginkan
            $newSequence = [];
            $inserted = false;
            $current_pos = 1;
            
            foreach ($allOther as $m) {
                // Saat mencapai target posisi, masukkan anggota yang diedit
                if ($current_pos == $new_pos && !$inserted) {
                    $newSequence[] = ['id' => $id, 'nomor_absen' => $current_pos];
                    $current_pos++;
                    $inserted = true;
                }
                $newSequence[] = ['id' => $m['id'], 'nomor_absen' => $current_pos];
                $current_pos++;
            }
            
            // Jika posisinya lebih besar dari jumlah data yang ada (misal ditaruh di akhir)
            if (!$inserted) {
                $newSequence[] = ['id' => $id, 'nomor_absen' => $current_pos];
            }

            // Update ulang semua nomor absen
            foreach ($newSequence as $seq) {
                $this->anggotaModel->update($seq['id'], ['nomor_absen' => $seq['nomor_absen']]);
            }
            
            // Kita sudah update anggota yang diedit di dalam array di atas
            // Jadi hapus updateData['nomor_absen'] agar tidak di-update lagi di bawah
            unset($updateData['nomor_absen']);
        }

        // Handle Status
        $status = $this->request->getPost('status');
        $statusBerubah = false;
        if ($status === 'aktif') {
            $updateData['status_aktif'] = 1;
            $updateData['status_pending'] = 0;
            $updateData['tanggal_nonaktif'] = null;
            if ($statusLama == 0) {
                $statusBerubah = true; // Aktifkan kembali
            }
        } elseif ($status === 'pending') {
            $updateData['status_aktif'] = 1;
            $updateData['status_pending'] = 1;
            $updateData['tanggal_nonaktif'] = null;
        } elseif ($status === 'non_aktif') {
            $updateData['status_aktif'] = 0;
            $updateData['status_pending'] = 0;
            $updateData['nomor_absen'] = null;
            $updateData['tanggal_nonaktif'] = date('Y-m-d');
            if ($statusLama == 1) {
                $statusBerubah = true; // Nonaktifkan
            }
        }

        $this->anggotaModel->update($id, $updateData);

        if (isset($db)) {
            $db->transComplete();
            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal memperbarui anggota');
            }
        }

        // Auto-refresh nomor absen jika status berubah (non-aktif atau aktif kembali)
        if ($statusBerubah) {
            $this->anggotaService->refreshNomorAbsen();
        }

        return redirect()->to('admin/members')->with('success', 'Anggota berhasil diperbarui');
    }

    public function hapus($id)
    {
        $id = (int) $id;

        // Ambil data sebelum hapus untuk cek status
        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) {
            return redirect()->to('admin/members')->with('error', 'Anggota tidak ditemukan');
        }

        $wasActive = ($anggota['status_aktif'] ?? 0) == 1;

        // Kosongkan nomor_absen terlebih dahulu agar tidak bentrok dengan UNIQUE constraint
        $this->anggotaModel->update($id, [
            'nomor_absen' => null,
            'status_aktif' => 0,
        ]);

        // Cek jika penunjuk_rotasi menunjuk ke anggota ini, bersihkan referensinya
        $db = \Config\Database::connect();
        $db->table('penunjuk_rotasi')->where('anggota_id_terakhir', $id)->update([
            'anggota_id_terakhir' => null,
            'nomor_absen_terakhir' => null,
        ]);

        $this->anggotaModel->delete($id);

        // Auto-refresh nomor absen jika anggota yang dihapus adalah anggota aktif
        if ($wasActive) {
            $this->anggotaService->refreshNomorAbsen();
        }

        return redirect()->to('admin/members')->with('success', 'Anggota berhasil dihapus');
    }

    public function arsip()
    {
        $data['daftarArsip'] = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('tanggal_nonaktif', 'DESC')
            ->findAll();
        $data['title'] = 'Arsip Anggota';

        return $this->renderView('anggota/arsip', $data);
    }
}
<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\System\PenggunaSistemModel;
use App\Models\Master\AnggotaModel;
use App\Models\System\AuditLogModel;
use App\Traits\Auditable;

class PenggunaController extends BaseController
{
    use Auditable;

    protected $userModel;
    protected $anggotaModel;

    public function __construct()
    {
        $this->userModel = new PenggunaSistemModel();
        $this->anggotaModel = new AnggotaModel();
        $this->initAudit();
    }

    public function daftar()
    {
        // SECURITY: Verifikasi role superadmin untuk akses manajemen pengguna
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        
        $data['daftarPengguna'] = $this->userModel->findAll();
        $data['title'] = 'Manajemen Pengguna Sistem';
        return $this->renderView('pengguna/daftar', $data);
    }

    public function formTambah()
    {
        // SECURITY: Verifikasi role superadmin
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        
        $data['daftarAnggota'] = $this->anggotaModel->where('status_aktif', 1)->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')->findAll();
        $data['title'] = 'Tambah Pengguna';
        return $this->renderView('pengguna/tambah', $data);
    }

    public function simpan()
    {
        // SECURITY: Verifikasi role superadmin
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        
        $rules = [
            'username' => 'required|min_length[4]|is_unique[pengguna_sistem.nama_pengguna]',
            'password' => 'required|min_length[6]',
            'role' => 'required|in_list[superadmin,admin,petugas]',
            'member_id' => 'permit_empty|is_natural_no_zero'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newId = $this->userModel->insert([
            'nama_pengguna' => $this->request->getPost('username'),
            'kata_sandi' => $this->request->getPost('password'),
            'peran' => $this->request->getPost('role'),
            'anggota_id' => $this->request->getPost('member_id') ?: null,
            'aktif' => 1
        ]);

        // Audit logging
        $this->logCreate(AuditLogModel::ENTITY_PENGGUNA, (int) $newId, [
            'username' => $this->request->getPost('username'),
            'role' => $this->request->getPost('role')
        ]);

        return redirect()->to('admin/admins')->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function formUbah($id)
    {
        // SECURITY: Verifikasi role superadmin
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        
        $id = (int) $id;
        $pengguna = $this->userModel->find($id);
        if (!$pengguna) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['pengguna'] = $pengguna;
        $data['daftarAnggota'] = $this->anggotaModel->where('status_aktif', 1)->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')->findAll();
        $data['title'] = 'Edit Pengguna';
        return $this->renderView('pengguna/ubah', $data);
    }

    public function perbarui($id)
    {
        // SECURITY: Verifikasi role superadmin
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        
        $id = (int) $id;
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('admin/admins')->with('error', 'Pengguna tidak ditemukan');
        }

        $rules = [
            'username' => "required|min_length[4]|is_unique[pengguna_sistem.nama_pengguna,id,$id]",
            'role' => 'required|in_list[superadmin,admin,petugas]',
            'member_id' => 'permit_empty|is_natural_no_zero'
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $oldData = $user;
        
        $data = [
            'nama_pengguna' => $this->request->getPost('username'),
            'peran' => $this->request->getPost('role'),
            'anggota_id' => $this->request->getPost('member_id') ?: null,
            'aktif' => $this->request->getPost('active') ? 1 : 0
        ];

        if ($this->request->getPost('password')) {
            $data['kata_sandi'] = $this->request->getPost('password');
        }

        $this->userModel->update($id, $data);
        
        // Audit logging
        $this->logUpdate(AuditLogModel::ENTITY_PENGGUNA, $id, $oldData, $data);

        return redirect()->to('admin/admins')->with('success', 'Pengguna berhasil diperbarui');
    }

    public function hapus($id)
    {
        // SECURITY: Verifikasi role superadmin
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        
        $id = (int) $id;
        
        // IDOR FIX: Tidak bisa hapus akun sendiri
        if ($id === (int) session()->get('id')) {
            return redirect()->to('admin/admins')->with('error', 'Tidak dapat menghapus akun sendiri');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('admin/admins')->with('error', 'Pengguna tidak ditemukan');
        }
        
        // Audit logging sebelum hapus
        $this->logDelete(AuditLogModel::ENTITY_PENGGUNA, $id, $user);

        $this->userModel->delete($id);
        return redirect()->to('admin/admins')->with('success', 'Pengguna berhasil dihapus');
    }
}
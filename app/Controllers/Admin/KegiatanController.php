<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Master\KegiatanModel;

class KegiatanController extends BaseController
{
    protected $kegiatanModel;

    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
    }

    public function daftar()
    {
        $data['activities'] = $this->kegiatanModel
            ->orderBy('tanggal_kegiatan', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
        $data['title'] = 'Daftar Kegiatan';
        return $this->renderView('kegiatan/daftar', $data);
    }

    public function formTambah()
    {
        $data['title'] = 'Tambah Kegiatan';
        return $this->renderView('kegiatan/tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'nama_kegiatan' => $this->request->getPost('activity_name'),
            'tanggal_kegiatan' => $this->request->getPost('activity_date'),
            'jenis_kegiatan' => $this->request->getPost('activity_type'),
            'lokasi' => $this->request->getPost('location'),
            'denda_standar' => $this->request->getPost('default_fine'),
            'status' => 'aktif',
        ];

        // Generate Kode Kegiatan
        $data['kode_kegiatan'] = \App\Services\Core\PembuatKode::generate('KGT', 'kegiatan', 'kode_kegiatan');

        $this->kegiatanModel->insert($data);
        return redirect()->to('/admin/activities')->with('success', 'Kegiatan berhasil ditambahkan');
    }

    public function formUbah($id)
    {
        $data['kegiatan'] = $this->kegiatanModel->find($id);
        $data['title'] = 'Ubah Kegiatan';
        return $this->renderView('kegiatan/ubah', $data);
    }

    public function perbarui($id)
    {
        $updateData = [
            'nama_kegiatan' => $this->request->getPost('activity_name'),
            'tanggal_kegiatan' => $this->request->getPost('activity_date'),
            'jenis_kegiatan' => $this->request->getPost('activity_type'),
            'lokasi' => $this->request->getPost('location'),
            'denda_standar' => $this->request->getPost('default_fine'),
        ];
        
        $this->kegiatanModel->update($id, $updateData);
        return redirect()->to('admin/activities')->with('success', 'Kegiatan berhasil diperbarui');
    }

    public function hapus($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return redirect()->back()->with('error', 'Kegiatan tidak ditemukan');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Unlink transaksi_keuangan linked to attendance or activity
            $kehadiranIds = $db->table('kehadiran_kegiatan')
                ->select('id')
                ->where('kegiatan_id', $id)
                ->get()
                ->getResultArray();

            if (!empty($kehadiranIds)) {
                $ids = array_column($kehadiranIds, 'id');
                $db->table('transaksi_keuangan')
                    ->whereIn('kehadiran_kegiatan_id', $ids)
                    ->update(['kehadiran_kegiatan_id' => null]);
            }

            $db->table('transaksi_keuangan')
                ->where('kegiatan_id', $id)
                ->update(['kegiatan_id' => null]);

            // Delete child attendance and notes records
            $db->table('catatan_kehadiran_kegiatan')->where('kegiatan_id', $id)->delete();
            $db->table('kehadiran_kegiatan')->where('kegiatan_id', $id)->delete();

            // Delete main activity
            $this->kegiatanModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Gagal menghapus kegiatan.');
            }

            return redirect()->back()->with('success', 'Kegiatan berhasil dihapus');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal hapus kegiatan ID ' . $id . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus kegiatan: ' . $e->getMessage());
        }
    }
}
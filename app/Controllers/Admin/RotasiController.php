<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Rotation\JadwalRotasiModel;
use App\Models\Rotation\RotasiModel;
use App\Models\Master\AnggotaModel;
use App\Models\Rotation\PenunjukRotasiModel;
use App\Services\Rotation\RotasiService;
use App\Services\Rotation\SinkronisasiRotasiService;

class RotasiController extends BaseController
{
    protected $jadwalModel;
    protected $rotasiModel;
    protected $anggotaModel;
    protected $pointerModel;
    protected $rotasiService;

    public function __construct()
    {
        $this->jadwalModel = new JadwalRotasiModel();
        $this->rotasiModel = new RotasiModel();
        $this->anggotaModel = new AnggotaModel();
        $this->pointerModel = new PenunjukRotasiModel();
        $this->rotasiService = new RotasiService();
    }

    public function backfillKehadiranRotasi()
    {
        $service = new SinkronisasiRotasiService();
        $result = $service->backfillKehadiranRotasi();
        return $this->jsonResponse($result);
    }

    public function tampil()
    {
        $statistik = $this->rotasiService->ambilStatistikRotasi();
        foreach ($statistik as &$s) {
            $s['color'] = $this->rotasiService->dapatkanWarnaJenis($s['type']);
            $s['next_member'] = 'Otomatis';
        }

        $data['statistikRotasi'] = $statistik;
        $data['daftarAnggota'] = $this->anggotaModel->where('status_aktif', 1)->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')->findAll();
        $data['title'] = 'Sistem Rotasi';

        return $this->renderView('rotasi/index', $data);
    }

    public function jadwal($jenis)
    {
        // Map URL type to View file
        $petaTampilan = [
            'mekemit' => 'rotasi/piket_penjaga',
            'nunas' => 'rotasi/tugas_pergi',
            'malang' => 'rotasi/uang_saku',
            'pesuan-ambu' => 'rotasi/bawa_barang',
            'dudonan-banten' => 'rotasi/dudonan_banten',
            'dudonan-mendak' => 'rotasi/dudonan_mendak'
        ];

        if (!array_key_exists($jenis, $petaTampilan)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Jadwal ' . ucwords(str_replace('-', ' ', $jenis)),
            'jenisRotasi' => $jenis
        ];

        return $this->renderView($petaTampilan[$jenis], $data);
    }

    public function kegiatan()
    {
        $jenis = [
            'mekemit' => ['label' => 'Mekemit', 'color' => 'primary'],
            'nunas' => ['label' => 'Giliran Nunas', 'color' => 'success'],
            'malang' => ['label' => 'Giliran Malang', 'color' => 'warning'],
            'pesuan-ambu' => ['label' => 'Giliran Pesuan Ambu', 'color' => 'info'],
            'dudonan-banten' => ['label' => 'Giliran Dudonan Banten', 'color' => 'secondary'],
            'dudonan-mendak' => ['label' => 'Giliran Dudonan Mendak', 'color' => 'dark'],
        ];

        return $this->renderView('rotasi/kegiatan_rotasi', [
            'title' => 'Kegiatan Rotasi',
            'daftarJenis' => $jenis,
            'barisPerJenis' => $this->rotasiService->ambilKegiatanRotasiTerbaru(),
        ]);
    }

    public function formUbahJadwal($id)
    {
        $id = (int) $id;
        $jadwal = $this->rotasiService->ambilDataFormUbahJadwal($id);
        if (!$jadwal) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->renderView('rotasi/edit_jadwal', [
            'title' => 'Edit Jadwal Rotasi',
            'jadwal' => $jadwal,
            'modeHapus' => (int) ($this->request->getGet('delete') ?? 0) === 1,
        ]);
    }

    public function perbaruiJadwal($id)
    {
        $id = (int) $id;
        $jadwal = $this->rotasiService->ambilDataFormUbahJadwal($id);
        if (!$jadwal) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $tanggal = (string) ($this->request->getPost('tanggal_rotasi') ?? '');
        $status = (string) ($this->request->getPost('status') ?? '');
        if ($tanggal === '' || $status === '') {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid');
        }

        $update = $this->rotasiService->bangunPayloadPerbaruiJadwal($jadwal, $this->request->getPost());

        $result = $this->rotasiService->perbaruiJadwalRotasi($id, $update);
        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Gagal memperbarui');
        }

        return redirect()->to('admin/sistem-rotasi/kegiatan')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function hapusJadwal($id)
    {
        $id = (int) $id;
        $result = $this->rotasiService->hapusJadwalRotasi($id);
        if (!($result['success'] ?? false)) {
            return redirect()->back()->with('error', $result['message'] ?? 'Jadwal tidak ditemukan');
        }

        return redirect()->to('admin/sistem-rotasi/kegiatan')->with('success', 'Jadwal berhasil dihapus');
    }

    public function perbaruiDetailJadwal()
    {
        $id = (int) $this->request->getPost('jadwal_id');
        $tanggal = $this->request->getPost('tanggal_rotasi');
        $status = $this->request->getPost('status');
        if ($id <= 0 || !$tanggal || !$status) {
            return $this->jsonResponse(['success' => false, 'message' => 'Data tidak valid']);
        }

        $jadwal = $this->rotasiService->ambilDataFormUbahJadwal($id);
        if (!$jadwal) {
            return $this->jsonResponse(['success' => false, 'message' => 'Jadwal tidak ditemukan']);
        }

        $update = $this->rotasiService->bangunPayloadPerbaruiJadwal($jadwal, $this->request->getPost());

        return $this->jsonResponse($this->rotasiService->perbaruiJadwalRotasi($id, $update));
    }

    public function apiHapusJadwal($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID tidak valid']);
        }

        return $this->jsonResponse($this->rotasiService->hapusJadwalRotasi($id));
    }

    public function buatJadwal()
    {
        // Validasi input
        $jenis = $this->request->getPost('rotation_type');
        $tanggal = $this->request->getPost('rotation_date');
        $kuota = $this->request->getPost('jumlah_orang');
        $dendaDasar = $this->request->getPost('denda_dasar');
        
        // Validasi required fields
        if (empty($jenis)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Jenis rotasi wajib dipilih'], 400);
        }
        
        if (empty($tanggal)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Tanggal rotasi wajib diisi'], 400);
        }
        
        // Validasi format tanggal
        $parsedDate = date_create($tanggal);
        if ($parsedDate === false) {
            return $this->jsonResponse(['success' => false, 'message' => 'Format tanggal tidak valid'], 400);
        }
        
        // Whitelist jenis rotasi
        $jenisValid = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        if (!in_array($jenis, $jenisValid, true)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Jenis rotasi tidak valid'], 400);
        }
        
        // Validasi kuota (harus angka positif)
        if ($kuota !== null && $kuota !== '') {
            $kuotaInt = (int) $kuota;
            if ($kuotaInt < 1 || $kuotaInt > 100) {
                return $this->jsonResponse(['success' => false, 'message' => 'Kuota harus antara 1-100'], 400);
            }
        }
        
        // New fields for malang (barang) and pesuan-ambu
        $jumlahBarang = $this->request->getPost('jumlah_barang');
        $keteranganBarang = $this->request->getPost('keterangan_barang');
        $jumlahAmbuTarget = $this->request->getPost('jumlah_ambu_target');
        
        // Determine jenis_denda based on rotation type
        $jenisDenda = 'uang'; // default for mekemit/nunas
        if ($jenis === 'malang') {
            $jenisDenda = 'barang';
        } elseif ($jenis === 'pesuan-ambu') {
            $jenisDenda = 'ambu';
        }
        
        $modePeserta = (string) ($this->request->getPost('mode_peserta') ?? '');
        if (empty($modePeserta)) {
            $modePeserta = ((int) ($this->request->getPost('mode_grup') ?? 0) === 1) ? 'grup' : 'kuota';
        }

        $options = [
            'mode_peserta' => $modePeserta,
            'mode_grup' => ($modePeserta === 'grup') ? 1 : 0,
            'jumlah_grup' => max(2, (int) ($this->request->getPost('jumlah_grup') ?? 4)),
            'grup_ke' => (int) ($this->request->getPost('grup_ke') ?? $this->request->getPost('grup_mulai') ?? 0),
            'status_awal' => (string) ($this->request->getPost('status_awal') ?? 'Menunggu'),
            'auto_pengganti' => (int) ($this->request->getPost('auto_pengganti') ?? 0),
            'maks_pengganti' => (int) ($this->request->getPost('maks_pengganti') ?? 0),
            'jenis_denda' => $jenisDenda,
            'jumlah_barang' => $jumlahBarang !== null ? (int) $jumlahBarang : 0,
            'keterangan_barang' => $keteranganBarang !== null ? trim($keteranganBarang) : null,
            'jumlah_ambu_target' => $jumlahAmbuTarget !== null ? (int) $jumlahAmbuTarget : 0,
        ];

        $result = $this->rotasiService->buatJadwal($jenis, $tanggal, $kuota, session()->get('id'), $dendaDasar, $options);

        return $this->jsonResponse($result);
    }

    public function previewGrup()
    {
        $jumlahGrup = max(2, (int) ($this->request->getPost('jumlah_grup') ?? 4));
        $data = $this->rotasiService->previewPembagianGrup($jumlahGrup);
        return $this->jsonResponse([
            'success' => true,
            'jumlah_grup' => $jumlahGrup,
            'groups' => $data
        ]);
    }

    public function bulkKehadiran()
    {
        $jadwalId = (int) ($this->request->getPost('jadwal_id') ?? 0);
        $status = (string) ($this->request->getPost('status') ?? 'Hadir');
        $type = (string) ($this->request->getPost('rotation_type') ?? '');
        $date = (string) ($this->request->getPost('rotation_date') ?? '');
        $sesi = (int) ($this->request->getPost('sesi') ?? 0);

        if ($jadwalId <= 0 && (!empty($type) && !empty($date))) {
            $q = $this->jadwalModel->where('jenis_rotasi_kode', $type)->where('tanggal_rotasi', $date);
            if ($sesi > 0) {
                $q->where('sesi_ke', $sesi);
            }
            $j = $q->orderBy('sesi_ke', 'DESC')->first();
            if ($j) {
                $jadwalId = (int) $j['id'];
            }
        }

        if ($jadwalId <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
        }

        $result = $this->rotasiService->bulkSetKehadiran($jadwalId, $status);
        return $this->jsonResponse($result);
    }

    public function ambilJadwal()
    {
        $type = (string) $this->request->getGet('rotation_type');
        $date = (string) $this->request->getGet('rotation_date');
        $sesi = (int) ($this->request->getGet('sesi') ?? 0);

        $result = $this->rotasiService->ambilJadwalRotasi($type, $date, $sesi);

        return $this->jsonResponse($result);
    }

    public function hapusDetailRotasi($id)
    {
        return $this->jsonResponse($this->rotasiService->hapusDetailRotasi((int) $id));
    }

    public function hapusJadwalTanggal()
    {
        $type = (string) $this->request->getPost('rotation_type');
        $date = (string) $this->request->getPost('rotation_date');
        $sesi = (int) ($this->request->getPost('sesi') ?? 0);

        return $this->jsonResponse($this->rotasiService->hapusJadwalBerdasarkanTanggal($type, $date, $sesi));
    }

    public function ubahJadwalTanggal()
    {
        $type = (string) $this->request->getPost('rotation_type');
        $oldDate = (string) $this->request->getPost('old_date');
        $newDate = (string) $this->request->getPost('new_date');
        $sesi = (int) ($this->request->getPost('sesi') ?? 0);

        return $this->jsonResponse($this->rotasiService->pindahkanJadwalRotasi($type, $oldDate, $newDate, $sesi));
    }

    public function simpanItem()
    {
        $rotasiId = (int) $this->request->getPost('rotasi_id');
        $namaItem = (string) $this->request->getPost('item_name');
        $catatan = $this->request->getPost('notes');

        return $this->jsonResponse($this->rotasiService->simpanItemRotasi($rotasiId, $namaItem, $catatan));
    }

    public function simpanAbsen()
    {
        $type = '';
        $items = [];

        $postType = $this->request->getPost('rotation_type');
        if ($postType !== null && $postType !== '') {
            $type = (string) $postType;
            $raw = $this->request->getPost('attendance');
            if (is_string($raw)) {
                $items = json_decode($raw, false) ?? [];
            } elseif (is_array($raw)) {
                $items = $raw;
            }
        } else {
            try {
                $json = $this->request->getJSON();
                if ($json) {
                    $type = (string) ($json->rotation_type ?? '');
                    $items = $json->attendance ?? [];
                }
            } catch (\Throwable $e) {
                // Ignore parse errors if request is not JSON
            }
        }

        if (empty($type)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Jenis rotasi tidak valid']);
        }

        if (empty($items)) {
            return $this->jsonResponse(['success' => true, 'message' => 'Tidak ada data absensi untuk disimpan']);
        }

        // Konversi objek/array ke format terstandar
        $itemsArray = [];
        foreach ($items as $it) {
            if (is_object($it)) {
                $itemsArray[] = [
                    'rotation_id' => (int) ($it->rotation_id ?? 0),
                    'status' => (string) ($it->status ?? ''),
                ];
            } elseif (is_array($it)) {
                $itemsArray[] = [
                    'rotation_id' => (int) ($it['rotation_id'] ?? 0),
                    'status' => (string) ($it['status'] ?? ''),
                ];
            }
        }

        $result = $this->rotasiService->simpanAbsenRotasi($type, $itemsArray);

        return $this->jsonResponse($result);
    }

    public function tandaiKehadiran()
    {
        $type = (string) $this->request->getPost('rotation_type');
        $date = (string) $this->request->getPost('rotation_date');
        $sesi = (int) ($this->request->getPost('sesi') ?? 0);
        $memberId = (int) $this->request->getPost('member_id');
        $action = (string) $this->request->getPost('action'); // 'hadir' or 'denda'

        $result = $this->rotasiService->tandaiKehadiranRotasi($type, $date, $sesi, $memberId, $action);

        return $this->jsonResponse($result);
    }

    public function riwayatBulanan()
    {
        $type = (string) $this->request->getGet('rotation_type');
        $year = (string) $this->request->getGet('year');
        $month = (string) $this->request->getGet('month');

        $result = $this->rotasiService->riwayatBulananRotasi($type, $year, $month);

        return $this->jsonResponse($result);
    }

    public function perbaruiPenunjuk()
    {
        $type = (string) $this->request->getPost('rotation_type');
        $memberId = (int) $this->request->getPost('member_id');

        return $this->jsonResponse($this->rotasiService->simpanPenunjukRotasi($type, $memberId));
    }

    public function formCatatanKehadiran($rotasiId)
    {
        $rotasiId = (int) $rotasiId;
        $rotasi = $this->rotasiModel->find($rotasiId);
        if (!$rotasi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $jadwal = $this->jadwalModel->find((int) ($rotasi['jadwal_rotasi_id'] ?? 0));
        if (!$jadwal) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $type = (string) ($jadwal['jenis_rotasi_kode'] ?? '');
        $member = $this->anggotaModel->find((int) ($rotasi['anggota_id'] ?? 0));

        return $this->renderView('rotasi/note_kehadiran', [
            'title' => 'Catatan Kehadiran Rotasi',
            'jenisRotasi' => $type,
            'tanggalRotasi' => (string) ($jadwal['tanggal_rotasi'] ?? ''),
            'sesi' => (int) ($jadwal['sesi_ke'] ?? 1),
            'rotasi' => $rotasi,
            'anggota' => $member,
            'catatan' => (string) ($this->rotasiService->ambilCatatanKehadiran($rotasiId, $type) ?? ''),
        ]);
    }

    public function simpanCatatanKehadiran($rotasiId)
    {
        $rotasiId = (int) $rotasiId;
        $rotasi = $this->rotasiModel->find($rotasiId);
        if (!$rotasi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $jadwal = $this->jadwalModel->find((int) ($rotasi['jadwal_rotasi_id'] ?? 0));
        if (!$jadwal) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $type = (string) ($jadwal['jenis_rotasi_kode'] ?? '');
        $catatan = trim((string) ($this->request->getPost('catatan') ?? ''));

        $result = $this->rotasiService->simpanCatatanKehadiranRotasi($rotasiId, $type, $catatan, (int) session()->get('id'));
        if (!($result['success'] ?? false)) {
            return redirect()->to('admin/sistem-rotasi')->with('error', $result['message'] ?? 'Gagal menyimpan');
        }

        return redirect()->to('admin/sistem-rotasi/' . $type . '?date=' . urlencode((string) ($jadwal['tanggal_rotasi'] ?? '')))->with('success', 'Catatan tersimpan');
    }

    public function formPointer($jenis)
    {
        $jenis = (string) $jenis;
        $allowed = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        if (!in_array($jenis, $allowed, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $pointer = $this->pointerModel->where('jenis_rotasi_kode', $jenis)->first();
        $members = $this->anggotaModel->where('status_aktif', 1)->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')->findAll();

        return $this->renderView('rotasi/pointer', [
            'title' => 'Atur Giliran Terakhir',
            'jenisRotasi' => $jenis,
            'idAnggotaPenunjuk' => (int) ($pointer['anggota_id_terakhir'] ?? 0),
            'daftarAnggota' => $members,
        ]);
    }

    public function simpanPointer($type)
    {
        $type = (string) $type;
        $allowed = ['mekemit', 'nunas', 'malang', 'pesuan-ambu', 'dudonan-banten', 'dudonan-mendak'];
        if (!in_array($type, $allowed, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $memberId = (int) ($this->request->getPost('member_id') ?? 0);
        $result = $this->rotasiService->simpanPenunjukRotasi($type, $memberId);
        if (!($result['success'] ?? false)) {
            return redirect()->to('admin/sistem-rotasi')->with('error', $result['message'] ?? 'Gagal menyimpan');
        }

        return redirect()->to('admin/sistem-rotasi')->with('success', 'Giliran terakhir berhasil diperbarui');
    }

    public function formTukarJadwal()
    {
        $type = (string) ($this->request->getGet('rotation_type') ?? '');
        $date = (string) ($this->request->getGet('rotation_date') ?? '');
        $sesi = (int) ($this->request->getGet('sesi') ?? 0);
        $memberA = (int) ($this->request->getGet('member_id_a') ?? 0);

        if ($type === '' || $date === '') {
            return redirect()->to('admin/sistem-rotasi');
        }

        $data = $this->rotasiService->ambilDataFormTukarJadwal($type, $date, $sesi, $memberA);
        if (!($data['success'] ?? true)) {
            return redirect()->to('admin/sistem-rotasi/' . $type)->with('error', $data['message'] ?? 'Jadwal tidak ditemukan');
        }

        return $this->renderView('rotasi/tukar_jadwal', [
            'title' => 'Tukar Jadwal',
            'jenisRotasi' => $type,
            'tanggalRotasi' => $date,
            'sesi' => $data['sesi'],
            'sesiTersedia' => $data['sesiTersedia'],
            'daftarRotasi' => $data['daftarRotasi'],
            'idAnggotaA' => $data['idAnggotaA'],
        ]);
    }

    public function prosesTukarJadwal()
    {
        $type = (string) ($this->request->getPost('rotation_type') ?? '');
        $date = (string) ($this->request->getPost('rotation_date') ?? '');
        $sesi = (int) ($this->request->getPost('sesi') ?? 0);
        $a = (int) ($this->request->getPost('member_id_a') ?? 0);
        $b = (int) ($this->request->getPost('member_id_b') ?? 0);

        $res = $this->rotasiService->tukarJadwalRotasi($type, $date, $sesi, $a, $b);
        if (!($res['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $res['message'] ?? 'Gagal tukar jadwal');
        }

        return redirect()->to('admin/sistem-rotasi/' . $type . '?date=' . urlencode($date))->with('success', 'Jadwal berhasil ditukar');
    }

    public function apiTukarJadwal()
    {
        $type = (string) ($this->request->getPost('rotation_type') ?? '');
        $date = (string) ($this->request->getPost('rotation_date') ?? '');
        $sesi = (int) ($this->request->getPost('sesi') ?? 0);
        $a = (int) ($this->request->getPost('member_id_a') ?? 0);
        $b = (int) ($this->request->getPost('member_id_b') ?? 0);

        return $this->jsonResponse($this->rotasiService->tukarJadwalRotasi($type, $date, $sesi, $a, $b));
    }
}
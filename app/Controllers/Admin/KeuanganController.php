<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Finance\TransaksiKeuanganModel;
use App\Models\Finance\NotaModel;
use App\Models\Finance\KeuanganAnggotaModel;
use App\Services\Finance\NotaService;
use App\Services\Finance\SaldoService;
use App\Services\Finance\RiwayatService;
use App\Services\Finance\KeuanganService;
use App\Traits\Auditable;

class KeuanganController extends BaseController
{
    use Auditable;
    protected $keuanganModel;
    protected $notaModel;
    protected $anggotaModel;
    protected $pinjamanModel;
    protected $notaService;
    protected $saldoService;
    protected $riwayatService;
    protected $keuanganAnggotaModel;
    protected $keuanganService;

    public function __construct()
    {
        $this->keuanganModel = new TransaksiKeuanganModel();
        $this->notaModel = new NotaModel();
        $this->anggotaModel = new \App\Models\Master\AnggotaModel();
        $this->pinjamanModel = new \App\Models\Finance\PinjamanModel();
        $this->notaService = new NotaService();
        $this->saldoService = new SaldoService();
        $this->riwayatService = new RiwayatService();
        $this->keuanganAnggotaModel = new KeuanganAnggotaModel();
        $this->keuanganService = new KeuanganService();
        $this->initAudit();
    }

    public function tampil()
    {
        $db = \Config\Database::connect();

        // 1. Summary Cards
        $totalIncome = $db->table('transaksi_keuangan')->selectSum('jumlah_pemasukan')->get()->getRowArray()['jumlah_pemasukan'] ?? 0;
        $totalExpense = $db->table('transaksi_keuangan')->selectSum('jumlah_pengeluaran')->get()->getRowArray()['jumlah_pengeluaran'] ?? 0;
        $currentBalance = $totalIncome - $totalExpense;

        $thisMonth = date('Y-m');
        $incomeMonth = $db->table('transaksi_keuangan')->where('DATE_FORMAT(tanggal_transaksi, "%Y-%m")', $thisMonth)->selectSum('jumlah_pemasukan')->get()->getRowArray()['jumlah_pemasukan'] ?? 0;
        $expenseMonth = $db->table('transaksi_keuangan')->where('DATE_FORMAT(tanggal_transaksi, "%Y-%m")', $thisMonth)->selectSum('jumlah_pengeluaran')->get()->getRowArray()['jumlah_pengeluaran'] ?? 0;

        $funds = []; // Removed dana_kas grouping

        // 2. Pinjaman / Piutang Summary
        $pinjamanStats = $db->table('pinjaman')
            ->select('
                COUNT(*) as total_pinjaman,
                SUM(jumlah_pinjaman) as total_pinjam,
                SUM(jumlah_pembayaran) as total_bayar,
                SUM(sisa_tagihan) as total_sisa
            ')
            ->where('status', 'aktif')
            ->get()->getRowArray();

        $activeLoans = $db->table('pinjaman p')
            ->select('p.id, p.kode_pinjaman, p.anggota_id, p.jumlah_pinjaman, p.sisa_tagihan, p.tanggal_transaksi, a.nama_lengkap, a.kode_anggota')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->where('p.status', 'aktif')
            ->where('p.sisa_tagihan >', 0)
            ->orderBy('p.tanggal_transaksi', 'DESC')
            ->limit(10)
            ->get()->getResultArray();

        // 3. Chart Data (Last 12 Months)
        $chartData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $inc = $db->table('transaksi_keuangan')->where('DATE_FORMAT(tanggal_transaksi, "%Y-%m")', $month)->selectSum('jumlah_pemasukan')->get()->getRowArray()['jumlah_pemasukan'] ?? 0;
            $exp = $db->table('transaksi_keuangan')->where('DATE_FORMAT(tanggal_transaksi, "%Y-%m")', $month)->selectSum('jumlah_pengeluaran')->get()->getRowArray()['jumlah_pengeluaran'] ?? 0;
            $chartData['labels'][] = date('M Y', strtotime($month . '-01'));
            $chartData['income'][] = (int)$inc;
            $chartData['expense'][] = (int)$exp;
        }

        // 4. Recent Transactions
        $transactions = $this->keuanganModel
            ->orderBy('tanggal_transaksi', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->findAll();

        $mapped = array_map(function($t) {
            return [
                'id' => $t['id'],
                'kode' => $t['kode_transaksi'],
                'transaction_date' => $t['tanggal_transaksi'],
                'description' => $t['deskripsi'],
                'income_amount' => $t['jumlah_pemasukan'],
                'expense_amount' => $t['jumlah_pengeluaran'],
                'transaction_type' => $t['jenis_transaksi'],
                'dana_kas' => $t['dana_kas'] ?? 'pendapatan',
                'category' => $t['kategori_id'] // Assuming migration ran
            ];
        }, $transactions);

        $data = [
            'title' => 'Dashboard Keuangan',
            'summary' => [
                'balance' => $currentBalance,
                'income_total' => $totalIncome,
                'expense_total' => $totalExpense,
                'income_month' => $incomeMonth,
                'expense_month' => $expenseMonth
            ],
            'funds' => $funds,
            'chart' => $chartData,
            'recent_transactions' => $mapped,
            // Pinjaman data
            'pinjaman_stats' => [
                'total_pinjaman' => (int) ($pinjamanStats['total_pinjaman'] ?? 0),
                'total_pinjam' => (float) ($pinjamanStats['total_pinjam'] ?? 0),
                'total_bayar' => (float) ($pinjamanStats['total_bayar'] ?? 0),
                'total_sisa' => (float) ($pinjamanStats['total_sisa'] ?? 0),
            ],
            'active_loans' => $activeLoans,
        ];

        return $this->renderView('keuangan/dashboard', $data);
    }

    public function formPemasukan()
    {
        // Get categories from DB if table exists, else hardcode
        $db = \Config\Database::connect();
        $categories = [];
        if ($db->tableExists('kategori_pengeluaran')) {
            $categories = $db->table('kategori_pengeluaran')->where('status', 'aktif')->get()->getResultArray();
        }

        // Get Kelian for dropdown
        $daftarKelian = $this->anggotaModel->getKelian();

        return $this->renderView('keuangan/form_pemasukan', [
            'title' => 'Catat Pemasukan',
            'categories' => $categories,
            'daftarKelian' => $daftarKelian,
            'members' => $this->anggotaModel->where('status_aktif', 1)->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')->findAll()
        ]);
    }

    public function formPengeluaran()
    {
        $db = \Config\Database::connect();
        $categories = [];
        if ($db->tableExists('kategori_pengeluaran')) {
            $categories = $db->table('kategori_pengeluaran')->where('status', 'aktif')->get()->getResultArray();
        }
        
        // Get Kelian for dropdown
        $daftarKelian = $this->anggotaModel->getKelian();

        return $this->renderView('keuangan/form_pengeluaran', [
            'title' => 'Catat Pengeluaran',
            'categories' => $categories,
            'daftarKelian' => $daftarKelian
        ]);
    }

    public function formPinjaman()
    {
        // Get Kelian for dropdown
        $daftarKelian = $this->anggotaModel->getKelian();
        $globalBalance = $this->keuanganService->getSaldoKasTerakhir();
        return $this->renderView('keuangan/form_pinjaman', [
            'title' => 'Catat Pinjaman',
            'members' => $this->anggotaModel->where('status_aktif', 1)->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')->findAll(),
            'daftarKelian' => $daftarKelian,
            'globalBalance' => $globalBalance,
        ]);
    }

    public function formCicilan()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pinjaman p')
            ->select('p.id, p.kode_pinjaman, p.anggota_id, p.sisa_tagihan, a.nama_lengkap, a.kode_anggota')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->where('p.status', 'aktif')
            ->orderBy('p.created_at', 'DESC');

        $memberId = (int) ($this->request->getGet('member_id') ?? 0);
        if ($memberId > 0) {
            $builder->where('p.anggota_id', $memberId);
        }

        $pinjamanAktif = $builder->get()->getResultArray();

        return $this->renderView('keuangan/form_cicilan', [
            'title' => 'Catat Cicilan Pinjaman',
            'pinjamanAktif' => $pinjamanAktif,
            'selectedMemberId' => $memberId,
        ]);
    }


    public function simpanPemasukan()
    {
        $rules = [
            'date' => 'required|valid_date',
            'amount' => 'required|numeric',
            'description' => 'required',
            'category' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $danaKas = 'pendapatan';

        $pemberi = $this->request->getPost('from_who') ?: 'Umum';
        $penerimaId = $this->request->getPost('kelian_id');
        $anggotaId = $this->request->getPost('member_id') ?: null;
        $deskripsi = $this->request->getPost('description') . ' (' . $this->request->getPost('category') . ')';
        $deskripsiLengkap = "Terima dari: $pemberi | " . $deskripsi;
        $bruto = (float) $this->request->getPost('amount');
        $pajakPersen = $this->request->getPost('pajak_persen');
        $pajakPersen = ($pajakPersen === '' || $pajakPersen === null) ? null : (float) $pajakPersen;
        $potAdmin = (float) ($this->request->getPost('potongan_admin') ?: 0);
        $potLain = (float) ($this->request->getPost('potongan_lain') ?: 0);
        $pajakNominal = $pajakPersen !== null ? round($bruto * ($pajakPersen / 100), 2) : 0.0;
        $netto = $bruto - $pajakNominal - $potAdmin - $potLain;
        if ($netto < 0) {
            return redirect()->back()->withInput()->with('error', 'Total netto tidak boleh negatif. Periksa pajak/potongan.');
        }

        $result = $this->keuanganService->catatPemasukan([
            'tanggal_transaksi' => $this->request->getPost('date'),
            'deskripsi' => $deskripsiLengkap,
            'netto' => $netto,
            'bruto' => $bruto,
            'dana_kas' => $danaKas,
            'anggota_id' => $anggotaId,
            'penerima_id' => $penerimaId,
            'pajak_persen' => $pajakPersen,
            'pajak_nominal' => $pajakNominal,
            'potongan_admin' => $potAdmin,
            'potongan_lain' => $potLain,
            'dibuat_oleh' => $this->getCurrentUserId(),
        ]);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Gagal mencatat pemasukan');
        }

        return redirect()->to('admin/finance/receipts/' . $result['nota_id'])->with('success', 'Pemasukan berhasil dicatat');
    }

    public function simpanPengeluaran()
    {
        $rules = [
            'date' => 'required|valid_date',
            'amount' => 'required|numeric',
            'description' => 'required',
            'receiver' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $danaKas = 'pendapatan';

        $penerima = $this->request->getPost('receiver');
        $pemberiId = $this->request->getPost('kelian_id');
        $deskripsi = $this->request->getPost('description');
        $deskripsiLengkap = "Dibayarkan kepada: $penerima | " . $deskripsi;
        $bruto = (float) $this->request->getPost('amount');
        $pajakPersen = $this->request->getPost('pajak_persen');
        $pajakPersen = ($pajakPersen === '' || $pajakPersen === null) ? null : (float) $pajakPersen;
        $potAdmin = (float) ($this->request->getPost('potongan_admin') ?: 0);
        $potLain = (float) ($this->request->getPost('potongan_lain') ?: 0);
        $pajakNominal = $pajakPersen !== null ? round($bruto * ($pajakPersen / 100), 2) : 0.0;
        $netto = $bruto - $pajakNominal - $potAdmin - $potLain;
        if ($netto < 0) {
            return redirect()->back()->withInput()->with('error', 'Total netto tidak boleh negatif. Periksa pajak/potongan.');
        }

        $result = $this->keuanganService->catatPengeluaran([
            'tanggal_transaksi' => $this->request->getPost('date'),
            'deskripsi' => $deskripsiLengkap,
            'netto' => $netto,
            'bruto' => $bruto,
            'dana_kas' => $danaKas,
            'pemberi_id' => $pemberiId,
            'pajak_persen' => $pajakPersen,
            'pajak_nominal' => $pajakNominal,
            'potongan_admin' => $potAdmin,
            'potongan_lain' => $potLain,
            'dibuat_oleh' => $this->getCurrentUserId(),
        ]);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Gagal mencatat pengeluaran');
        }

        return redirect()->to('admin/finance/receipts/' . $result['nota_id'])->with('success', 'Pengeluaran berhasil disimpan');
    }

    public function simpanPinjaman()
    {
        $rules = [
            'date' => 'required|valid_date[Y-m-d]',
            'member_id' => 'required|numeric',
            'amount' => 'required|numeric|greater_than[0]',
            'description' => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $memberId = (int) $this->request->getPost('member_id');
        $pemberiPinjamanId = $this->request->getPost('kelian_id');
        $amount = (float) $this->request->getPost('amount');

        $member = $this->anggotaModel->find($memberId);
        $memberName = $member ? $member['nama_lengkap'] : 'Unknown';
        $deskripsi = "Pinjaman Anggota: $memberName | " . $this->request->getPost('description');

        $result = $this->keuanganService->catatPinjaman([
            'tanggal_transaksi' => $this->request->getPost('date'),
            'anggota_id' => $memberId,
            'pemberi_pinjaman_id' => $pemberiPinjamanId,
            'jumlah_pinjaman' => $amount,
            'keterangan' => $deskripsi,
            'dibuat_oleh' => $this->getCurrentUserId(),
            'dana_kas' => 'pendapatan',
        ]);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Gagal mencatat pinjaman');
        }

        return redirect()->to('admin/finance/receipts/' . $result['nota_id'])->with('success', 'Pinjaman berhasil dicatat');
    }

    public function simpanCicilan()
    {
        $rules = [
            'date' => 'required|valid_date[Y-m-d]',
            'pinjaman_id' => 'required|numeric',
            'amount' => 'required|numeric|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pinjamanId = (int) $this->request->getPost('pinjaman_id');
        $amount = (float) $this->request->getPost('amount');
        if ($amount <= 0) {
            return redirect()->back()->withInput()->with('error', 'Nominal cicilan tidak valid');
        }

        $result = $this->keuanganService->catatCicilan([
            'tanggal_transaksi' => $this->request->getPost('date'),
            'pinjaman_id' => $pinjamanId,
            'jumlah_cicilan' => $amount,
            'dibuat_oleh' => $this->getCurrentUserId(),
        ]);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Gagal mencatat cicilan');
        }

        return redirect()->to('admin/finance/receipts/' . $result['nota_id'])->with('success', 'Cicilan berhasil dicatat');
    }

    public function riwayatTransaksi()
    {
        $from = $this->request->getGet('from');
        $to = $this->request->getGet('to');
        $jenis = $this->request->getGet('jenis');
        $status = $this->request->getGet('status');
        $q = $this->request->getGet('q');

        $builder = $this->keuanganModel
            ->select('transaksi_keuangan.*, anggota.nama_lengkap as anggota_nama, anggota.kode_anggota as anggota_kode')
            ->join('anggota', 'anggota.id = transaksi_keuangan.anggota_id', 'left');

        if ($from) $builder->where('tanggal_transaksi >=', $from);
        if ($to) $builder->where('tanggal_transaksi <=', $to);
        if ($jenis) $builder->where('jenis_transaksi', $jenis);
        if ($status) $builder->where('status_bayar', $status);
        if ($q) {
            $builder->groupStart()
                ->like('kode_transaksi', $q)
                ->orLike('deskripsi', $q)
                ->orLike('anggota.nama_lengkap', $q)
                ->orLike('anggota.kode_anggota', $q)
                ->groupEnd();
        }

        $transactions = $builder
            ->orderBy('tanggal_transaksi', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->paginate(20, 'transaksi');

        return $this->renderView('keuangan/riwayat_transaksi', [
            'title' => 'Riwayat Transaksi',
            'transactions' => $transactions,
            'pager' => $this->keuanganModel->pager,
            'filters' => [
                'from' => $from,
                'to' => $to,
                'jenis' => $jenis,
                'status' => $status,
                'q' => $q,
            ],
        ]);
    }

    public function detailTransaksi($id)
    {
        $id = (int) $id;
        
        $trx = $this->keuanganModel
            ->select('transaksi_keuangan.*, anggota.nama_lengkap as anggota_nama, anggota.kode_anggota as anggota_kode, anggota.jabatan as anggota_jabatan, anggota.nomor_telepon as anggota_telepon, anggota.surel as anggota_email')
            ->join('anggota', 'anggota.id = transaksi_keuangan.anggota_id', 'left')
            ->where('transaksi_keuangan.id', $id)
            ->first();

        if (!$trx) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // IDOR FIX: Verifikasi kepemilikan atau role
        $currentUserId = $this->getCurrentUserId();
        $dibuatOleh = (int) ($trx['dibuat_oleh'] ?? 0);
        $userRole = session()->get('role') ?? '';
        
        if ($userRole !== 'superadmin' && $dibuatOleh !== $currentUserId) {
            return redirect()->to('admin/finance')->with('error', 'Anda tidak memiliki akses ke transaksi ini');
        }

        $nota = null;
        if (!empty($trx['nota_id'])) {
            $nota = $this->notaModel->find((int) $trx['nota_id']);
        }

        return $this->renderView('keuangan/detail_transaksi', [
            'title' => 'Detail Transaksi',
            'trx' => $trx,
            'nota' => $nota,
        ]);
    }

    public function formUbahTransaksi($id)
    {
        $id = (int) $id;
        
        $transaction = $this->keuanganModel->find($id);
        if (!$transaction) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // IDOR FIX: Verifikasi kepemilikan atau role
        $currentUserId = $this->getCurrentUserId();
        $dibuatOleh = (int) ($transaction['dibuat_oleh'] ?? 0);
        $userRole = session()->get('role') ?? '';
        
        if ($userRole !== 'superadmin' && $dibuatOleh !== $currentUserId) {
            return redirect()->to('admin/finance')->with('error', 'Anda tidak memiliki akses untuk mengubah transaksi ini');
        }
        
        // Get categories
        $db = \Config\Database::connect();
        $categories = [];
        if ($db->tableExists('kategori_pengeluaran')) {
            $categories = $db->table('kategori_pengeluaran')->where('status', 'aktif')->get()->getResultArray();
        }
        
        // Get Kelian
        $daftarKelian = $this->anggotaModel->getKelian();

        return $this->renderView('keuangan/ubah_transaksi', [
            'title' => 'Edit Transaksi',
            'transaction' => $transaction,
            'categories' => $categories,
            'daftarKelian' => $daftarKelian
        ]);
    }

    public function perbaruiTransaksi($id)
    {
        $id = (int) $id;
        
        // Verifikasi transaksi ada
        $transaction = $this->keuanganModel->find($id);
        if (!$transaction) {
            return redirect()->to('admin/finance')->with('error', 'Transaksi tidak ditemukan');
        }
        
        // Verifikasi kepemilikan: hanya admin/superadmin yang bisa update
        // Superadmin bisa update semua transaksi
        // Admin hanya bisa update transaksi miliknya sendiri
        $currentUserId = $this->getCurrentUserId();
        $dibuatOleh = (int) ($transaction['dibuat_oleh'] ?? 0);
        $userRole = session()->get('role') ?? '';
        
        if ($userRole !== 'superadmin' && $dibuatOleh !== $currentUserId) {
            return redirect()->to('admin/finance')->with('error', 'Anda tidak memiliki权限 untuk mengubah transaksi ini');
        }

        $rules = [
            'date' => 'required|valid_date',
            'amount' => 'required|numeric',
            'description' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'tanggal_transaksi' => $this->request->getPost('date'),
            'deskripsi' => $this->request->getPost('description'),
            'pemberi_id' => $this->request->getPost('pemberi_id') ?: null,
            'penerima_id' => $this->request->getPost('penerima_id') ?: null,
            'kategori_id' => $this->request->getPost('category_id') ?: null
        ];

        // Determine type to update correct column
        if ($transaction['jenis_transaksi'] == 'pemasukan') {
            $updateData['jumlah_pemasukan'] = $this->request->getPost('amount');
        } else {
            $updateData['jumlah_pengeluaran'] = $this->request->getPost('amount');
        }

        $this->keuanganModel->update($id, $updateData);

        return redirect()->to('admin/finance')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function hapusTransaksi($id)
    {
        $id = (int) $id;
        
        // Verifikasi transaksi ada
        $transaction = $this->keuanganModel->find($id);
        if (!$transaction) {
            return redirect()->to('admin/finance')->with('error', 'Transaksi tidak ditemukan');
        }
        
        // Verifikasi kepemilikan: hanya bisa hapus transaksi yang dibuat oleh user ini
        // atau oleh superadmin
        $currentUserId = $this->getCurrentUserId();
        $dibuatOleh = (int) ($transaction['dibuat_oleh'] ?? 0);
        $userRole = session()->get('role') ?? '';
        
        // Superadmin bisa hapus semua transaksi
        // Admin hanya bisa hapus transaksi miliknya sendiri
        if ($userRole !== 'superadmin' && $dibuatOleh !== $currentUserId) {
            return redirect()->to('admin/finance')->with('error', 'Anda tidak memiliki权限 untuk menghapus transaksi ini');
        }
        
        // Audit logging sebelum hapus
        $this->logDelete(AuditLogModel::ENTITY_TRANSAKSI, $id, $transaction);
        
        // Soft delete - gunakan soft deletes jika model dikonfigurasi
        $this->keuanganModel->delete($id);
        
        return redirect()->to('admin/finance')->with('success', 'Transaksi berhasil dihapus');
    }

    public function daftarNota()
    {
        $receipts = $this->notaModel->orderBy('created_at', 'DESC')->findAll();
        return $this->renderView('keuangan/daftar_nota', ['title' => 'Riwayat Nota', 'receipts' => $receipts]);
    }

    public function detailNota($id)
    {
        $id = (int) $id;
        
        $nota = $this->notaModel->find($id);
        if (!$nota) {
            return redirect()->to('admin/finance/receipts')->with('error', 'Nota tidak ditemukan');
        }

        // IDOR FIX: Verifikasi akses nota
        $userRole = session()->get('role') ?? '';
        if ($userRole !== 'superadmin' && $userRole !== 'admin') {
            // Cek apakah nota terkait dengan transaksi user ini
            $trxId = (int) ($nota['transaksi_keuangan_id'] ?? 0);
            if ($trxId > 0) {
                $trx = $this->keuanganModel->find($trxId);
                if ($trx && (int) ($trx['dibuat_oleh'] ?? 0) !== $this->getCurrentUserId()) {
                    return redirect()->to('admin/finance/receipts')->with('error', 'Anda tidak memiliki akses ke nota ini');
                }
            }
        }

        $trx = null;
        if (!empty($nota['transaksi_keuangan_id'])) {
            $trx = $this->keuanganModel
                ->select('transaksi_keuangan.*, anggota.kode_anggota as anggota_kode, anggota.nama_lengkap as anggota_nama, anggota.jabatan as anggota_jabatan')
                ->join('anggota', 'anggota.id = transaksi_keuangan.anggota_id', 'left')
                ->where('transaksi_keuangan.id', (int) $nota['transaksi_keuangan_id'])
                ->first();
        }
        if (!$trx) {
            $trx = $this->keuanganModel
                ->select('transaksi_keuangan.*, anggota.kode_anggota as anggota_kode, anggota.nama_lengkap as anggota_nama, anggota.jabatan as anggota_jabatan')
                ->join('anggota', 'anggota.id = transaksi_keuangan.anggota_id', 'left')
                ->where('transaksi_keuangan.nota_id', (int) $id)
                ->first();
        }

        return $this->renderView('keuangan/detail_nota', [
            'title' => 'Detail Nota',
            'nota' => $nota,
            'trx' => $trx
        ]);
    }

    public function laporan()
    {
        // Monthly report logic
        $month = $this->request->getGet('month') ?: date('m');
        $year = $this->request->getGet('year') ?: date('Y');
        
        $start = "$year-$month-01";
        $end = date('Y-m-t', strtotime($start));
        
        $transactions = $this->keuanganModel
            ->where('tanggal_transaksi >=', $start)
            ->where('tanggal_transaksi <=', $end)
            ->orderBy('tanggal_transaksi', 'ASC')
            ->findAll();
            
        return $this->renderView('keuangan/laporan', [
            'title' => 'Laporan Bulanan', 
            'transactions' => $transactions,
            'month' => $month,
            'year' => $year
        ]);
    }
}
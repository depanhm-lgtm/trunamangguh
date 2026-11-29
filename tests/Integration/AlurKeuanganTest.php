<?php

namespace Tests\Integration;

use App\Services\Finance\KeuanganService;
use App\Services\Finance\KeuanganAnggotaService;
use App\Models\Finance\TransaksiKeuanganModel;
use App\Models\Finance\RiwayatTransaksiAnggotaModel;
use App\Models\Master\AnggotaModel;
use App\Models\Finance\KeuanganAnggotaModel;

/**
 * Integration Test: Alur Keuangan End-to-End
 */
class AlurKeuanganTest extends BaseIntegrationTest
{
    private KeuanganService $keuanganService;
    private KeuanganAnggotaService $anggotaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->keuanganService = new KeuanganService();
        $this->anggotaService = new KeuanganAnggotaService();
    }

    public function testCatatPemasukanCreatesTransaction()
    {
        $result = $this->keuanganService->catatPemasukan([
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'anggota_id' => 1,
            'jumlah' => 50000,
            'keterangan' => 'Test pemasukan',
            'tanggal_transaksi' => date('Y-m-d'),
            'metode_pembayaran' => 'tunai',
            'dibuat_oleh' => 1,
        ]);

        $this->assertTrue($result['success'] ?? false, 'Pemasukan gagal: ' . ($result['message'] ?? ''));
        $this->assertNotEmpty($result['trx_id'] ?? 0);

        $transaksi = (new TransaksiKeuanganModel())->find($result['trx_id']);
        $this->assertNotEmpty($transaksi);
        $this->assertEquals('pemasukan', $transaksi['jenis_transaksi']);
        $this->assertEquals(50000, (int) $transaksi['jumlah_pemasukan']);
    }

    public function testCatatPengeluaranCreatesTransaction()
    {
        // Berikan saldo awal kas terlebih dahulu agar pengeluaran berhasil
        $this->keuanganService->catatPemasukan([
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'jumlah' => 100000,
            'keterangan' => 'Saldo awal untuk pengeluaran',
            'tanggal_transaksi' => date('Y-m-d'),
            'dibuat_oleh' => 1,
        ]);

        $result = $this->keuanganService->catatPengeluaran([
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'anggota_id' => 1,
            'jumlah' => 25000,
            'keterangan' => 'Test pengeluaran',
            'tanggal_transaksi' => date('Y-m-d'),
            'metode_pembayaran' => 'tunai',
            'dibuat_oleh' => 1,
        ]);

        $this->assertTrue($result['success'] ?? false);
        $this->assertNotEmpty($result['trx_id'] ?? 0);

        $transaksi = (new TransaksiKeuanganModel())->find($result['trx_id']);
        $this->assertEquals('pengeluaran', $transaksi['jenis_transaksi']);
    }

    public function testKadekSetiMelakukanPinjaman100k()
    {
        // Berikan saldo awal agar pinjaman bisa dilakukan
        $this->keuanganService->catatPemasukan([
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'jumlah' => 200000,
            'netto' => 200000,
            'keterangan' => 'Saldo awal untuk pinjaman',
            'tanggal_transaksi' => date('Y-m-d'),
            'dibuat_oleh' => 1,
        ]);

        $result = $this->keuanganService->catatPinjaman([
            'anggota_id' => 1, // Anggap Kadek Seti adalah anggota ID 1
            'jumlah_pinjaman' => 100000,
            'keterangan' => 'Pinjaman Kadek Seti 100k',
            'tanggal_transaksi' => date('Y-m-d'),
            'dibuat_oleh' => 1,
        ]);

        $this->assertTrue($result['success'] ?? false);
        $this->assertNotEmpty($result['trx_id'] ?? 0);
    }

    public function testBayarDendaUpdatesMemberBalance()
    {
        // Catat denda di keuangan_anggota via catatTransaksi
        (new KeuanganAnggotaModel())->catatTransaksi([
            'id' => 1,
            'anggota_id' => 1,
            'jenis_transaksi' => 'denda_kehadiran',
            'nominal' => 10000,
            'status_pembayaran' => 'belum_bayar',
            'jumlah_dibayar' => 0,
            'sisa' => 10000,
            'keterangan' => 'Denda Hadir',
            'tanggal_transaksi' => date('Y-m-d'),
        ]);

        // Catat pemasukan untuk kas (Tabungan Anggota)
        $this->keuanganService->catatPemasukan([
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'anggota_id' => 1,
            'jumlah' => 50000,
            'keterangan' => 'Saldo awal',
            'tanggal_transaksi' => date('Y-m-d'),
            'metode_pembayaran' => 'tunai',
            'dibuat_oleh' => 1,
        ]);

        // Simulasikan juga entry pemasukan 50000 di keuangan_anggota ledger
        (new KeuanganAnggotaModel())->catatTransaksi([
            'anggota_id' => 1,
            'jenis_transaksi' => 'pemasukan',
            'nominal' => 50000,
            'status_pembayaran' => 'lunas',
            'jumlah_dibayar' => 50000,
            'sisa' => 0,
            'keterangan' => 'Tabungan masuk',
            'tanggal_transaksi' => date('Y-m-d'),
        ]);

        $result = $this->anggotaService->bayarDenda(1, 1, 10000, 'kembalian', 0, 1);

        $this->assertTrue($result['success'] ?? false, 'Bayar denda gagal: ' . ($result['message'] ?? ''));

        $this->anggotaService->syncSaldoAnggota(1);
        $anggota = (new AnggotaModel())->find(1);
        $this->assertEquals(40000, (int) $anggota['saldo_total']);
    }

    public function testGetSaldoKasTerakhir()
    {
        $this->keuanganService->catatPemasukan([
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'jumlah' => 100000,
            'keterangan' => 'Saldo kas',
            'tanggal_transaksi' => date('Y-m-d'),
            'metode_pembayaran' => 'tunai',
            'dibuat_oleh' => 1,
        ]);

        $saldo = $this->keuanganService->getSaldoKasTerakhir();
        $this->assertEquals(100000, (int) $saldo);
    }

    public function testTransaksiUpdateDanDelete()
    {
        $result = $this->keuanganService->catatPemasukan([
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'jumlah' => 50000,
            'keterangan' => 'Awal',
            'tanggal_transaksi' => date('Y-m-d'),
            'metode_pembayaran' => 'tunai',
            'dibuat_oleh' => 1,
        ]);
        $transaksiId = $result['trx_id'];

        $model = new TransaksiKeuanganModel();
        $model->update($transaksiId, ['deskripsi' => 'Updated']);

        $updated = $model->find($transaksiId);
        $this->assertEquals('Updated', $updated['deskripsi']);

        $model->delete($transaksiId);
        $this->assertNull($model->find($transaksiId));
    }
}

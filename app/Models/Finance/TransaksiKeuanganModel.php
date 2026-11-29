<?php namespace App\Models\Finance;

use CodeIgniter\Model;

class TransaksiKeuanganModel extends Model
{
    protected $table = 'transaksi_keuangan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    
    protected $allowedFields = [
        'kode_transaksi', 'kode_struk', 'tanggal_transaksi', 
        'deskripsi', 'kegiatan_id', 'kehadiran_rotasi_id', 
        'kehadiran_kegiatan_id', 'jumlah_pemasukan', 
        'jumlah_pengeluaran', 'jenis_transaksi', 
        'dana_kas',
        'status_bayar',
        'anggota_id', 'nota_id',
        'total_bruto', 'pajak_persen', 'pajak_nominal', 'potongan_admin', 'potongan_lain', 'total_netto',
        'kategori_id', 'rekening_id', 'lampiran',
        'pemberi_id', 'penerima_id',
        'saldo_sebelum', 'sisa_saldo', 'dibuat_oleh'
    ];
    
    // Field yang hanya boleh di-set oleh system/service (DILINDUNGI dari mass assignment)
    // saldo_sebelum, sisa_saldo - dihitung secara otomatis
    // dibuat_oleh - di-set oleh system dari session
    
    /**
     * Set saldo sebelum dan sisa saldo - hanya untuk internal use
     */
    public function setSaldoOtomatis(int $id, float $saldoSebelum, float $sisaSaldo): bool
    {
        return $this->update($id, [
            'saldo_sebelum' => $saldoSebelum,
            'sisa_saldo' => $sisaSaldo
        ]);
    }
    
    /**
     * Set created_by - untuk internal use
     */
    public function setDibuatOleh(int $id, int $userId): bool
    {
        return $this->update($id, ['dibuat_oleh' => $userId]);
    }
}

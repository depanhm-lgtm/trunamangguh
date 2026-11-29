<?php namespace App\Models\Master;

use CodeIgniter\Model;
use App\Services\Core\PembuatKode;

class AnggotaModel extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $useSoftDeletes = true;
    protected $dateFormat = 'datetime';

    // Field yang bisa di-set melalui form/input user (non-sensitive)
    protected $allowedFields = [
        'kode_anggota', 'nomor_absen', 'pin_unik',
        'nama_lengkap', 'nomor_telepon', 'surel',
        'jabatan', 'status_aktif', 'status_pending',
        'tanggal_gabung', 'tanggal_nonaktif', 'alasan_nonaktif',
        'total_ketidakhadiran', 'total_denda',
        'total_hadir',
        'total_denda_belum_bayar', 'total_denda_sudah_bayar',
        'last_transaction_date', 'saldo_kredit', 'balance_credit',
        'saldo_total', 'sisa_pinjaman'
    ];

    // Field finansial yang hanya boleh di-update oleh system/service
    // DIHAPUS dari allowedFields untuk mencegah mass assignment attack
    // Gunakan method khusus untuk update field finansial

    protected $beforeInsert = ['generateCodes'];

    protected function generateCodes(array $data)
    {
        if (!isset($data['data']['kode_anggota'])) {
            $data['data']['kode_anggota'] = PembuatKode::generate('TM', 'anggota', 'kode_anggota');
        }
        if (!isset($data['data']['pin_unik'])) {
            $data['data']['pin_unik'] = substr(str_shuffle("0123456789"), 0, 6);
        }
        if (!isset($data['data']['nomor_absen'])) {
            $data['data']['nomor_absen'] = $this->generateNomorAbsen();
        }
        return $data;
    }

    /**
     * Update saldo kredit - hanya melalui service
     * @deprecated Gunakan SaldoService::applyDelta() sebagai gantinya
     */
    public function updateSaldoKredit(int $anggotaId, float $amount): bool
    {
        return $this->update($anggotaId, [
            'saldo_kredit' => $amount
        ]);
    }

    /**
     * Update sisa pinjaman - hanya melalui service
     * @deprecated Gunakan SaldoService::applyDelta() sebagai gantinya
     */
    public function updateSisaPinjaman(int $anggotaId, float $amount): bool
    {
        return $this->update($anggotaId, [
            'sisa_pinjaman' => $amount
        ]);
    }

    /**
     * Update saldo total - hanya melalui service
     * @deprecated Gunakan SaldoService::applyDelta() sebagai gantinya
     */
    public function updateSaldoTotal(int $anggotaId, float $amount): bool
    {
        return $this->update($anggotaId, [
            'saldo_total' => $amount
        ]);
    }

    /**
     * Update balance credit - hanya melalui service
     * @deprecated Gunakan SaldoService::applyDelta() sebagai gantinya
     */
    public function updateBalanceCredit(int $anggotaId, float $amount): bool
    {
        return $this->update($anggotaId, [
            'balance_credit' => $amount
        ]);
    }

    /**
     * Get all active members ordered by nomor_absen (numeric)
     */
    public function getAktif($excludeJabatan = null)
    {
        $builder = $this->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC');

        if ($excludeJabatan !== null) {
            if (is_array($excludeJabatan)) {
                $builder->whereNotIn('jabatan', $excludeJabatan);
            } else {
                $builder->where('jabatan !=', $excludeJabatan);
            }
        }

        return $builder->findAll();
    }

    /**
     * Get all inactive/archived members ordered by nomor_absen
     */
    public function getNonAktif()
    {
        return $this->where('status_aktif', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
    }

    public function generateNomorAbsen()
    {
        $allAbsen = $this->withDeleted()
            ->where('nomor_absen IS NOT NULL')
            ->where('nomor_absen !=', '')
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findColumn('nomor_absen') ?? [];

        $numbers = array_map('intval', $allAbsen);
        sort($numbers);

        $next = 1;
        foreach ($numbers as $num) {
            if ($num > $next) {
                break;
            }
            $next = $num + 1;
        }

        return $next;
    }

    /**
     * Get anggota untuk rotasi (exclude Kelian, Pending, Non-Active, Archived)
     */
    public function getAnggotaUntukRotasi()
    {
        return $this->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->whereNotIn('jabatan', ['Kelian'])
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
    }

    /**
     * Get Kelian untuk dropdown transaksi
     */
    public function getKelian()
    {
        return $this->where('jabatan', 'Kelian')
            ->where('status_aktif', 1)
            ->findAll();
    }
}

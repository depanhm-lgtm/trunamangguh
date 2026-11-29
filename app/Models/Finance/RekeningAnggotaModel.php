<?php

namespace App\Models\Finance;

use CodeIgniter\Model;

/**
 * Model Rekening Anggota
 * 
 * Setiap anggota memiliki rekening untuk pencatatan keuangan.
 * Saldo dihitung dari mutasi (tidak disimpan sebagai denormalisasi).
 */
class RekeningAnggotaModel extends Model
{
    protected $table            = 'rekening_anggota';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    
    protected $allowedFields = [
        'anggota_id',
        'nomor_rekening',
        'saldo',
        'jenis_rekening',
        'status',
        'tanggal_buka',
        'keterangan',
    ];

    protected $validationRules = [
        'anggota_id'     => 'required|integer',
        'nomor_rekening' => 'required|max_length[50]|is_unique[rekening_anggota.nomor_rekening]',
        'jenis_rekening' => 'required|in_list[tabungan,pinjaman,denda]',
        'status'         => 'required|in_list[aktif,nonaktif,ditutup]',
    ];

    /**
     * Generate nomor rekening baru
     */
    public function generateNomorRekening(int $anggotaId): string
    {
        $prefix = 'REK' . date('Ym');
        $last = $this->like('nomor_rekening', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();
        
        $seq = $last ? ((int) substr($last['nomor_rekening'], -4)) + 1 : 1;
        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Ambil rekening aktif per anggota
     */
    public function getRekeningAktif(int $anggotaId): ?array
    {
        return $this->where('anggota_id', $anggotaId)
            ->where('status', 'aktif')
            ->first();
    }

    /**
     * Ambil semua rekening per anggota
     */
    public function getRekeningAnggota(int $anggotaId): array
    {
        return $this->where('anggota_id', $anggotaId)
            ->orderBy('jenis_rekening', 'ASC')
            ->findAll();
    }

    /**
     * Ambil semua rekening dengan JOIN ke anggota (optimized untuk N+1 fix)
     * Mengembalikan array keyed oleh anggota_id
     */
    public function getAllRekeningWithAnggota(): array
    {
        $results = $this->select('rekening_anggota.*, anggota.nama_lengkap, anggota.nomor_absen, anggota.jabatan')
            ->join('anggota', 'anggota.id = rekening_anggota.anggota_id', 'left')
            ->orderBy('anggota.nomor_absen', 'ASC')
            ->orderBy('rekening_anggota.jenis_rekening', 'ASC')
            ->findAll();
        
        // Group by anggota_id
        $grouped = [];
        foreach ($results as $row) {
            $anggotaId = (int) $row['anggota_id'];
            if (!isset($grouped[$anggotaId])) {
                $grouped[$anggotaId] = [];
            }
            $grouped[$anggotaId][] = $row;
        }
        
        return $grouped;
    }

    /**
     * Update saldo rekening
     */
    public function updateSaldo(int $rekeningId, float $saldoBaru): bool
    {
        return $this->update($rekeningId, ['saldo' => $saldoBaru]);
    }

    /**
     * Cek apakah anggota sudah punya rekening
     */
    public function punyaRekening(int $anggotaId): bool
    {
        return $this->where('anggota_id', $anggotaId)->countAllResults() > 0;
    }
}

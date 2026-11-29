<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">Formulir Pemasukan Dana</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/finance/save-income') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Transaksi</label>
                        <input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select class="form-select" name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Dana Punia">Dana Punia</option>
                            <option value="Iuran Wajib">Iuran Wajib</option>
                            <option value="Sumbangan Sukarela">Sumbangan Sukarela</option>
                            <option value="Bantuan Pemerintah">Bantuan Pemerintah</option>
                            <option value="Hasil Usaha">Hasil Usaha</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>



                <div class="mb-3">
                    <label class="form-label fw-bold">Diterima Dari (Sumber Dana)</label>
                    <input type="text" class="form-control" name="from_who" placeholder="Contoh: Bpk. Wayan, Kas Desa, dll" required>
                    <div class="form-text">Sebutkan nama penyumbang atau sumber dana secara jelas.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Anggota Terkait (Opsional)</label>
                    <select class="form-select" name="member_id">
                        <option value="">-- Tidak terkait anggota --</option>
                        <?php if(isset($members) && !empty($members)): ?>
                            <?php foreach($members as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= esc($m['kode_anggota'] ?? '') ?> - <?= esc($m['nama_lengkap']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-text">Jika pemasukan ini atas nama anggota, pilih anggota untuk update saldo kredit.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Diterima Oleh (Kelian/Petugas)</label>
                    <select class="form-select" name="kelian_id">
                        <option value="">-- Pilih Penerima (Opsional) --</option>
                        <?php if(isset($daftarKelian) && !empty($daftarKelian)): ?>
                            <?php foreach($daftarKelian as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= esc($k['nama_lengkap']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-text">Pilih Kelian yang menerima uang (jika ada).</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control form-control-lg fw-bold text-success" name="amount" min="0" required placeholder="0">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Pajak (%)</label>
                        <input type="number" class="form-control" name="pajak_persen" min="0" max="100" step="0.01" placeholder="0">
                        <div class="form-text">Opsional (mis: 11).</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Potongan Admin (Rp)</label>
                        <input type="number" class="form-control" name="potongan_admin" min="0" step="1" placeholder="0">
                        <div class="form-text">Opsional (biaya admin).</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Potongan Lain (Rp)</label>
                        <input type="number" class="form-control" name="potongan_lain" min="0" step="1" placeholder="0">
                        <div class="form-text">Opsional (potongan lainnya).</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Keterangan / Uraian</label>
                    <textarea class="form-control" name="description" rows="3" required placeholder="Jelaskan detail pemasukan ini..."></textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success px-4"><i class="bi bi-save me-1"></i> Simpan Pemasukan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

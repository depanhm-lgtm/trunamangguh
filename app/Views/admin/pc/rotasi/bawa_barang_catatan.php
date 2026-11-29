<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Catatan Membawa Barang</h1>
            <div class="text-muted" style="font-size: 0.85rem;">Jika tidak membawa barang, multiplier otomatis menjadi 2.</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/rotasi/bawa-barang') ?>">Kembali</a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="catDate" value="<?= esc($date) ?>">
                </div>
                <div class="col-md-8 d-flex gap-2">
                    <a class="btn btn-primary" id="btnLoad" href="<?= site_url('admin/rotasi/bawa-barang-catatan') . '?date=' . esc($date) ?>">Tampilkan</a>
                    <a class="btn btn-outline-primary" id="btnBukaJadwal" href="<?= site_url('admin/rotasi/bawa-barang') . '?date=' . esc($date) ?>">Buka Jadwal</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;" class="text-center">No</th>
                            <th>Nama</th>
                            <th style="width: 320px;">Barang</th>
                            <th style="width: 140px;" class="text-center">Membawa</th>
                            <th style="width: 120px;" class="text-center">Multiplier</th>
                            <th style="width: 130px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($items)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($items as $idx => $it): ?>
                                <tr data-rotation-id="<?= (int) $it['rotation_id'] ?>">
                                    <td class="text-center"><?= $idx + 1 ?></td>
                                    <td class="fw-medium"><?= esc($it['full_name']) ?></td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm item-note" value="<?= esc((string) $it['item_note']) ?>" placeholder="Contoh: Beras 5kg">
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input brought-switch" type="checkbox" role="switch" <?= $it['brought'] ? 'checked' : '' ?>>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?= (int) $it['multiplier'] === 2 ? 'bg-danger' : 'bg-secondary' ?> multiplier-badge">
                                            x<?= (int) $it['multiplier'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-primary btn-save" type="button">Simpan</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
const ROTASI_SAVE_BAWA = "<?= site_url('admin/rotasi/save-bawa-barang') ?>";

async function jsonOrThrow(r) {
  const ct = r.headers.get('content-type') || '';
  if (!ct.includes('application/json')) {
    const txt = await r.text();
    throw new Error('Response bukan JSON: ' + txt.slice(0, 120));
  }
  return r.json();
}

document.getElementById('catDate')?.addEventListener('change', () => {
  const d = document.getElementById('catDate').value;
  document.getElementById('btnLoad').href = "<?= site_url('admin/rotasi/bawa-barang-catatan') ?>?date=" + encodeURIComponent(d);
  document.getElementById('btnBukaJadwal').href = "<?= site_url('admin/rotasi/bawa-barang') ?>?date=" + encodeURIComponent(d);
});

document.querySelectorAll('tr[data-rotation-id]').forEach(tr => {
  const switchEl = tr.querySelector('.brought-switch');
  const badge = tr.querySelector('.multiplier-badge');
  function syncBadge() {
    const mult = switchEl.checked ? 1 : 2;
    badge.textContent = 'x' + mult;
    badge.className = 'badge multiplier-badge ' + (mult === 2 ? 'bg-danger' : 'bg-secondary');
  }
  switchEl?.addEventListener('change', syncBadge);
  syncBadge();

  tr.querySelector('.btn-save')?.addEventListener('click', () => {
    const rotationId = tr.getAttribute('data-rotation-id');
    const itemNote = tr.querySelector('.item-note')?.value || '';
    const brought = switchEl.checked ? '1' : '0';

    const formData = new FormData();
    formData.append('rotation_id', rotationId);
    formData.append('item_note', itemNote);
    formData.append('brought', brought);
    const csrf = getCSRF();
    formData.append(csrf.name, csrf.hash);

    fetch(ROTASI_SAVE_BAWA, {
      method: 'POST',
      headers: {'X-Requested-With': 'XMLHttpRequest'},
      body: formData
    })
    .then(jsonOrThrow)
    .then(data => {
      if (!data.success) {
        alert('Gagal: ' + (data.message || 'Tidak diketahui'));
        return;
      }
      syncBadge();
    })
    .catch(e => alert('Error: ' + e.message));
  });
});
</script>
<?= $this->endSection() ?>

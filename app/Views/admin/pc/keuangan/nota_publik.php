<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota <?= esc($nota['kode_nota'] ?? '') ?></title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#f6f7fb;margin:0;padding:24px;color:#111}
        .wrap{max-width:720px;margin:0 auto}
        .card{background:#fff;border:1px solid #e7e9ef;border-radius:14px;box-shadow:0 8px 24px rgba(17,24,39,.06);overflow:hidden}
        .head{padding:18px 20px;border-bottom:1px solid #eef0f6;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
        .title{font-weight:800}
        .meta{font-size:12px;color:#555;line-height:1.5}
        .body{padding:18px 20px}
        .row{display:flex;justify-content:space-between;gap:12px;margin:8px 0}
        .k{color:#666;font-size:13px}
        .v{font-weight:600;text-align:right}
        .amount{margin-top:14px;padding:14px 16px;background:#0b5ed7;color:#fff;border-radius:12px;display:flex;justify-content:space-between;align-items:center;gap:12px}
        .amount .k{color:#dbe7ff}
        .amount .v{font-size:20px}
        .notes{margin-top:14px;padding:14px 16px;background:#f7f8fc;border-radius:12px}
        .notes .k{margin-bottom:6px}
        .foot{padding:14px 20px;border-top:1px solid #eef0f6;font-size:12px;color:#666;text-align:center}
        .btns{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
        .btn{display:inline-block;padding:10px 12px;border-radius:10px;text-decoration:none;border:1px solid #d8dbe6;color:#111;background:#fff}
        .btn-primary{background:#0b5ed7;border-color:#0b5ed7;color:#fff}
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <div class="head">
            <div>
                <div class="title">Nota Transaksi</div>
                <div class="meta">
                    Kode: <?= esc($nota['kode_nota'] ?? '-') ?><br>
                    Tanggal: <?= esc(date('d/m/Y H:i', strtotime($nota['tanggal_nota'] ?? $nota['created_at'] ?? 'now'))) ?><br>
                    Jenis: <?= esc(strtoupper((string)($nota['jenis_nota'] ?? 'UMUM'))) ?>
                </div>
            </div>
            <div class="btns">
                <a class="btn" href="javascript:window.print()">Cetak</a>
            </div>
        </div>
        <div class="body">
            <div class="row"><div class="k">Nama Anggota</div><div class="v"><?= esc($trx['anggota_nama'] ?? '-') ?></div></div>
            <div class="row"><div class="k">Kode Anggota</div><div class="v"><?= esc($trx['anggota_kode'] ?? '-') ?></div></div>
            <div class="row"><div class="k">No. HP</div><div class="v"><?= esc($trx['anggota_hp'] ?? '-') ?></div></div>
            <div class="row"><div class="k">Kode Transaksi</div><div class="v"><?= esc($trx['kode_transaksi'] ?? '-') ?></div></div>
            <div class="row"><div class="k">Dana</div><div class="v"><?= esc($trx['dana_kas'] ?? '-') ?></div></div>
            <div class="amount">
                <div class="k">Total</div>
                <div class="v">Rp <?= number_format((float)($nota['total_netto'] ?? $nota['total_nominal'] ?? 0), 0, ',', '.') ?></div>
            </div>
            <div class="notes">
                <div class="k">Keterangan</div>
                <div><?= nl2br(esc($nota['keterangan'] ?? '-')) ?></div>
            </div>
        </div>
        <div class="foot">Dokumen ini sah dan dicetak secara komputerisasi.</div>
    </div>
</div>
</body>
</html>


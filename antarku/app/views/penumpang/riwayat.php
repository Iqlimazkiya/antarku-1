<div class="stat-dark"><small>PERJALANAN BULAN INI</small><strong><?= (int)$bulanIni ?> perjalanan</strong></div>
<div class="tabs">
    <?php foreach (['semua' => 'Semua', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v): ?>
        <a class="<?= $filter === $k ? 'on' : '' ?>" href="<?= url('penumpang/riwayat') ?>?filter=<?= $k ?>"><?= $v ?></a>
    <?php endforeach ?>
</div>
<?php if (!$daftar): ?><p class="muted center">Belum ada perjalanan.</p><?php endif ?>
<?php foreach ($daftar as $r): $batal = $r['status'] === 'dibatalkan'; ?>
    <a class="card trip" href="<?= url('penumpang/pesanan/' . $r['id_pesanan']) ?>">
        <div class="trip-head"><span class="chip <?= $batal ? 'chip-bad' : '' ?>"><?= $batal ? 'Dibatalkan' : 'Selesai' ?></span><small><?= e(tanggal($r['dibuat_pada'])) ?></small></div>
        <strong><?= e($r['jemput_nama']) ?> → <?= e($r['tujuan_nama']) ?></strong>
        <div class="trip-foot"><small><?= e($r['nama_layanan']) ?> · <?= $batal ? 'Tidak dikenakan biaya' : ($r['metode_pembayaran'] === 'tunai' ? 'Tunai' : 'Non-tunai') ?></small>
            <strong><?= $batal ? 'Rp0' : rupiah($r['harga_disepakati']) ?></strong>
        </div>
    </a>
<?php endforeach ?>
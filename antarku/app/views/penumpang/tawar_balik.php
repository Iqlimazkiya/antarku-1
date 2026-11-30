<h2 class="h2">Ajukan harga baru</h2>
<p class="muted">Penawaran <?= e(nama_depan($drvT['nama'])) ?>: <?= rupiah($t['nominal']) ?></p>
<?php partial('rute', ['jemput' => $p['jemput_nama'], 'tujuan' => $p['tujuan_nama'], 'infoT' => angka($p['jarak_km']) . ' km']) ?>
<form method="post" action="<?= url('penumpang/penawaran/' . $t['id_penawaran'] . '/baru') ?>" class="stack">
    <?= csrf_field() ?>
    <label for="nominal">Penawaran barumu</label>
    <div class="money"><span>Rp</span><input id="nominal" name="nominal" inputmode="numeric" value="<?= (int)$p['tawaran_awal'] ?>" autocomplete="off" required data-label-target="#kirimBtn"></div>
    <p class="muted small">Lebih dekat dengan harga yang kamu inginkan.</p>
    <button class="btn btn-primary btn-block" id="kirimBtn" data-label="Kirim penawaran">Kirim penawaran</button>
    <a class="btn btn-outline btn-block" href="<?= url('penumpang/pesanan/' . $p['id_pesanan']) ?>">Kembali</a>
</form>
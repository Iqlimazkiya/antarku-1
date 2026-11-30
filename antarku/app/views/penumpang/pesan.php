<h2 class="h2">Atur perjalananmu</h2>
<form method="post" action="<?= url('penumpang/pesan') ?>" id="formPesan" class="stack"
    data-min-tawaran="<?= (int)cfg('app.tawaran_min', 5000) ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="jemput_nama">Lokasi jemput</label>
        <div class="ac">
            <input class="input" id="jemput_nama" name="jemput_nama" placeholder="Cari lokasi jemput" autocomplete="off" required>
            <ul class="ac-list" hidden></ul>
        </div>
        <button type="button" class="link left" id="btnLokasiku">Gunakan lokasi saya</button>
    </div>
    <div class="field">
        <label for="tujuan_nama">Tujuan</label>
        <div class="ac">
            <input class="input" id="tujuan_nama" name="tujuan_nama" placeholder="Cari tujuan atau ketuk peta" autocomplete="off" required>
            <ul class="ac-list" hidden></ul>
        </div>
    </div>
    <input type="hidden" name="jemput_lat" id="jemput_lat"><input type="hidden" name="jemput_lng" id="jemput_lng">
    <input type="hidden" name="tujuan_lat" id="tujuan_lat"><input type="hidden" name="tujuan_lng" id="tujuan_lng">
    <input type="hidden" name="jarak_km" id="jarak_km"><input type="hidden" name="estimasi_menit" id="estimasi_menit">

    <div class="service">
        <strong><?= e($l['nama']) ?></strong>
        <p class="muted small" id="ringkas"><?= (int)$l['kapasitas'] ?> penumpang · tentukan jemput dan tujuan untuk melihat jarak</p>
        <label for="tawaran">Tawarkan tarifmu</label>
        <div class="money"><span>Rp</span><input id="tawaran" name="tawaran" inputmode="numeric" placeholder="0" autocomplete="off" required></div>
        <p class="ok small" id="rekom">Rekomendasi tarif muncul setelah rute ditentukan.</p>
        <div class="field">
            <label for="metode">Pembayaran</label>
            <select class="input" id="metode" name="metode">
                <option value="tunai">Tunai</option>
                <option value="non_tunai">Non-tunai</option>
            </select>
        </div>
    </div>
    <button class="btn btn-primary btn-block" id="btnCari" disabled>Cari driver</button>
</form>
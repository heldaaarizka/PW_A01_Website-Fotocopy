<?php require __DIR__ . '/_guard.php'; ?>
<h1>Estimasi waktu cetak</h1>
<p class="lead">Masukkan jumlah halaman yang sedang antre, halaman pesanan baru, dan kecepatan mesin untuk mengetahui kapan pesanan selesai.</p>
<form id="form-estimasi" class="panel" novalidate>
  <div class="field">
    <label for="antrean">Halaman dalam antrean</label>
    <input type="number" id="antrean" name="antrean" min="0" step="1" inputmode="numeric" placeholder="mis. 120">
    <p class="hint"><button type="button" class="link" id="pakai-antrean">Isi otomatis dari pesanan yang sedang diproses</button></p>
    <p class="err"></p>
  </div>
  <div class="field">
    <label for="hal-pesanan">Halaman pesanan</label>
    <input type="number" id="hal-pesanan" name="hal_pesanan" min="1" step="1" inputmode="numeric" placeholder="mis. 48">
    <p class="err"></p>
  </div>
  <div class="field">
    <label for="kecepatan">Kecepatan mesin (halaman per menit)</label>
    <input type="number" id="kecepatan" name="kecepatan" min="0.1" step="any" inputmode="decimal" placeholder="mis. 25">
    <p class="hint">Harus lebih dari 0.</p>
    <p class="err"></p>
  </div>
  <div class="actions">
    <button type="submit" class="btn">Hitung estimasi</button>
    <button type="button" class="btn alt" id="reset-estimasi">Kosongkan</button>
  </div>
</form>
<div class="hasil panel" id="hasil-estimasi" style="display:none">
  <div class="big">0 menit</div>
  <p id="hasil-detail"></p>
</div>

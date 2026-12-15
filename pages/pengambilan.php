<?php require __DIR__ . '/_guard.php'; ?>
<h1>Form pengambilan</h1>
<p class="lead">Catat siapa yang mengambil hasil cetak. Pesanan harus berstatus Selesai dan pembayarannya Lunas. Status diambil dari database, bukan dari isian.</p>
<form id="form-ambil" class="panel" novalidate>
  <div class="field">
    <label for="id-pesanan">ID pesanan</label>
    <input type="text" id="id-pesanan" name="id_pesanan" placeholder="CK-0001" autocomplete="off">
    <p class="hint" id="info-pesanan"></p>
    <p class="err"></p>
  </div>
  <div class="field">
    <label for="nama-ambil">Nama pengambil</label>
    <input type="text" id="nama-ambil" name="nama_pengambil" autocomplete="name">
    <p class="err"></p>
  </div>
  <div class="field">
    <label for="tgl-ambil">Tanggal ambil</label>
    <input type="date" id="tgl-ambil" name="tanggal_ambil">
    <p class="err"></p>
  </div>
  <div class="row">
    <div class="field">
      <label for="status">Status pesanan</label>
      <input type="text" id="status" readonly placeholder="otomatis">
    </div>
    <div class="field">
      <label for="bayar">Pembayaran</label>
      <input type="text" id="bayar" readonly placeholder="otomatis">
    </div>
  </div>
  <button type="submit" class="btn">Simpan pengambilan</button>
  <div id="hasil-ambil" aria-live="polite"></div>
</form>

<?php require __DIR__ . '/_guard.php'; ?>
<h1>Pesanan siap diambil</h1>
<p class="lead">Daftar hasil cetak yang sudah selesai. Pesanan hanya bisa diserahkan setelah pembayaran lunas.</p>
<div class="stats">
  <div class="stat"><b id="st-siap">0</b>Siap diambil</div>
  <div class="stat"><b id="st-lunas">0</b>Sudah lunas</div>
  <div class="stat"><b id="st-ambil">0</b>Sudah diambil</div>
</div>
<div class="table-wrap">
<table>
  <thead><tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Aksi</th></tr></thead>
  <tbody id="tabel-siap"></tbody>
</table>
</div>
<p class="actions" style="margin-top:1.5rem">
  <a href="#" class="btn alt" data-goto="estimasi">Hitung estimasi waktu</a>
  <a href="#" class="btn" data-goto="pengambilan">Catat pengambilan</a>
</p>

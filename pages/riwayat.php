<?php require __DIR__ . '/_guard.php'; ?>
<h1>Riwayat pengambilan</h1>
<p class="lead">Pesanan yang sudah diserahkan kepada pelanggan.</p>
<div class="field" style="max-width:340px">
  <label for="cari-riwayat">Cari (ID, pelanggan, pengambil)</label>
  <input type="search" id="cari-riwayat" autocomplete="off">
</div>
<div class="table-wrap">
<table>
  <thead><tr><th>ID</th><th>Pelanggan</th><th>Diambil oleh</th><th>Tanggal</th></tr></thead>
  <tbody id="tabel-riwayat"></tbody>
</table>
</div>

$(function () {
  var $konten = $('#konten');
  var CSRF = $('meta[name="csrf"]').attr('content');

  function rupiah(n) { return 'Rp' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
  function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
  function setErr($i, msg) {
    $i.toggleClass('invalid', !!msg).toggleClass('valid', !msg);
    $i.closest('.field').find('.err').text(msg || '');
  }
  function sesiHabis(xhr) { if (xhr.status === 401) location.href = 'login.php'; }

  // ---------- Navigasi Ajax ----------
  function muat(page) {
    var $link = $('#nav a[data-page="' + page + '"]');
    if (!$link.length) { page = 'dashboard'; $link = $('#nav a[data-page="dashboard"]'); }
    $('#nav a').removeClass('active').removeAttr('aria-current');
    $link.addClass('active').attr('aria-current', 'page');
    $konten.html('<p class="loading">Memuat…</p>');
    $konten.load($link.attr('href'), function (res, status, xhr) {
      if (status === 'error') {
        if (xhr.status === 401) { location.href = 'login.php'; return; }
        $konten.html('<div class="alert err">Halaman gagal dimuat. Pastikan dijalankan lewat server PHP.</div>');
        return;
      }
      if (page === 'dashboard') renderDashboard();
      if (page === 'pengambilan') initPengambilan();
      if (page === 'riwayat') renderRiwayat('');
    });
    $('#nav').removeClass('open'); $('#burger').attr('aria-expanded', 'false');
  }
  $('#nav').on('click', 'a[data-page]', function (e) {
    e.preventDefault();
    var p = $(this).data('page');
    history.pushState(null, '', '#' + p);
    muat(p);
  });
  $(window).on('popstate', function () { muat(location.hash.slice(1) || 'dashboard'); });
  $('#burger').on('click', function () {
    var open = $('#nav').toggleClass('open').hasClass('open');
    $(this).attr('aria-expanded', open);
  });
  $(document).on('click', '[data-goto]', function (e) {
    e.preventDefault();
    history.pushState(null, '', '#' + $(this).data('goto'));
    window.PILIH_ID = $(this).data('id') || '';
    muat($(this).data('goto'));
  });
  muat(location.hash.slice(1) || 'dashboard');

  // ---------- Dashboard ----------
  function renderDashboard() {
    $.getJSON('api/dashboard.php').done(function (r) {
      $('#st-siap').text(r.statistik.siap); $('#st-lunas').text(r.statistik.lunas); $('#st-ambil').text(r.statistik.diambil);
      var $tb = $('#tabel-siap').empty();
      if (!r.pesanan.length) { $tb.append('<tr><td colspan="5">Belum ada pesanan yang siap diambil.</td></tr>'); return; }
      r.pesanan.forEach(function (p) {
        var lunas = p.pembayaran === 'lunas';
        var bayar = lunas ? '<span class="badge ok">Lunas</span>' : '<span class="badge warn">Belum lunas</span>';
        var aksi = lunas ? '<a href="#" class="btn sm" data-goto="pengambilan" data-id="' + esc(p.id_pesanan) + '">Ambil</a>' : '<span class="hint">Lunasi dulu</span>';
        $tb.append('<tr><td><b>' + esc(p.id_pesanan) + '</b></td><td>' + esc(p.pelanggan) + '<br><span class="hint">' + esc(p.nama_file) + '</span></td><td>' + rupiah(p.total) + '</td><td>' + bayar + '</td><td>' + aksi + '</td></tr>');
      });
    }).fail(function (x) { sesiHabis(x); $('#tabel-siap').html('<tr><td colspan="5">Gagal memuat data.</td></tr>'); });
  }

  // ---------- Riwayat ----------
  var timerCari;
  function renderRiwayat(q) {
    $.getJSON('api/riwayat.php', {q: q}).done(function (r) {
      var $tb = $('#tabel-riwayat').empty();
      if (!r.riwayat.length) { $tb.append('<tr><td colspan="4">Belum ada data.</td></tr>'); return; }
      r.riwayat.forEach(function (p) {
        $tb.append('<tr><td><b>' + esc(p.id_pesanan) + '</b></td><td>' + esc(p.pelanggan) + '</td><td>' + esc(p.nama_pengambil) + '</td><td>' + esc(p.tanggal_ambil) + '</td></tr>');
      });
    }).fail(sesiHabis);
  }
  $(document).on('input', '#cari-riwayat', function () {
    var q = $.trim($(this).val());
    clearTimeout(timerCari); timerCari = setTimeout(function () { renderRiwayat(q); }, 250);
  });

  // ---------- Estimasi waktu ----------
  function angka(v) { return v === '' ? NaN : Number(v); }
  $(document).on('click', '#pakai-antrean', function () {
    $.getJSON('api/estimasi.php', {aksi: 'antrean'}).done(function (r) { $('#antrean').val(r.antrean).trigger('input'); }).fail(sesiHabis);
  });
  $(document).on('submit', '#form-estimasi', function (e) {
    e.preventDefault();
    var $a = $('#antrean'), $p = $('#hal-pesanan'), $k = $('#kecepatan'), ok = true;
    var a = angka($a.val()), p = angka($p.val()), k = angka($k.val());
    if (isNaN(a) || a < 0 || !Number.isInteger(a)) { setErr($a, 'Isi dengan bilangan bulat 0 atau lebih.'); ok = false; } else setErr($a);
    if (isNaN(p) || p <= 0 || !Number.isInteger(p)) { setErr($p, 'Jumlah halaman harus bilangan bulat lebih dari 0.'); ok = false; } else setErr($p);
    if (isNaN(k) || k <= 0) { setErr($k, 'Kecepatan harus lebih dari 0.'); ok = false; } else setErr($k);
    if (!ok) { $('#hasil-estimasi').hide(); return; }
    // perhitungan dilakukan server (class Estimator) agar konsisten
    $.getJSON('api/estimasi.php', {antrean: a, hal_pesanan: p, kecepatan: k}).done(function (r) {
      var m = r.menit, teks = m >= 60 ? Math.floor(m / 60) + ' jam ' + (m % 60) + ' menit' : m + ' menit';
      $('#hasil-estimasi').show().find('.big').text(m + ' menit');
      $('#hasil-detail').text('Total ' + r.total + ' halaman (' + a + ' antrean + ' + p + ' pesanan) ÷ ' + k + ' halaman/menit = ' + teks + ', dibulatkan ke atas. Perkiraan selesai pukul ' + r.selesai_pukul + '.');
    }).fail(function (x) {
      sesiHabis(x);
      var er = (x.responseJSON && x.responseJSON.errors) || {};
      if (er.antrean) setErr($a, er.antrean); if (er.hal_pesanan) setErr($p, er.hal_pesanan); if (er.kecepatan) setErr($k, er.kecepatan);
    });
  });
  $(document).on('click', '#reset-estimasi', function () {
    $('#form-estimasi')[0].reset();
    $('#form-estimasi input').removeClass('valid invalid'); $('#form-estimasi .err').text('');
    $('#hasil-estimasi').hide();
  });

  // ---------- Form pengambilan ----------
  function initPengambilan() {
    var today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    $('#tgl-ambil').val(today).attr('max', today);
    if (window.PILIH_ID) { $('#id-pesanan').val(window.PILIH_ID).trigger('input'); window.PILIH_ID = ''; }
  }
  var timerId;
  $(document).on('input', '#id-pesanan', function () {
    var id = $.trim($(this).val()).toUpperCase();
    clearTimeout(timerId);
    $('#status, #bayar').val(''); $('#info-pesanan').text('');
    if (!/^CK-\d{4}$/.test(id)) return;
    timerId = setTimeout(function () {
      $.getJSON('api/pesanan.php', {id: id}).done(function (r) {
        var p = r.pesanan;
        $('#status').val(p.status_label); $('#bayar').val(p.pembayaran === 'lunas' ? 'Lunas' : 'Belum lunas');
        $('#info-pesanan').text(p.pelanggan + ' · ' + p.nama_file + ' · ' + rupiah(p.total) + (p.diambil ? ' · SUDAH DIAMBIL' : ''));
      }).fail(function (x) { sesiHabis(x); $('#info-pesanan').text(x.responseJSON ? x.responseJSON.pesan : ''); });
    }, 250);
  });
  $(document).on('submit', '#form-ambil', function (e) {
    e.preventDefault();
    var $id = $('#id-pesanan'), $nm = $('#nama-ambil'), $tg = $('#tgl-ambil'), ok = true;
    var id = $.trim($id.val()).toUpperCase(), nama = $.trim($nm.val());
    $('#hasil-ambil').empty();

    if (!id) { setErr($id, 'ID pesanan wajib diisi.'); ok = false; }
    else if (!/^CK-\d{4}$/.test(id)) { setErr($id, 'Format ID pesanan: CK-0001.'); ok = false; }
    else setErr($id);
    if (!nama) { setErr($nm, 'Nama pengambil wajib diisi.'); ok = false; }
    else if (nama.length < 3) { setErr($nm, 'Nama minimal 3 karakter.'); ok = false; }
    else setErr($nm);
    if (!$tg.val()) { setErr($tg, 'Tanggal ambil wajib diisi.'); ok = false; } else setErr($tg);
    if (!ok) { $('#hasil-ambil').html('<div class="alert err">Periksa kembali isian yang ditandai merah.</div>'); return; }

    $.ajax({
      url: 'api/pengambilan.php', method: 'POST', dataType: 'json',
      headers: {'X-CSRF-Token': CSRF},
      data: {id_pesanan: id, nama_pengambil: nama, tanggal_ambil: $tg.val()}
    }).done(function (r) {
      $('#hasil-ambil').html($('<div class="alert ok"></div>').text(r.pesan));
      var tgl = $tg.val();
      $('#form-ambil')[0].reset(); $('#form-ambil .valid').removeClass('valid'); $('#info-pesanan').text('');
      $('#tgl-ambil').val(tgl);
    }).fail(function (x) {
      sesiHabis(x);
      var r = x.responseJSON || {pesan: 'Gagal menghubungi server.'}, er = r.errors || {};
      if (er.id_pesanan) setErr($id, er.id_pesanan);
      if (er.nama_pengambil) setErr($nm, er.nama_pengambil);
      if (er.tanggal_ambil) setErr($tg, er.tanggal_ambil);
      $('#hasil-ambil').html($('<div class="alert err"></div>').text(r.pesan));
    });
  });
});

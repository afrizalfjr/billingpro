<?= $this->extend('layouts/auth') ?>

<?= $this->section('columnClass') ?>col-12<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
  $loginLogo = setting('App.loginLogo');
  $logoSrc   = $loginLogo ? base_url('uploads/' . $loginLogo) : base_url('assets/img/stisla-fill.svg');
  $steps     = [
      ['Pilih paket', 'Masuk atau daftar akun, lalu buat order paket yang sesuai.'],
      ['Bayar', 'Lakukan pembayaran, lalu unggah bukti transfer di halaman order.'],
      ['Terima license key', 'Setelah pembayaran disetujui admin, license key muncul di menu Lisensi Saya.'],
      ['Aktivasi di ApotekPOS', 'Buka menu Lisensi di aplikasi ApotekPOS dan masukkan license key tersebut.'],
  ];
?>
<div class="text-center mb-5">
  <img src="<?= $logoSrc ?>" alt="Logo" width="80" class="shadow-light rounded-circle mb-4">
  <h1 class="h2 text-dark">Billing ApotekPOS</h1>
  <p class="lead">Halaman resmi untuk membeli, memperpanjang, dan mengelola lisensi aplikasi kasir apotek ApotekPOS.</p>
  <a href="<?= url_to('login') ?>" class="btn btn-primary btn-lg m-1">Masuk</a>
  <?php if (setting('Auth.allowRegistration')): ?>
  <a href="<?= url_to('register') ?>" class="btn btn-outline-primary btn-lg m-1">Daftar Akun</a>
  <?php endif; ?>
</div>

<h2 class="section-title">Cara berlangganan</h2>
<div class="row">
  <?php foreach ($steps as $i => [$judul, $isi]): ?>
  <div class="col-12 col-md-6 col-lg-3">
    <div class="card">
      <div class="card-body">
        <h3 class="h6 text-primary"><?= $i + 1 ?>. <?= $judul ?></h3>
        <p class="mb-0"><?= $isi ?></p>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<h2 class="section-title">Paket lisensi</h2>
<?= view('user_billing/plans', ['plans' => $plans]) ?>
<?= $this->endSection() ?>

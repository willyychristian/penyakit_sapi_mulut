<?php
$pageTitle = 'Portal Utama';
include 'includes/header.php';
?>
<div class="container py-5 mt-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-success">Sistem Pakar PMK</h1>
        <p class="lead text-muted">Selamat datang di sistem diagnosa Penyakit Mulut dan Kuku pada Hewan Ternak.</p>
    </div>

    <div class="row justify-content-center g-4">
        <div class="col-md-5">
            <div class="card h-100 border-0 shadow-sm p-4 text-center">
                <i class="bi bi-clipboard2-pulse text-success mb-3" style="font-size: 4rem;"></i>
                <h3>Mode User</h3>
                <p class="text-muted small">Lakukan konsultasi dan diagnosa gejala penyakit pada hewan ternak Anda secara mandiri.</p>
                <a href="consultation.php" class="btn btn-success btn-lg w-100 mt-auto">Mulai Konsultasi</a>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card h-100 border-0 shadow-sm p-4 text-center">
                <i class="bi bi-person-badge text-dark mb-3" style="font-size: 4rem;"></i>
                <h3>Mode Admin</h3>
                <p class="text-muted small">Kelola data gejala, basis pengetahuan, dan lihat riwayat seluruh konsultasi user.</p>
                <a href="login.php" class="btn btn-dark btn-lg w-100 mt-auto">Login Dashboard</a>
            </div>
        </div>
    </div>
</div>
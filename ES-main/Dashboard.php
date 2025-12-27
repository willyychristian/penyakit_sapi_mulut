<?php
$pageTitle = 'Admin Dashboard';
include 'includes/header.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Statistik
$symptomCount = $conn->query("SELECT COUNT(*) as count FROM symptoms")->fetch_assoc()['count'];
$consultationCount = $conn->query("SELECT COUNT(*) as count FROM consultations")->fetch_assoc()['count'];
?>
<div class="container mt-4">
    <h2 class="mb-4">Dashboard Admin</h2>
    <div class="row g-4 text-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 bg-primary text-white">
                <h3><?= $symptomCount ?></h3>
                <p class="mb-0">Total Gejala</p>
                <a href="symptoms.php" class="btn btn-light btn-sm mt-3">Kelola Data</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 bg-success text-white">
                <h3><?= $consultationCount ?></h3>
                <p class="mb-0">Total Konsultasi</p>
            </div>
        </div>
    </div>
</div>
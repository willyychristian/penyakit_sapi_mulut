<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'Connection.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle; ?> - Sistem Pakar PMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .hero-section { background: linear-gradient(135deg, #198754 0%, #146c43 100%); color: white; padding: 60px 0; }
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-shield-virus me-2"></i>PMK UMBY</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Portal</a></li>
                <li class="nav-item"><a class="nav-link" href="consultation.php">Konsultasi</a></li>
                
                <?php if ($userRole === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold text-warning" href="symptoms.php">Kelola Gejala</a></li>
                <?php endif; ?>

                <?php if ($isLoggedIn): ?>
                    <li class="nav-item"><a class="nav-link btn btn-danger btn-sm text-white ms-2" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login Admin</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
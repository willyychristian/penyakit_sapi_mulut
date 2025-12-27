<?php
$pageTitle = 'Kelola Data Gejala';
include 'includes/header.php';

// PROTEKSI: Hanya Admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak! Hanya Admin yang boleh masuk.'); window.location='index.php';</script>";
    exit;
}

// LOGIKA 1: TAMBAH GEJALA BARU (Input dari Admin)
if (isset($_POST['add_symptom'])) {
    $code = $_POST['code'];
    $name = $_POST['name'];
    $cf   = $_POST['cf_expert'];

    // Menyiapkan query untuk memasukkan data ke database
    $stmt = $conn->prepare("INSERT INTO symptoms (code, name, cf_expert) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $code, $name, $cf);
    
    if ($stmt->execute()) {
        echo "<script>alert('Gejala baru berhasil ditambahkan!'); window.location='symptoms.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menambah data: " . $conn->error . "</div>";
    }
}

// LOGIKA 2: HAPUS GEJALA
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM symptoms WHERE id = $id");
    echo "<script>alert('Gejala berhasil dihapus!'); window.location='symptoms.php';</script>";
}
?>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Gejala Baru</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Gejala</label>
                            <input type="text" name="code" class="form-control" placeholder="Contoh: G001" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Gejala</label>
                            <textarea name="name" class="form-control" rows="3" placeholder="Contoh: Demam tinggi pada sapi" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nilai CF Pakar (0.1 - 1.0)</label>
                            <input type="number" step="0.1" max="1" min="0" name="cf_expert" class="form-control" placeholder="Contoh: 0.8" required>
                            <small class="text-muted">Gunakan titik (.) untuk desimal.</small>
                        </div>
                        <button type="submit" name="add_symptom" class="btn btn-primary w-100">
                            <i class="bi bi-save me-2"></i>Simpan Ke Database
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Daftar Gejala Saat Ini</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Gejala</th>
                                    <th>CF Pakar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = $conn->query("SELECT * FROM symptoms ORDER BY code ASC");
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?= $row['code'] ?></span></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><strong><?= $row['cf_expert'] ?></strong></td>
                                    <td>
                                        <a href="symptoms.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus gejala ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Database kosong. Silakan tambah gejala di samping.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
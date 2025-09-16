<?php
session_start();
include "../koneksi.php";

// Cek login admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php?error=invalid_id");
    exit();
}

// Ambil detail pesan
$query = $koneksi->prepare("SELECT * FROM pesan WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php?error=message_not_found");
    exit();
}

$message = $result->fetch_assoc();

// $koneksi->query("UPDATE pesan SET dibaca = 1 WHERE id = $id");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pesan - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    body {
        background-color: #f5f7fb;
    }

    .message-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .message-header {
        border-bottom: 1px solid #eee;
    }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="message-container p-4 mb-4">
                    <!-- Tombol Kembali -->
                    <a href="index.php" class="btn btn-outline-secondary mb-4">
                        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                    </a>

                    <!-- Header Pesan -->
                    <div class="message-header pb-3 mb-3">
                        <h2 class="h4">Detail Pesan</h2>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="h5"><?= htmlspecialchars($message['nama']) ?></h3>
                            <small class="text-muted">
                                <i class="bi bi-clock"></i>
                                <?= date('d M Y H:i', strtotime($message['tanggal'])) ?>
                            </small>
                        </div>
                        <a href="mailto:<?= htmlspecialchars($message['email']) ?>" class="text-primary">
                            <?= htmlspecialchars($message['email']) ?>
                        </a>
                    </div>

                    <!-- Isi Pesan -->
                    <div class="message-content py-3">
                        <?= nl2br(htmlspecialchars($message['pesan'])) ?>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="message-actions pt-3 border-top">
                        <a href="hapus-pesan.php?id=<?= $message['id'] ?>" class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                            <i class="bi bi-trash"></i> Hapus Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
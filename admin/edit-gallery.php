<?php
include "../koneksi.php";

// Ambil data yang akan diedit
$id = $_GET['id'] ?? 0;
$data = [];
$kategoriList = [];

if ($id > 0) {
    // Ambil data dari database
    $query = $koneksi->prepare("SELECT * FROM gallery WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    $data = $result->fetch_assoc();
    
    // Ambil daftar kategori
    $kategoriQuery = $koneksi->query("SELECT DISTINCT kategori FROM gallery");
    while ($row = $kategoriQuery->fetch_assoc()) {
        $kategoriList[] = $row['kategori'];
    }
}

// Proses update data
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_galeri'])) {
    $id = $_POST['id'];
    $judul = $koneksi->real_escape_string($_POST['judul']);
    $kategori = $koneksi->real_escape_string($_POST['kategori']);
    
    // Handle file upload jika ada
    $gambar = $data['gambar'] ?? '';
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        // Validasi file
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $detected_type = mime_content_type($_FILES['gambar']['tmp_name']);
        $max_size = 10 * 1024 * 1024; // 10MB
        
        if (!in_array($detected_type, $allowed_types)) {
            $error = "Hanya file JPG, PNG, atau WEBP yang diperbolehkan";
        } elseif ($_FILES['gambar']['size'] > $max_size) {
            $error = "Ukuran file melebihi 10MB";
        } else {
            // Hapus file lama jika ada
            if (!empty($data['gambar'])) {
                $old_file = "../img/" . $data['gambar'];
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            
            // Upload file baru
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $gambar = uniqid('img_', true) . '.' . $ext;
            $target_path = "../img/" . $gambar;
            
            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
                $error = "Gagal mengupload gambar";
            }
        }
    }
    
    if (!$error) {
        // Update database
        $query = $koneksi->prepare("UPDATE gallery SET judul = ?, kategori = ?, gambar = ? WHERE id = ?");
        $query->bind_param("sssi", $judul, $kategori, $gambar, $id);
        
        if ($query->execute()) {
            header("Location: index.php#gallery-tab?status=sukses");
            exit;
        } else {
            $error = "Gagal update data: " . $koneksi->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    :root {
        --primary: #4361ee;
        --secondary: #3f37c9;
        --light: #f8f9fa;
        --dark: #212529;
        --danger: #dc3545;
    }

    body {
        background-color: #f5f7fb;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    .edit-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .form-title {
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .current-image {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 10px;
        margin-bottom: 1rem;
    }

    .file-upload {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #f8f9fa;
        margin-bottom: 1rem;
    }

    .file-upload:hover {
        border-color: var(--primary);
        background: #f0f4ff;
    }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        padding: 8px 20px;
        font-weight: 500;
    }

    .btn-primary:hover {
        background-color: var(--secondary);
        border-color: var(--secondary);
    }

    .action-buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 2rem;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="edit-container">
            <h1 class="form-title">
                <i class="bi bi-pencil-square"></i>
                Edit Galeri
            </h1>

            <?php if (empty($data)): ?>
            <div class="alert alert-warning">
                Data tidak ditemukan
            </div>
            <a href="index.php#gallery-tab" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke daftar
            </a>
            <?php else: ?>
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <div class="mb-4">
                    <label class="form-label fw-bold">Judul Gambar</label>
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Kategori</label>
                    <input type="text" name="kategori" class="form-control"
                        value="<?= htmlspecialchars($data['kategori']) ?>" list="kategoriList" required>
                    <datalist id="kategoriList">
                        <?php foreach ($kategoriList as $kategori): ?>
                        <option value="<?= htmlspecialchars($kategori) ?>">
                            <?php endforeach; ?>
                    </datalist>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Gambar Saat Ini</label>
                    <div class="current-image">
                        <?php if (!empty($data['gambar'])): ?>
                        <img src="../img/<?= $data['gambar'] ?>" class="img-fluid rounded" style="max-height:200px;">
                        <p class="mt-2 text-muted"><?= $data['gambar'] ?></p>
                        <?php else: ?>
                        <p class="text-muted">Tidak ada gambar</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Ganti Gambar (Opsional)</label>
                    <div class="file-upload">
                        <label for="newImageInput" class="d-block">
                            <i class="bi bi-cloud-arrow-up fs-3 text-primary"></i>
                            <p class="mb-1 mt-2">Klik untuk memilih gambar baru</p>
                            <small class="text-muted">Format: JPG, PNG, WEBP (Maks. 10MB)</small>
                        </label>
                        <input type="file" id="newImageInput" name="gambar" accept="image/*" class="d-none">
                    </div>
                    <div id="newFileName" class="small text-muted mt-2"></div>
                </div>

                <div class="action-buttons">
                    <a href="index.php#gallery-tab" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" name="update_galeri" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Tampilkan nama file saat dipilih
    document.getElementById('newImageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const fileNameDisplay = document.getElementById('newFileName');

        if (file) {
            fileNameDisplay.textContent =
                `File terpilih: ${file.name} (${(file.size/1024/1024).toFixed(2)} MB)`;
        } else {
            fileNameDisplay.textContent = '';
        }
    });
    </script>
</body>

</html>
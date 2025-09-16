<?php
include "../koneksi.php";

// Ambil data about
$result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'about'");
$data = $result->fetch_assoc();

// Jika form disubmit
if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    // Jika ganti gambar
    if ($_FILES['gambar']['name'] != '') {
        // Hapus gambar lama jika ada
        if (!empty($data['gambar']) && file_exists("../img/" . $data['gambar'])) {
            unlink("../img/" . $data['gambar']);
        }

        $gambar = basename($_FILES['gambar']['name']);
        $tmp = $_FILES['gambar']['tmp_name'];
        $target = "../img/" . $gambar;

        if (move_uploaded_file($tmp, $target)) {
            $query = "UPDATE halaman_static SET judul='$judul', isi='$isi', gambar='$gambar' WHERE halaman='about'";
        } else {
            echo "<script>
                const alert = document.createElement('div');
                alert.className = 'alert-notification alert alert-danger alert-dismissible fade show';
                alert.innerHTML = `
                    <div class='d-flex align-items-center'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>
                        <div>
                            <h6 class='mb-0'>Upload Gagal!</h6>
                            <small>Pastikan file gambar valid dan ukuran tidak terlalu besar</small>
                        </div>
                        <button type='button' class='btn-close ms-auto' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>
                `;
                document.body.appendChild(alert);
                setTimeout(() => alert.remove(), 5000);
            </script>";
        }
    } else {
        $query = "UPDATE halaman_static SET judul='$judul', isi='$isi' WHERE halaman='about'";
    }

    if (isset($query)) {
        $koneksi->query($query);
        header("Location: edit-about.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit About - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --light-bg: #f8f9fa;
        --dark-color: #2b2d42;
    }

    body {
        background-color: var(--light-bg);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .admin-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .admin-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .card-header {
        background-color: var(--primary-color);
        color: white;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
    }

    .card-body {
        padding: 2rem;
    }

    .preview-container {
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s;
        background-color: #f8f9fa;
        margin-bottom: 1.5rem;
    }

    .preview-container:hover {
        border-color: var(--primary-color);
        background-color: #f0f7ff;
    }

    .preview-image {
        max-width: 100%;
        max-height: 350px;
        border-radius: 8px;
        object-fit: contain;
        margin-bottom: 1rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
    }

    .preview-image:hover {
        transform: scale(1.02);
    }

    .no-image-placeholder {
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        border-radius: 8px;
        color: #6c757d;
    }

    .file-upload {
        position: relative;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .file-upload-input {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-upload-label {
        display: block;
        padding: 2rem;
        background-color: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .file-upload-label:hover {
        background-color: #e9ecef;
        border-color: var(--primary-color);
    }

    .btn-custom-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
        transition: all 0.3s;
    }

    .btn-custom-primary:hover {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
        transform: translateY(-2px);
    }

    .form-label {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }

    .alert-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        min-width: 350px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        border: none;
    }

    .back-btn {
        transition: all 0.3s;
    }

    .back-btn:hover {
        transform: translateX(-3px);
    }
    </style>
</head>

<body>
    <div class="admin-container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="bi bi-info-circle text-primary me-2"></i>
                Edit Halaman About
            </h1>
            <a href="dashboard.php" class="btn btn-outline-secondary back-btn">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>

        <!-- Form Card -->
        <div class="admin-card">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2"></i>
                Form Edit About
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <!-- Judul -->
                    <div class="mb-4">
                        <label class="form-label">Judul Halaman</label>
                        <input type="text" name="judul" class="form-control form-control-lg"
                            value="<?= htmlspecialchars($data['judul']); ?>" required>
                        <small class="text-muted">Judul yang akan ditampilkan di halaman about</small>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="form-label">Isi Konten</label>
                        <textarea name="isi" class="form-control summernote" rows="10"
                            required><?= htmlspecialchars($data['isi']); ?></textarea>
                        <small class="text-muted">Konten tentang kami yang akan ditampilkan</small>
                    </div>

                    <!-- Preview Gambar -->
                    <div class="mb-4">
                        <label class="form-label">Gambar Saat Ini</label>
                        <div class="preview-container">
                            <?php if(!empty($data['gambar']) && file_exists("../img/" . $data['gambar'])): ?>
                            <img src="../img/<?= $data['gambar'] ?>" class="preview-image">
                            <p class="text-muted mb-0"><?= $data['gambar'] ?></p>
                            <?php else: ?>
                            <div class="no-image-placeholder">
                                <div class="text-center">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    <p class="mt-2">Belum ada gambar about</p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Upload Gambar Baru -->
                    <div class="mb-4">
                        <label class="form-label">Ganti Gambar</label>
                        <div class="file-upload">
                            <label class="file-upload-label">
                                <i class="bi bi-cloud-arrow-up fs-4 text-primary me-2"></i>
                                <span class="d-block">Klik untuk memilih gambar baru</span>
                                <small class="text-muted d-block">Format: JPG, PNG (Maks. 5MB)</small>
                                <input type="file" name="gambar" class="file-upload-input" accept="image/*">
                            </label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3">
                        <button type="submit" name="submit" class="btn btn-custom-primary btn-lg">
                            <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                        </button>
                        <a href="edit-about.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
    $(document).ready(function() {
        // Inisialisasi Summernote
        $('.summernote').summernote({
            height: 300,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Preview nama file saat memilih gambar
        $('input[type="file"]').change(function(e) {
            const fileName = e.target.files[0]?.name || 'Belum ada file dipilih';
            const label = $(this).closest('.file-upload').find('.file-upload-label');
            label.html(`
                <i class="bi bi-check-circle-fill text-success me-2"></i>
                <span class="d-block">${fileName}</span>
                <small class="text-muted d-block">Klik untuk mengganti file</small>
            `);
        });
    });
    </script>
</body>

</html>
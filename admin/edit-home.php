<?php
include "../koneksi.php";

// Ambil data home
$result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'home'");
$data = $result->fetch_assoc();

// Jika form disubmit
if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    // Jika ganti gambar
    if ($_FILES['gambar']['name'] != '') {
        if (!empty($data['gambar']) && file_exists("../img/" . $data['gambar'])) {
            unlink("../img/" . $data['gambar']);
        }

        $gambar = basename($_FILES['gambar']['name']);
        $tmp = $_FILES['gambar']['tmp_name'];
        $target = "../img/" . $gambar;

        if (move_uploaded_file($tmp, $target)) {
            // Upload berhasil, simpan nama file ke DB
            $query = "UPDATE halaman_static SET judul='$judul', isi='$isi', gambar='$gambar' WHERE halaman='home'";
            $koneksi->query($query);
            header("Location: edit-home.php");
            exit;
        } else {
            // Upload gagal, jangan update gambar
            echo "<script>alert('Upload gambar gagal! Pastikan folder img bisa ditulis.');</script>";
        }
    } else {
        // Tidak ganti gambar, hanya update teks
        $query = "UPDATE halaman_static SET judul='$judul', isi='$isi' WHERE halaman='home'";
        $koneksi->query($query);
        header("Location: edit-home.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Halaman Home - Admin Panel</title>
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
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }

    .admin-header {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
    }

    .card-preview {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .card-preview:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .form-container {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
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

    .file-upload {
        position: relative;
        overflow: hidden;
        display: inline-block;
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
        padding: 0.5rem 1rem;
        background-color: #f8f9fa;
        border: 1px dashed #dee2e6;
        border-radius: 5px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .file-upload-label:hover {
        background-color: #e9ecef;
        border-color: var(--primary-color);
    }

    .preview-image {
        max-height: 350px;
        object-fit: cover;
        border-radius: 8px;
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
    </style>
</head>

<body>
    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">
                        <i class="bi bi-house-door-fill me-2 text-primary"></i>
                        Edit Halaman Home
                    </h2>
                    <p class="text-muted mb-0">Kelola konten utama halaman depan website</p>
                </div>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Preview Section -->
            <div class="col-lg-5 mb-4">
                <div class="card-preview p-3 h-100">
                    <h5 class="mb-3">
                        <i class="bi bi-image me-2 text-primary"></i>
                        Preview Gambar Hero
                    </h5>
                    <?php if (!empty($data['gambar']) && file_exists("../img/" . $data['gambar'])): ?>
                    <?php $gambarPath = "../img/" . $data['gambar']; ?>
                    <img src="<?= $gambarPath ?>" class="img-fluid preview-image w-100 mb-3">
                    <div class="text-center">
                        <small class="text-muted"><?= $data['gambar'] ?></small>
                    </div>
                    <?php else: ?>
                    <div class="no-image-placeholder">
                        <div class="text-center">
                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            <p class="mt-2">Belum ada gambar hero</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Form Section -->
            <div class="col-lg-7">
                <div class="form-container">
                    <form method="post" enctype="multipart/form-data">
                        <!-- Judul -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Judul Utama</label>
                            <input type="text" name="judul" class="form-control form-control-lg"
                                value="<?= htmlspecialchars($data['judul']); ?>" required>
                            <small class="text-muted">Judul yang akan ditampilkan di hero section</small>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="isi" class="form-control summernote" rows="8"
                                required><?= htmlspecialchars($data['isi']); ?></textarea>
                            <small class="text-muted">Konten deskripsi utama halaman</small>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Ganti Gambar Hero</label>
                            <div class="file-upload">
                                <label class="file-upload-label">
                                    <i class="bi bi-cloud-arrow-up me-2"></i>
                                    Pilih Gambar Baru
                                    <input type="file" name="gambar" class="file-upload-input" accept="image/*">
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2">Format: JPG, PNG (Max 2MB)</small>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" name="submit" class="btn btn-custom-primary btn-lg">
                                <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                            </button>
                            <a href="edit-home.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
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
            height: 200,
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
            var fileName = e.target.files[0].name;
            $(this).siblings('.file-upload-label').html(
                '<i class="bi bi-check-circle-fill text-success me-2"></i>' + fileName
            );
        });
    });
    </script>
</body>

</html>
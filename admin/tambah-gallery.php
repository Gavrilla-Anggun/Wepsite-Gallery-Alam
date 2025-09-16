<?php
include "../koneksi.php";

// Set batas upload menjadi 10MB
ini_set('upload_max_filesize', '10M');
ini_set('post_max_size', '12M');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ambil kategori dari database
$kategoriList = $koneksi->query("SELECT DISTINCT kategori FROM gallery");

// Proses form upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_galeri'])) {
    $judul = $koneksi->real_escape_string($_POST['judul']);
    $kategori = $koneksi->real_escape_string($_POST['kategori']);
    $tanggal = date('Y-m-d');
    $max_file_size = 10 * 1024 * 1024; // 10MB dalam bytes

    // Validasi file
    if (!isset($_FILES['gambar'])) {
        $error = "Form tidak mengandung file upload";
    } elseif ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        switch ($_FILES['gambar']['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $error = "Ukuran file terlalu besar (Maksimal 10MB)";
                break;
            case UPLOAD_ERR_NO_FILE:
                $error = "Silakan pilih gambar";
                break;
            default:
                $error = "Terjadi kesalahan saat mengunggah file (Error code: ".$_FILES['gambar']['error'].")";
        }
    } else {
        // Validasi ukuran file
        if ($_FILES['gambar']['size'] > $max_file_size) {
            $error = "Ukuran file melebihi batas 10MB";
        } else {
            // Validasi tipe file
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
            $detected_type = mime_content_type($_FILES['gambar']['tmp_name']);
            
            if (!in_array($detected_type, $allowed_types)) {
                $error = "Hanya file JPG, PNG, atau WEBP yang diperbolehkan";
            } else {
                // Siapkan folder tujuan
                $target_dir = "../img/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }

                // Generate nama file unik
                $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                $new_filename = uniqid('img_', true) . '.' . $ext;
                $target_path = $target_dir . $new_filename;

                // Pindahkan file
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
                    // Simpan ke database
                    $stmt = $koneksi->prepare("INSERT INTO gallery (judul, kategori, gambar, tgl_up) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $judul, $kategori, $new_filename, $tanggal);
                    
                    if ($stmt->execute()) {
                        header("Location: index.php?status=sukses");
                        exit;
                    } else {
                        unlink($target_path);
                        $error = "Gagal menyimpan ke database: " . $stmt->error;
                    }
                } else {
                    $error = "Gagal menyimpan file. Cek permission folder 'img'";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Galeri</title>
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

    .upload-container {
        max-width: 700px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .file-upload {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #f8f9fa;
        margin-bottom: 1rem;
        position: relative;
    }

    .file-upload:hover {
        border-color: var(--primary);
        background: #f0f4ff;
    }

    .file-upload-label {
        cursor: pointer;
        display: block;
        padding: 2rem;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        text-align: center;
        transition: all 0.3s;
    }

    .file-upload-label:hover {
        border-color: #4361ee;
        background-color: #f8f9fa;
    }

    .file-size-info {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.5rem;
    }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        padding: 10px 24px;
        font-weight: 500;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="upload-container">
            <h1 class="text-center mb-4">
                <i class="bi bi-cloud-arrow-up-fill text-primary"></i><br>
                Tambah Galeri Baru
            </h1>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" id="uploadForm">
                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Gambar</label>
                    <input type="text" name="judul" class="form-control" required
                        placeholder="Masukkan judul untuk gambar ini">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Kategori</label>
                    <input list="kategoriList" name="kategori" class="form-control"
                        placeholder="Pilih atau ketik kategori baru" required>
                    <datalist id="kategoriList">
                        <?php while ($row = $kategoriList->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['kategori']) ?>">
                            <?php endwhile; ?>
                    </datalist>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Gambar</label>
                    <div class="file-upload">
                        <label for="fileInput" class="file-upload-label" id="uploadLabel">
                            <i class="bi bi-cloud-arrow-up fs-3 text-primary"></i>
                            <p class="mb-1 mt-2">Klik untuk memilih gambar</p>
                            <small class="text-muted">Maksimal 10MB (JPG/PNG/WEBP)</small>
                        </label>
                        <input type="file" id="fileInput" name="gambar" accept="image/*" class="d-none">
                        <div id="fileNameDisplay" class="mt-2 small text-muted"></div>
                        <div id="previewContainer" class="mt-2"></div>
                    </div>
                    <div id="previewContainer" class="mt-2"></div>
                </div>


                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="index.php#gallery" class="btn btn-outline-secondary me-md-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" name="tambah_galeri" class="btn btn-primary" id="submitBtn">
                        <i class="bi bi-save-fill me-1"></i> Simpan Gambar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Elemen DOM
    const fileInput = document.getElementById('fileInput');
    const uploadLabel = document.getElementById('uploadLabel');
    const fileNameDisplay = document.getElementById('fileNameDisplay');
    const previewContainer = document.getElementById('previewContainer');

    // Format ukuran file
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Handle file selection
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (file) {
            // Validasi ukuran file (10MB max)
            const maxSize = 10 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('Ukuran file melebihi 10MB');
                this.value = '';
                return;
            }

            // Update tampilan
            uploadLabel.innerHTML = `
            <i class="bi bi-check-circle-fill text-success fs-3"></i>
            <p class="mb-1 mt-2">${file.name}</p>
            <small class="text-muted">${formatFileSize(file.size)}</small>
        `;

            // Tampilkan nama file di box info
            fileNameDisplay.textContent = `File terpilih: ${file.name} (${formatFileSize(file.size)})`;

            // Tampilkan preview gambar
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.innerHTML = `
                <img src="${e.target.result}" class="img-thumbnail mt-2" style="max-height:200px;">
            `;
            };
            reader.readAsDataURL(file);
        }
    });

    // Drag and drop
    uploadLabel.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadLabel.classList.add('border-primary', 'bg-light');
    });

    uploadLabel.addEventListener('dragleave', () => {
        uploadLabel.classList.remove('border-primary', 'bg-light');
    });

    uploadLabel.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadLabel.classList.remove('border-primary', 'bg-light');

        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });
    </script>
</body>

</html>
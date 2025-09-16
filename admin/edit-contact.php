<?php
include "../koneksi.php";

// Ambil data contact
$result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'contact'");
$data = $result->fetch_assoc();

// Saat form disubmit
if (isset($_POST['submit'])) {
    // Ambil data dengan filter
    $judul     = htmlspecialchars(trim($_POST['judul']));
    $isi       = htmlspecialchars(trim($_POST['isi']));
    $email     = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $instagram = htmlspecialchars(trim($_POST['instagram']));
    $facebook  = htmlspecialchars(trim($_POST['facebook']));
    $x_twitter = htmlspecialchars(trim($_POST['X']));

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // Debug: Lihat data sebelum update
        error_log("Updating contact: Email=$email");
        
        // Update database dengan transaksi
        $koneksi->begin_transaction();
        try {
            $stmt = $koneksi->prepare("UPDATE halaman_static SET 
                judul = ?, 
                isi = ?, 
                email = ?,
                instagram = ?,
                facebook = ?,
                X = ? 
                WHERE halaman = 'contact'");
                
            $stmt->bind_param("ssssss", 
                $judul, 
                $isi, 
                $email,
                $instagram,
                $facebook,
                $x_twitter);
                
            if ($stmt->execute()) {
                $koneksi->commit();
                $success = "Perubahan berhasil disimpan!";
                // Refresh data
                $result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'contact'");
                $data = $result->fetch_assoc();
            } else {
                throw new Exception("Gagal execute: " . $stmt->error);
            }
        } catch (Exception $e) {
            $koneksi->rollback();
            $error = "Error: " . $e->getMessage();
            error_log($error);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Kontak - Admin Panel</title>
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

    .form-label {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }

    .social-input {
        position: relative;
    }

    .social-input .input-group-text {
        width: 40px;
        justify-content: center;
        background-color: #f8f9fa;
    }

    .social-input .form-control {
        padding-left: 50px;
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

    .back-btn {
        transition: all 0.3s;
    }

    .back-btn:hover {
        transform: translateX(-3px);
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
    </style>
</head>

<body>
    <div class="admin-container">
        <!-- Notification Alerts -->
        <?php if(isset($success)): ?>
        <div class="alert-notification alert alert-success alert-dismissible fade show">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>
                    <h6 class="mb-0">Sukses!</h6>
                    <small><?= $success ?></small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
        <div class="alert-notification alert alert-danger alert-dismissible fade show">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>
                    <h6 class="mb-0">Error!</h6>
                    <small><?= $error ?></small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        <?php endif; ?>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="bi bi-telephone text-primary me-2"></i>
                Edit Halaman Kontak
            </h1>
            <a href="dashboard.php" class="btn btn-outline-secondary back-btn">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <!-- Form Card -->
        <div class="admin-card">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2"></i>
                Form Edit Kontak
            </div>
            <div class="card-body">
                <form method="post">
                    <!-- Judul -->
                    <div class="mb-4">
                        <label class="form-label">Judul Halaman</label>
                        <input type="text" name="judul" class="form-control form-control-lg"
                            value="<?= htmlspecialchars($data['judul'] ?? '') ?>" required>
                        <small class="text-muted">Judul yang akan ditampilkan di halaman kontak</small>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="form-label">Isi Deskripsi</label>
                        <textarea name="isi" class="form-control summernote" rows="5"
                            required><?= htmlspecialchars($data['isi'] ?? '') ?></textarea>
                        <small class="text-muted">Konten deskripsi halaman kontak</small>
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <div class="social-input">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email" class="form-control"
                                    value="<?= htmlspecialchars($data['email'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Instagram -->
                    <div class="mb-4">
                        <label class="form-label">Instagram</label>
                        <div class="social-input">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-instagram"></i>
                                </span>
                                <input type="url" name="instagram" class="form-control"
                                    placeholder="https://instagram.com/username"
                                    value="<?= htmlspecialchars($data['instagram'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Facebook -->
                    <div class="mb-4">
                        <label class="form-label">Facebook</label>
                        <div class="social-input">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-facebook"></i>
                                </span>
                                <input type="url" name="facebook" class="form-control"
                                    placeholder="https://facebook.com/username"
                                    value="<?= htmlspecialchars($data['facebook'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Twitter -->
                    <div class="mb-4">
                        <label class="form-label">Twitter</label>
                        <div class="social-input">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-twitter-x"></i>
                                </span>
                                <input type="url" name="X" class="form-control" placeholder="https://x.com/username"
                                    value="<?= htmlspecialchars($data['X'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3">
                        <button type="submit" name="submit" class="btn btn-custom-primary btn-lg">
                            <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                        </button>
                        <a href="edit-contact.php" class="btn btn-outline-secondary">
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
            height: 200,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-notification');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
    </script>
</body>

</html>
<?php
session_start();
include "../koneksi.php";


// Cek login admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Ambil pesan toast dari session (jika ada)
$toast_message = $_SESSION['toast_message'] ?? null;
$toast_tab = $_SESSION['toast_tab'] ?? null; // Tab target (home, about, gallery, dll)

// Hapus pesan toast setelah diambil
unset($_SESSION['toast_message']);
unset($_SESSION['toast_tab']);

// Ambil data semua halaman
$pages = ['home', 'about', 'gallery', 'contact'];
$page_data = [];

foreach ($pages as $page) {
    $result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = '$page'");
    if ($result && $result->num_rows > 0) {
        $page_data[$page] = $result->fetch_assoc();
    } else {
        $page_data[$page] = [
            'judul' => ucfirst($page),
            'isi' => 'Isi konten untuk ' . $page
        ];
    }
}

// Proses update data untuk semua halaman
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $halaman = $_POST['halaman'];
    if (!in_array($halaman, ['home', 'about', 'gallery', 'contact'])) {
        die("Halaman tidak valid");
    }
    $judul = ($_POST['judul']);
    $isi = ($_POST['isi']);
    
    // Handle khusus untuk contact
    if ($halaman == 'contact') {
        $email = htmlspecialchars(trim($_POST['email']));
        $instagram = htmlspecialchars(trim($_POST['instagram']));
        $facebook = htmlspecialchars(trim($_POST['facebook']));
        $twitter = htmlspecialchars(trim($_POST['twitter']));
        
        $stmt = $koneksi->prepare("UPDATE halaman_static SET 
            judul = ?, 
            isi = ?, 
            email = ?,
            instagram = ?,
            facebook = ?,
            X = ? 
            WHERE halaman = 'contact'");
            
        $stmt->bind_param("ssssss", $judul, $isi, $email, $instagram, $facebook, $twitter);
        
        if ($stmt->execute()) {
            $_SESSION['toast_message'] = "Halaman $halaman berhasil diperbarui!";
            $_SESSION['toast_tab'] = $halaman;
            header("Location: index.php#$halaman-tab");
            exit();
        } else {
            $error = "Gagal menyimpan perubahan: " . $stmt->error;
        }
        $stmt->close();
    } 
    else {
        // Handle upload gambar hanya untuk home dan about
        $gambar = null;
        if (in_array($halaman, ['home', 'about']) && $_FILES['gambar']['name'] != '') {
            $gambar = basename($_FILES['gambar']['name']);
            $tmp = $_FILES['gambar']['tmp_name'];
            $target = "../img/" . $gambar;

            $maxFileSize = 10 * 1024 * 1024; // 10MB
            
            if ($_FILES['gambar']['size'] > $maxFileSize) {
                $error = "Ukuran gambar terlalu besar (maks 10MB)!";
                $gambar = null;
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($_FILES['gambar']['type'], $allowedTypes)) {
                $error = "Hanya file JPG/PNG/WEBP yang diizinkan!";
                $gambar = null;
            }

            if (!move_uploaded_file($tmp, $target)) {
                $error = "Upload gambar gagal!";
                $gambar = null;
            }
        }
        
        // Cek apakah data sudah ada
        $check = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = '$halaman'");
        
        if ($check->num_rows > 0) {
            // Update data yang sudah ada
            if ($gambar) {
                $stmt = $koneksi->prepare("UPDATE halaman_static SET judul = ?, isi = ?, gambar = ? WHERE halaman = ?");
                $stmt->bind_param("ssss", $judul, $isi, $gambar, $halaman);
            } else {
                $stmt = $koneksi->prepare("UPDATE halaman_static SET judul = ?, isi = ? WHERE halaman = ?");
                $stmt->bind_param("sss", $judul, $isi, $halaman);
            }
        } else {
            // Insert data baru
            $stmt = $koneksi->prepare("INSERT INTO halaman_static (halaman, judul, isi, gambar) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $halaman, $judul, $isi, $gambar);
        }
        
        if ($stmt->execute()) {
            $_SESSION['toast_message'] = "Halaman $halaman berhasil diperbarui!";
            $_SESSION['toast_tab'] = $halaman;
            header("Location: index.php#$halaman-tab");
            exit();
        } else {
            $error = "Gagal menyimpan perubahan: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Ambil data statistik
$jumlahGaleri = $koneksi->query("SELECT COUNT(*) AS total FROM gallery")->fetch_assoc()['total'];
$jumlahPesan = $koneksi->query("SELECT COUNT(*) AS total FROM pesan")->fetch_assoc()['total'];
$jumlahHalaman = $koneksi->query("SELECT COUNT(*) AS total FROM halaman_static")->fetch_assoc()['total'];
$pesanTerbaru = $koneksi->query("SELECT * FROM pesan ORDER BY tanggal DESC");
$galleryTerbaru = $koneksi->query("SELECT * FROM gallery ORDER BY tgl_up DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Galeri Alam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --accent-color: #4895ef;
        --dark-color: #2b2d42;
        --light-color: #f8f9fa;
        --success-color: #4cc9f0;
        --warning-color: #f8961e;
        --danger-color: #f72585;
    }

    body {
        background-color: #f5f7fb;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .sidebar {
        background: linear-gradient(135deg, var(--dark-color), var(--secondary-color));
        color: white;
        min-height: 100vh;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        position: fixed;
        width: 280px;
        transition: all 0.3s;
        z-index: 1000;
    }

    .sidebar-collapsed {
        width: 100px;
        overflow: hidden;
    }

    .sidebar-collapsed .nav-link-text {
        display: none;
    }

    .sidebar-collapsed .user-profile {
        padding: 10px;
    }

    .sidebar-collapsed .user-profile img {
        width: 40px;
        margin-bottom: 0;
    }

    .sidebar-collapsed .user-profile h5,
    .sidebar-collapsed .user-profile small {
        display: none;
    }

    .main-content {
        margin-left: 280px;
        padding: 20px;
        width: calc(100% - 280px);
        transition: all 0.3s;
    }

    .main-content-expanded {
        margin-left: 80px;
        width: calc(100% - 80px);
    }

    .stat-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        background: white;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.8;
    }

    .gallery-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border-radius: 10px;
        overflow: hidden;
    }

    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .gallery-img-container {
        height: 180px;
        overflow: hidden;
        position: relative;
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .gallery-card:hover .gallery-img {
        transform: scale(1.05);
    }

    .nav-link {
        color: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        border-radius: 8px;
        margin-bottom: 5px;
        padding: 10px 15px;
        display: flex;
        align-items: center;
    }

    .nav-link:hover,
    .nav-link.active {
        background-color: rgba(255, 255, 255, 0.15);
        color: white;
        transform: translateX(5px);
    }

    .nav-link i {
        margin-right: 10px;
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }

    .toggle-sidebar {
        position: fixed;
        bottom: 20px;
        left: 20px;
        z-index: 1001;
        background: var(--primary-color);
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .admin-header {
        background: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .tab-content {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .badge-notification {
        position: absolute;
        top: -5px;
        right: -5px;
        font-size: 0.7rem;
    }

    .btn-custom-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    .btn-custom-primary:hover {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
    }

    .card-gallery-count {
        background-color: var(--success-color);
    }

    .card-message-count {
        background-color: var(--warning-color);
    }

    .card-page-count {
        background-color: var(--danger-color);
    }

    .table-hover tbody tr:hover {
        background-color: #f0f8ff;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .table-hover tbody tr:hover .btn {
        transform: scale(1.05);
        transition: transform 0.2s ease-in-out;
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

        border: 2px dashed #dee2e6;
        border-radius: 8px;
        text-align: center;
        width: 100%;
        background-color: #f8f9fa;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        min-height: 120px;

    }

    .file-upload-label:hover {
        border-color: var(--primary-color);
        background-color: #e9ecef;
    }

    .file-upload-label i {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    #homeFileName,
    #aboutFileName {
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    #homeFileInfo,
    #aboutFileInfo {
        font-size: 0.8rem;
        color: #6c757d;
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

    @media (max-width: 992px) {
        .sidebar {
            width: 100%;
            position: relative;
            min-height: auto;
        }

        .main-content {
            margin-left: 0;
            width: 100%;
        }
    }

    /* pesan masuk */
    /* Style untuk Messages Tab */
    .message-item {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border-left: 4px solid var(--primary-color);
    }

    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .message-user {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 5px;
    }

    .message-email {
        color: var(--primary-color);
        font-size: 0.85rem;
        text-decoration: none;
    }

    .message-time {
        color: #6c757d;
        font-size: 0.8rem;
    }

    .message-content {
        color: #495057;
        line-height: 1.6;
        padding: 15px 0;
        margin: 15px 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }

    .message-actions {
        text-align: right;
    }

    .delete-btn {
        color: var(--danger-color);
        background: none;
        border: 1px solid var(--danger-color);
        border-radius: 5px;
        padding: 5px 15px;
    }

    .delete-btn:hover {
        background-color: rgba(247, 37, 133, 0.1);
    }

    .empty-state {
        background: white;
        border-radius: 10px;
        padding: 30px;
    }

    /* Responsif */
    @media (max-width: 768px) {
        .message-header {
            flex-direction: column;
            gap: 10px;
        }
    }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="user-profile text-center p-4">
                <img src="https://ui-avatars.com/api/?name=Admin&background=random&color=fff" alt="Admin"
                    class="rounded-circle mb-3" width="80">
                <h5 class="mb-0">Administrator</h5>
                <small class="text-muted">Super Admin</small>
            </div>

            <ul class="nav flex-column px-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#dashboard-tab" data-bs-toggle="tab">
                        <i class="bi bi-speedometer2"></i>
                        <span class="nav-link-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#home-tab" data-bs-toggle="tab">
                        <i class="bi bi-house-door"></i>
                        <span class="nav-link-text">Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about-tab" data-bs-toggle="tab">
                        <i class="bi bi-info-circle"></i>
                        <span class="nav-link-text">About</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#gallery-tab" data-bs-toggle="tab">
                        <i class="bi bi-images"></i>
                        <span class="nav-link-text">Gallery</span>
                        <?php if($jumlahGaleri > 0): ?>
                        <span class="badge bg-primary rounded-pill ms-auto"><?= $jumlahGaleri ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact-tab" data-bs-toggle="tab">
                        <i class="bi bi-telephone"></i>
                        <span class="nav-link-text">Contact</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#messages-tab" data-bs-toggle="tab">
                        <i class="bi bi-envelope"></i>
                        <span class="nav-link-text">Messages</span>
                        <?php if($jumlahPesan > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-auto"><?= $jumlahPesan ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="nav-link-text">Logout</span>
                    </a>
                </li>
            </ul>

            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="bi bi-chevron-double-left" id="sidebarIcon"></i>
            </button>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Header -->
            <div class="admin-header">
                <h2 class="mb-0">Dashboard Admin</h2>
                <div class="text-muted">
                    <i class="bi bi-calendar me-2"></i>
                    <?= date('l, d F Y') ?>
                </div>
            </div>

            <?php if(isset($success)): ?>
            <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
                <div id="successToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-success text-white">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <strong class="me-auto">Sukses</strong>
                        <small class="text-white"><?= date('H:i') ?></small>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                    <div class="toast-body bg-white">
                        <?= $success ?>
                    </div>
                </div>
            </div>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Toast(document.getElementById('successToast'), {
                    delay: 3000
                }).show();
            });
            </script>
            <?php endif; ?>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Dashboard Tab -->
                <div class="tab-pane fade show active" id="dashboard-tab">
                    <!-- Statistik -->
                    <div class="row g-4 mb-4">
                        <!-- Total Galeri -->
                        <div class="col-md-4">
                            <div class="stat-card p-4 h-100 card-gallery-count">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-image stat-icon me-3 text-white"></i>
                                    <div>
                                        <h3 class="mb-0 text-white"><?= $jumlahGaleri ?></h3>
                                        <small class="text-white-50">Total Galeri</small>
                                    </div>
                                </div>
                                <a href="#gallery-tab" data-bs-toggle="tab" class="stretched-link"></a>
                            </div>
                        </div>

                        <!-- Pesan Masuk -->
                        <div class="col-md-4">
                            <div class="stat-card p-4 h-100 card-message-count">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-envelope stat-icon me-3 text-white"></i>
                                    <div>
                                        <h3 class="mb-0 text-white"><?= $jumlahPesan ?></h3>
                                        <small class="text-white-50">Pesan Masuk</small>
                                    </div>
                                </div>
                                <a href="#messages-tab" class="stretched-link"></a>
                            </div>
                        </div>

                        <!-- Halaman Website -->
                        <div class="col-md-4">
                            <div class="stat-card p-4 h-100 card-page-count">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text stat-icon me-3 text-white"></i>
                                    <div>
                                        <h3 class="mb-0 text-white"><?= $jumlahHalaman ?></h3>
                                        <small class="text-white-50">Halaman Website</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row g-4">
                        <!-- Gallery Terbaru -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0">
                                        <i class="bi bi-images text-primary me-2"></i>
                                        Galeri Terbaru
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if($galleryTerbaru->num_rows > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Gambar</th>
                                                    <th>Judul</th>
                                                    <th>Tanggal</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while($gambar = $galleryTerbaru->fetch_assoc()): 
                                                    $imagePath = isset($gambar['gambar']) ? "../img/" . $gambar['gambar'] : "../img/default.png";
                                                    $imageExists = file_exists($imagePath) && is_file($imagePath);
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?php if($imageExists): ?>
                                                        <img src="<?= $imagePath ?>"
                                                            alt="<?= htmlspecialchars($gambar['judul']) ?>"
                                                            style="width: 50px; height: 50px; object-fit: cover;"
                                                            class="rounded">
                                                        <?php else: ?>
                                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                            style="width: 50px; height: 50px;">
                                                            <i class="bi bi-image text-white"></i>
                                                        </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($gambar['judul']) ?></td>
                                                    <td><?= date('d M Y', strtotime($gambar['tgl_up'])) ?></td>
                                                    <td>
                                                        <div class="d-flex">
                                                            <a href="edit-Gallery.php?id=<?= $gambar['id'] ?>"
                                                                class="btn btn-sm btn-outline-primary me-2">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <a href="hapus-gallery.php?id=<?= $gambar['id'] ?>"
                                                                class="btn btn-sm btn-outline-danger"
                                                                onclick="return confirm('Yakin ingin menghapus gambar ini?')">
                                                                <i class="bi bi-trash"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php else: ?>
                                    <div class="alert alert-info mb-0">Belum ada gambar di galeri</div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-white border-0 text-end">
                                    <a href="#gallery-tab" data-bs-toggle="tab" class="btn btn-sm btn-primary">
                                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Pesan Terbaru -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0">
                                        <i class="bi bi-envelope text-warning me-2"></i>
                                        Pesan Terbaru
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if($pesanTerbaru->num_rows > 0): ?>
                                    <div class="list-group list-group-flush">
                                        <?php while($pesan = $pesanTerbaru->fetch_assoc()): ?>
                                        <a href="pesan-masuk.php?id=<?= $pesan['id'] ?>"
                                            class="list-group-item list-group-item-action message-item <?= empty($pesan['dibaca']) ? 'unread' : '' ?>">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><?= htmlspecialchars($pesan['nama']) ?></h6>
                                                <small><?= date('d M H:i', strtotime($pesan['tanggal'])) ?></small>
                                            </div>
                                            <p class="mb-1 text-truncate"><?= htmlspecialchars($pesan['pesan']) ?></p>
                                            <small class="text-muted"><?= htmlspecialchars($pesan['email']) ?></small>
                                        </a>
                                        <?php endwhile; ?>
                                    </div>
                                    <?php else: ?>
                                    <div class="alert alert-info mb-0">Tidak ada pesan terbaru</div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-white border-0 text-end">
                                    <a href="#messages-tab" data-bs-toggle="tab"
                                        class="btn btn-sm btn-warning text-white">
                                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Home Tab -->
                <div class="tab-pane fade" id="home-tab">

                    <?php if ($toast_tab === 'home' && $toast_message): ?>
                    <!-- Toast untuk Home -->
                    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
                        <div id="homeToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="toast-header bg-success text-white">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong class="me-auto">Sukses</strong>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                                    aria-label="Close"></button>
                            </div>
                            <div class="toast-body bg-white">
                                <?= $toast_message ?>
                            </div>
                        </div>
                    </div>
                    <script>
                    setTimeout(() => bootstrap.Toast.getInstance(document.getElementById('homeToast')).hide(), 3000);
                    </script>
                    <?php endif; ?>
                    <div class="container my-2">

                        <!-- Header -->
                        <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                            <h2 class="h4 d-flex align-items-center mb-2">
                                <i class="bi bi-house-door-fill text-primary me-2 fs-4"></i>
                                Edit Halaman Home
                            </h2>
                            <p class="text-muted mb-0">Kelola konten utama halaman depan website</p>
                        </div>

                        <!-- Konten Form dan Preview -->
                        <div class="row g-4">
                            <!-- Preview Gambar -->
                            <div class="col-lg-5">
                                <div class="bg-white rounded-4 shadow-sm p-4 h-100">
                                    <h5 class="mb-3">
                                        <i class="bi bi-image me-2 text-primary"></i>
                                        Preview Gambar Hero
                                    </h5>

                                    <?php if (!empty($page_data['home']['gambar']) && file_exists("../img/" . $page_data['home']['gambar'])): ?>
                                    <img src="../img/<?= htmlspecialchars($page_data['home']['gambar']) ?>"
                                        alt="Gambar Home" class="img-fluid">
                                    <div class="text-center">
                                        <small class="text-muted"><?= $page_data['home']['gambar'] ?></small>
                                    </div>
                                    <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                        <p class="mt-2 text-muted">Belum ada gambar hero</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Form Input -->
                            <div class="col-lg-7">
                                <div class="bg-white rounded-4 shadow-sm p-4">
                                    <form method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="halaman" value="home">
                                        <!-- Judul -->
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Judul Utama</label>
                                            <input type="text" name="judul" class="form-control form-control-lg"
                                                value="<?= $page_data['home']['judul'] ?? '' ?>" required>
                                            <small class="text-muted">Judul yang akan ditampilkan di hero
                                                section</small>
                                        </div>

                                        <!-- Deskripsi -->
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Deskripsi</label>
                                            <textarea name="isi" class="form-control summernote" rows="8"
                                                required><?= $page_data['home']['isi'] ?? '' ?></textarea>
                                            <small class="text-muted">Konten deskripsi utama halaman</small>
                                        </div>

                                        <!-- Upload Gambar -->
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Ganti Gambar Hero</label>
                                            <div class="file-upload">
                                                <label for="homeImageInput" class="file-upload-label"
                                                    id="homeUploadLabel">
                                                    <i class="bi bi-cloud-arrow-up me-2"></i>
                                                    <span id="homeFileName">Pilih Gambar Baru</span>
                                                    <input type="file" id="homeImageInput" name="gambar"
                                                        class="file-upload-input" accept="image/*">
                                                </label>
                                            </div>
                                            <small class="text-muted d-block mt-2">Format: JPG, PNG (Max 10MB)</small>
                                            <div id="homeFileInfo" class="small text-muted mt-1"></div>
                                        </div>

                                        <!-- Tombol Aksi -->
                                        <div class="d-flex justify-content-between align-items-center pt-2">
                                            <button type="submit" name="update" class="btn btn-custom-primary btn-lg">
                                                <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                                            </button>
                                            <button type="reset" class="btn btn-outline-secondary">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>



                <!-- About Tab -->
                <div class="tab-pane fade" id="about-tab">
                    <?php if ($toast_tab === 'about' && $toast_message): ?>
                    <!-- Toast untuk About -->
                    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
                        <div id="aboutToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="toast-header bg-success text-white">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong class="me-auto">Sukses</strong>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                                    aria-label="Close"></button>
                            </div>
                            <div class="toast-body bg-white">
                                <?= $toast_message ?>
                            </div>
                        </div>
                    </div>
                    <script>
                    setTimeout(() => bootstrap.Toast.getInstance(document.getElementById('aboutToast')).hide(), 3000);
                    </script>
                    <?php endif; ?>
                    <div class="admin-container my-0">
                        <!-- Header -->
                        <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                            <h1 class="h3 mb-0">
                                <i class="bi bi-info-circle text-primary me-2"></i>
                                Edit Halaman About
                            </h1>
                        </div>

                        <!-- Form Card -->
                        <div class="admin-card">
                            <div class="card-header">
                                <i class="bi bi-pencil-square me-2"></i>
                                Form Edit About
                            </div>
                            <div class="card-body">
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="halaman" value="about">
                                    <!-- Judul -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Judul Halaman</label>
                                        <input type="text" name="judul" class="form-control form-control-lg"
                                            value="<?= $page_data['about']['judul']; ?>" required>
                                        <small class="text-muted">Judul yang akan ditampilkan di halaman about</small>
                                    </div>

                                    <!-- Deskripsi -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Isi Konten</label>
                                        <textarea name="isi" class="form-control summernote" rows="10"
                                            required><?= $page_data['about']['isi']; ?></textarea>
                                        <small class="text-muted">Konten tentang kami yang akan ditampilkan</small>
                                    </div>

                                    <!-- Preview Gambar -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Gambar Saat Ini</label>
                                        <div class="preview-container">
                                            <?php if (!empty($page_data['about']['gambar']) && file_exists("../img/" . $page_data['about']['gambar'])): ?>
                                            <img src="../img/<?= htmlspecialchars($page_data['about']['gambar']) ?>"
                                                alt="Gambar Home" class="img-fluid">
                                            <p class="text-muted mb-0"><?= $page_data['about']['gambar'] ?></p>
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
                                        <label class="form-label fw-bold">Ganti Gambar</label>
                                        <div class="file-upload">
                                            <label for="aboutImageInput" class="file-upload-label"
                                                id="aboutUploadLabel">
                                                <i class="bi bi-cloud-arrow-up fs-4 text-primary me-2"></i>
                                                <span id="aboutFileName">Klik untuk memilih gambar baru</span>
                                                <small class="text-muted d-block">Format: JPG, PNG, WEBP (Maks.
                                                    10MB)</small>
                                                <input type="file" id="aboutImageInput" name="gambar"
                                                    class="file-upload-input" accept="image/*">
                                            </label>
                                        </div>
                                        <div id="aboutFileInfo" class="small text-muted mt-1"></div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-flex justify-content-between align-items-center pt-3">
                                        <button type="submit" name="update" class="btn btn-custom-primary btn-lg">
                                            <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gallery Tab -->
                <div class="tab-pane fade" id="gallery-tab">
                    <?php if ($toast_tab === 'gallery' && $toast_message): ?>
                    <!-- Toast untuk gallery -->
                    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
                        <div id="galleryToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="toast-header bg-success text-white">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong class="me-auto">Sukses</strong>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                                    aria-label="Close"></button>
                            </div>
                            <div class="toast-body bg-white">
                                <?= $toast_message ?>
                            </div>
                        </div>
                    </div>
                    <script>
                    setTimeout(() => bootstrap.Toast.getInstance(document.getElementById('galleryToast')).hide(), 3000);
                    </script>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4>
                            <i class="bi bi-images text-primary me-2"></i>
                            Kelola Galeri
                        </h4>
                        <a href="tambah-gallery.php" class="btn btn-custom-primary">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Gambar
                        </a>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="halaman" value="gallery">
                        <div class="mb-3">
                            <label class="form-label">Judul Halaman Gallery</label>
                            <input type="text" class="form-control" name="judul"
                                value="<?= $page_data['gallery']['judul'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Gallery</label>
                            <textarea class="form-control summernote" name="isi" rows="5"
                                required><?= $page_data['gallery']['isi'] ?></textarea>
                        </div>
                        <button type="submit" name="update" class="btn btn-custom-primary mb-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </form>

                    <!-- Improved Gallery Display -->
                    <h5 class="mb-3">
                        <i class="bi bi-collection text-primary me-2"></i>
                        Daftar Galeri
                    </h5>
                    <div class="row">
                        <?php 
                        // Query lagi untuk mendapatkan semua gambar
                        $allGallery = $koneksi->query("SELECT * FROM gallery ORDER BY tgl_up DESC");
                        if($allGallery->num_rows > 0): 
                        ?>
                        <?php while($gambar = $allGallery->fetch_assoc()): 
                            $imagePath = "../img/" . $gambar['gambar'];
                            $imageExists = file_exists($imagePath) && is_file($imagePath);
                        ?>
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card gallery-card h-100">
                                <div class="gallery-img-container">
                                    <?php if($imageExists): ?>
                                    <img src="<?= $imagePath ?>" class="gallery-img"
                                        alt="<?= htmlspecialchars($gambar['judul']) ?>">
                                    <?php else: ?>
                                    <div class="bg-secondary h-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title"><?= htmlspecialchars($gambar['judul']) ?></h6>
                                    <small class="text-muted d-block">
                                        <i class="bi bi-calendar me-1"></i>
                                        <?= date('d M Y', strtotime($gambar['tgl_up'])) ?>
                                    </small>
                                    <?php if(isset($gambar['download_count'])): ?>
                                    <small class="text-muted">
                                        <i class="bi bi-download me-1"></i>
                                        <?= $gambar['download_count'] ?> downloads
                                    </small>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-white d-flex justify-content-between">
                                    <a href="edit-gallery.php?id=<?= $gambar['id'] ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="hapus-gallery.php?id=<?= $gambar['id'] ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus gambar ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info">Belum ada gambar di galeri</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Contact Tab -->
                <div class="tab-pane fade" id="contact-tab">
                    <?php if ($toast_tab === 'contact' && $toast_message): ?>
                    <!-- Toast untuk Contact -->
                    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
                        <div id="contactToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="toast-header bg-success text-white">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong class="me-auto">Sukses</strong>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                                    aria-label="Close"></button>
                            </div>
                            <div class="toast-body bg-white">
                                <?= $toast_message ?>
                            </div>
                        </div>
                    </div>
                    <script>
                    setTimeout(() => bootstrap.Toast.getInstance(document.getElementById('contactToast')).hide(), 3000);
                    </script>
                    <?php endif; ?>
                    <div class="admin-container my-0">

                        <!-- Header -->
                        <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                            <h1 class="h3 mb-0">
                                <i class="bi bi-telephone text-primary me-2"></i>
                                Edit Halaman Kontak
                            </h1>
                        </div>

                        <!-- Form Card -->
                        <div class="admin-card">
                            <div class="card-header">
                                <i class="bi bi-pencil-square me-2"></i>
                                Form Edit Kontak
                            </div>
                            <div class="card-body">
                                <form method="post">
                                    <input type="hidden" name="halaman" value="contact">
                                    <!-- Judul -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Judul Halaman</label>
                                        <input type="text" name="judul" class="form-control form-control-lg"
                                            value="<?= $page_data['contact']['judul'] ?? '' ?>" required>
                                        <small class="text-muted">Judul yang akan ditampilkan di halaman kontak</small>
                                    </div>

                                    <!-- Deskripsi -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Isi Deskripsi</label>
                                        <textarea name="isi" class="form-control summernote" rows="5"
                                            required><?= $page_data['contact']['isi'] ?? '' ?></textarea>
                                        <small class="text-muted">Konten deskripsi halaman kontak</small>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input type="email" name="email" class="form-control"
                                                value="<?= htmlspecialchars($page_data['contact']['email'] ?? '') ?>">
                                        </div>
                                    </div>

                                    <!-- Instagram -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Instagram</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-instagram"></i></span>
                                            <input type="url" name="instagram" class="form-control"
                                                placeholder="https://instagram.com/username"
                                                value="<?= htmlspecialchars($page_data['contact']['instagram'] ?? '') ?>">
                                        </div>
                                    </div>

                                    <!-- Facebook -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Facebook</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-facebook"></i></span>
                                            <input type="url" name="facebook" class="form-control"
                                                placeholder="https://facebook.com/username"
                                                value="<?= htmlspecialchars($page_data['contact']['facebook'] ?? '') ?>">
                                        </div>
                                    </div>

                                    <!-- Twitter -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Twitter / X</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-twitter-x"></i></span>
                                            <input type="url" name="twitter" class="form-control"
                                                placeholder="https://x.com/username"
                                                value="<?= htmlspecialchars($page_data['contact']['X'] ?? '') ?>">
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-flex justify-content-between align-items-center pt-3">
                                        <button type="submit" name="update" class="btn btn-custom-primary btn-lg">
                                            <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Messages Tab -->
                <div class="tab-pane fade" id="messages-tab">
                    <div class="container-fluid">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-envelope me-2"></i> Pesan Masuk
                                    <span class="badge bg-primary ms-2"><?= $jumlahPesan ?></span>
                                </h5>
                                <p class="text-muted mb-0"><?= $jumlahPesan ?> pesan yang diterima dari pengunjung</p>
                            </div>

                            <div class="card-body">
                                <?php if ($pesanTerbaru && $pesanTerbaru->num_rows > 0): ?>
                                <?php mysqli_data_seek($pesanTerbaru, 0); ?>
                                <?php while($pesan = $pesanTerbaru->fetch_assoc()): ?>
                                <div class="message-item mb-3">
                                    <div class="message-header">
                                        <div class="message-user-info">
                                            <h5 class="message-user">
                                                <?= htmlspecialchars($pesan['nama'] ?? 'Tidak ada nama') ?></h5>
                                            <a href="mailto:<?= htmlspecialchars($pesan['email'] ?? '') ?>"
                                                class="message-email">
                                                <i class="bi bi-envelope me-1"></i>
                                                <?= htmlspecialchars($pesan['email'] ?? 'Tidak ada email') ?>
                                            </a>
                                        </div>
                                        <span class="message-time">
                                            <i class="bi bi-clock me-1"></i>
                                            <?= isset($pesan['tanggal']) ? date('d M Y H:i', strtotime($pesan['tanggal'])) : 'Tidak ada tanggal' ?>
                                        </span>
                                    </div>

                                    <div class="message-content">
                                        <?= nl2br(htmlspecialchars($pesan['pesan'] ?? 'Tidak ada isi pesan')) ?>
                                    </div>

                                    <div class="message-actions">
                                        <a href="hapus-pesan.php?id=<?= $pesan['id'] ?>" class="btn btn-sm delete-btn"
                                            onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                            <i class="bi bi-trash me-1"></i> Hapus Pesan
                                        </a>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <div class="empty-state text-center py-5">
                                    <i class="bi bi-envelope-open display-4 text-muted"></i>
                                    <p class="mt-3">Tidak ada pesan</p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
            <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
                <div id="deleteToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-success text-white">
                        <strong class="me-auto">Sukses</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        Pesan terpilih berhasil dihapus
                    </div>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            <script>
            $(document).ready(function() {
                // 1. Inisialisasi Summernote
                $('.summernote').summernote({
                    height: 300,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['strikethrough', 'superscript', 'subscript']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['height', ['height']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ],
                    prettifyHtml: false,
                    codemirror: {
                        theme: 'monokai'
                    }
                });

                // 2. Handle Sidebar State (Collapsed/Expanded)
                // --------------------------------------------
                // Toggle sidebar
                $('#toggleSidebar').click(function() {
                    $('#sidebar').toggleClass('sidebar-collapsed');
                    $('#mainContent').toggleClass('main-content-expanded');

                    // Simpan state ke localStorage
                    localStorage.setItem('sidebarCollapsed', $('#sidebar').hasClass(
                        'sidebar-collapsed'));

                    // Update icon
                    $('#sidebarIcon').toggleClass('bi-chevron-double-left bi-chevron-double-right');
                });

                // Pulihkan state sidebar
                if (localStorage.getItem('sidebarCollapsed') === 'true') {
                    $('#sidebar').addClass('sidebar-collapsed');
                    $('#mainContent').addClass('main-content-expanded');
                    $('#sidebarIcon').removeClass('bi-chevron-double-left').addClass('bi-chevron-double-right');
                }

                // 3. Tab Management (URL, Session Storage, dll)
                // --------------------------------------------
                // Fungsi update URL
                const updateUrlForActiveTab = (tabId) => {
                    if (!tabId || tabId === '#dashboard-tab') {
                        history.replaceState(null, null, window.location.pathname);
                    } else {
                        history.replaceState(null, null, window.location.pathname + tabId);
                    }
                };

                // Handle tab click
                $('[data-bs-toggle="tab"]').on('click', function(e) {
                    const tabId = $(this).attr('href');
                    sessionStorage.setItem('activeTab', tabId);
                    updateUrlForActiveTab(tabId);
                });

                // Handle special tab links
                $('a[href="#gallery-tab"], a[href="#messages-tab"]').click(function(e) {
                    e.preventDefault();
                    const tabId = $(this).attr('href');
                    bootstrap.Tab.getOrCreateInstance($(`[href="${tabId}"]`)[0]).show();
                    updateUrlForActiveTab(tabId);
                });

                // 4. Restore Active Tab
                // --------------------------------------------
                const urlHash = window.location.hash;
                const storedTab = sessionStorage.getItem('activeTab');
                const validTabs = Array.from(document.querySelectorAll('[data-bs-toggle="tab"]'))
                    .map(t => t.getAttribute('href'));

                // Prioritaskan hash URL jika valid
                const targetTab = validTabs.includes(urlHash) ? urlHash : storedTab;

                if (targetTab) {
                    bootstrap.Tab.getOrCreateInstance($(`[href="${targetTab}"]`)[0]).show();
                    updateUrlForActiveTab(targetTab);
                }

                // 5. Handle Browser Navigation (Back/Forward)
                // --------------------------------------------
                window.addEventListener('popstate', () => {
                    if (!window.location.hash || window.location.hash === '#dashboard-tab') {
                        history.replaceState(null, null, window.location.pathname);
                    } else {
                        const tabTrigger = $(`[href="${window.location.hash}"]`);
                        if (tabTrigger.length) {
                            bootstrap.Tab.getOrCreateInstance(tabTrigger[0]).show();
                        }
                    }
                });

                // 6. Other UI Enhancements
                // --------------------------------------------
                // Tooltip initialization
                $('[data-bs-toggle="tooltip"]').each(function() {
                    new bootstrap.Tooltip(this);
                });

                // Gallery card hover effect
                $('.gallery-card').hover(
                    function() {
                        $(this).css('transform', 'translateY(-5px)');
                        $(this).find('.gallery-img').css('transform', 'scale(1.05)');
                    },
                    function() {
                        $(this).css('transform', '');
                        $(this).find('.gallery-img').css('transform', '');
                    }
                );

                // File upload preview
                $('input[type="file"]').change(function(e) {
                    const fileName = e.target.files[0]?.name || 'No file selected';
                    $(this).siblings('.file-upload-label').html(
                        '<i class="bi bi-check-circle-fill text-success me-2"></i>' + fileName
                    );
                });

                $('#homeImageInput').change(function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        // Tampilkan nama file
                        $('#homeFileName').text(file.name);

                        // Tampilkan info ukuran file
                        const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                        $('#homeFileInfo').html(`Ukuran: ${fileSize} MB`);

                        // Preview gambar
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            $('.preview-container img').attr('src', event.target.result);
                        };
                        reader.readAsDataURL(file);
                    }
                });

                $('#aboutImageInput').change(function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        // Tampilkan nama file
                        $('#aboutFileName').text(file.name);

                        // Tampilkan info ukuran file
                        const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                        $('#aboutFileInfo').html(`Ukuran: ${fileSize} MB`);

                        // Preview gambar
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            $('.preview-container img').attr('src', event.target.result);
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // fungsi reset form
                $('button[type="reset"]').click(function() {
                    // Reset file input dan tampilan
                    $('input[type="file"]').val('');
                    $('[id$="FileName"]').text('Pilih Gambar Baru');
                    $('[id$="FileInfo"]').text('');

                    // Kembalikan gambar preview ke gambar sebelumnya
                    const form = $(this).closest('form');
                    const halaman = form.find('input[name="halaman"]').val();
                    const currentImage = '<?php echo $page_data["'+halaman+'"]["gambar"] ?? "" ?>';

                    if (currentImage && currentImage !== '') {
                        $('.preview-container img').attr('src', '../img/' + currentImage);
                    } else {
                        $('.preview-container img').attr('src', '');
                    }
                });

                // validasi file sebelum upload
                $('form').submit(function(e) {
                    const fileInput = $(this).find('input[type="file"]');
                    if (fileInput.length > 0 && fileInput[0].files.length > 0) {
                        const file = fileInput[0].files[0];
                        const maxSize = 10 * 1024 * 1024; // 10MB
                        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

                        if (file.size > maxSize) {
                            alert('Ukuran gambar terlalu besar (maks 10MB)!');
                            e.preventDefault();
                            return false;
                        }

                        if (!allowedTypes.includes(file.type)) {
                            alert('Hanya file JPG/PNG/WEBP yang diizinkan!');
                            e.preventDefault();
                            return false;
                        }
                    }
                    return true;
                });

                // Message cards animation
                $('.message-card').each(function(index) {
                    $(this).css({
                        'opacity': '0',
                        'transform': 'translateY(20px)',
                        'transition': `all 0.5s ease ${index * 0.1}s`
                    });

                    setTimeout(() => {
                        $(this).css({
                            'opacity': '1',
                            'transform': 'translateY(0)'
                        });
                    }, 100);
                });

                // Fungsi untuk menginisialisasi semua toast
                function initToasts() {
                    const toasts = {
                        'home': 'homeToast',
                        'about': 'aboutToast',
                        'gallery': 'galleryToast',
                        'contact': 'contactToast'
                    };

                    for (const [tab, id] of Object.entries(toasts)) {
                        const toastEl = document.getElementById(id);
                        if (toastEl) {
                            new bootstrap.Toast(toastEl, {
                                autohide: true,
                                delay: 3000
                            }).show();
                        }
                    }
                }

                // Panggil fungsi inisialisasi toast
                initToasts();
            });
            </script>
</body>

</html>
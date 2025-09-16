<?php
include "koneksi.php";
$result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'contact'");
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $pesan = htmlspecialchars($_POST['pesan']);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $koneksi->prepare("INSERT INTO pesan (nama, email, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $pesan);
        
        if ($stmt->execute()) {
            header("Location: contact.php#top?success=1");
            exit();
        } else {
            $error = "Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.";
        }
        $stmt->close();
    } else {
        $error = "Alamat email tidak valid!";
    }
}

// Cek parameter success dari URL
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success = "Pesan berhasil dikirim! Kami akan segera menghubungi Anda.";
}

// Ambil data kontak dari halaman 'contact'
$contact_result = $koneksi->query("SELECT email, instagram, facebook, X FROM halaman_static WHERE halaman = 'contact' LIMIT 1");
$contact_data = $contact_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kontak - <?= $data['judul']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-color: #f8f9fa;
        --dark-color: #212529;
    }

    html {
        scroll-behavior: auto !important;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--light-color);
        scroll-behavior: auto;
        padding-top: 0;
        margin-top: 0;
    }

    /* Navbar Styles */
    .navbar {
        background: rgba(44, 62, 80, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 15px 0;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
    }

    .navbar-brand i {
        margin-right: 10px;
        font-size: 1.3rem;
    }

    .nav-link {
        position: relative;
        font-weight: 500;
        margin: 0 10px;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        height: 2px;
        width: 0;
        background-color: white;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-link:hover::after,
    .nav-link.active::after {
        width: 100%;
    }

    /* Contact Hero Section */
    .contact-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/contact-bg.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 6rem 0 5rem;
        margin-bottom: 3rem;
        margin-top: 0;
        padding-top: 80px;
        min-height: calc(50vh - 80px);
    }

    /* Contact Form Styles */
    .contact-form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 3rem;
    }

    .form-control {
        border-radius: 8px;
        padding: 12px;
        border: 1px solid #ddd;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }

    .btn-submit {
        background: var(--secondary-color);
        border: none;
        padding: 12px 30px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    /* Social Media Icons - Main Section */
    .social-media-icons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 2rem;
    }

    .social-media-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .social-media-icon:hover {
        transform: translateY(-5px);
        text-decoration: none;
    }

    /* Warna khusus untuk masing-masing platform */
    .instagram {
        background: linear-gradient(45deg, #405DE6, #E1306C);
    }

    .facebook {
        background: #1877F2;
    }

    .twitter {
        background: black;
    }

    .whatsapp {
        background: #25D366;
    }

    .email {
        background: #D44638;
    }

    /* Footer Social Icons (tetap pakai .social-icons) */
    footer .social-icons {
        margin-top: 20px;
    }

    footer .social-icons a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        margin-right: 10px;
        color: white;
        transition: all 0.3s ease;
    }

    footer .social-icons a:hover {
        background: var(--secondary-color);
        transform: translateY(-3px);
    }

    /* Footer */
    footer {
        background: var(--primary-color);
        color: white;
        padding: 3rem 0 0;
    }

    .footer-content {
        padding-bottom: 2rem;
    }

    .footer-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--secondary-color);
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .footer-links a:hover {
        color: white;
        transform: translateX(5px);
    }

    .contact-info p {
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }

    .contact-info i {
        margin-right: 10px;
        color: var(--secondary-color);
        width: 20px;
    }

    .social-icons {
        margin-top: 20px;
        display: flex;
        gap: 12px;
    }

    .social-icons a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        margin-right: 10px;
        color: white;
        transition: all 0.3s ease;
        font-size: 16px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        text-decoration: none !important;
    }

    .social-icons a:hover {
        background: var(--secondary-color);
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        text-decoration: none !important;
    }

    /* Tooltip minimalis */
    .social-icons a::after {
        content: attr(aria-label);
        position: absolute;
        bottom: -35px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        opacity: 0;
        transition: all 0.2s ease;
        pointer-events: none;
        white-space: nowrap;
        text-decoration: none !important;
    }

    .social-icons a:hover::after {
        opacity: 1;
        bottom: -30px;
    }

    .footer-bottom {
        background: rgba(0, 0, 0, 0.2);
        padding: 1.5rem 0;
        text-align: center;
        font-size: 0.9rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .contact-hero {
            padding: 4rem 0;
        }

        .contact-form-container {
            margin-top: -2rem;
        }
    }

    @media (max-width: 768px) {
        .contact-hero {
            padding: 6rem 2rem;
        }

        .contact-form-container {
            padding: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .contact-hero {
            padding: 6rem 1rem;
        }

        .contact-form-container {
            padding: 1rem;
            margin: -1rem auto 1.5rem;
        }

        .btn-submit {
            width: 100%;
        }
    }

    /* css for alert */
    #alertMessage {
        position: fixed;
        top: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1000;
        width: 90%;
        max-width: 800px;
        opacity: 0;
        transition: opacity 0.5s ease;
    }

    #alertMessage.show {
        opacity: 1;
    }
    </style>
</head>

<body>
    <a id="top" name="top"></a>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-mountain"></i> Galeri Alam
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container text-center">
            <h1 class="display-3 fw-bold"><?= $data['judul']; ?></h1>
            <p class="lead"><?= nl2br($data['isi']); ?></p>
        </div>
    </section>

    <!-- Contact Form -->
    <div class="container">
        <div class="contact-form-container">
            <!-- Alert akan muncul di sini -->
            <div id="alertMessage" class="alert alert-dismissible fade" style="display: none;">
                <span id="alertText"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <form method="POST" class="needs-validation" novalidate>
                <div class="mb-4">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                    <div class="invalid-feedback">Silakan isi nama Anda</div>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                    <div class="invalid-feedback">Silakan isi email yang valid</div>
                </div>

                <div class="mb-4">
                    <label for="pesan" class="form-label">Pesan Anda</label>
                    <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
                    <div class="invalid-feedback">Silakan isi pesan Anda</div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-submit btn-lg">
                        <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                    </button>
                </div>
            </form>
        </div>

        <!-- Social Media Links -->
        <div class="text-center mb-5">
            <h3 class="mb-4">Atau hubungi kami melalui:</h3>
            <div class="social-media-icons">
                <!-- Ganti class name -->
                <a href="https://instagram.com" class="social-media-icon instagram" target="_blank">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="https://facebook.com" class="social-media-icon facebook" target="_blank">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="https://twitter.com" class="social-media-icon twitter" target="_blank">
                    <i class="bi bi-twitter-x"></i>
                </a>
                <a href="https://wa.me/6281234567890" class="social-media-icon whatsapp" target="_blank">
                    <i class="bi bi-whatsapp"></i>
                </a>
                <a href="mailto:info@galerialam.com" class="social-media-icon email">
                    <i class="bi bi-envelope-fill"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container footer-content">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h3 class="footer-title">Galeri Alam</h3>
                    <p>
                        Website galeri ini menampilkan koleksi gambar pemandangan alam yang diambil dari berbagai
                        tempat. Dikelola sebagai proyek pembelajaran dan dokumentasi visual keindahan alam.
                    </p>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h3 class="footer-title">Navigasi</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">Kontak Kami</h3>
                    <div class="contact-info">

                        <p><i class="fas fa-phone"></i> +62 123 4567 8910</p>
                        <p><i class="fas fa-envelope"></i> info@galerialam.com</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">Follow Kami</h3>
                    <p>Ikuti update terbaru galeri alam kami:</p>
                    <div class="social-icons">
                        <?php if(!empty($contact_data['facebook'])): ?>
                        <a href="<?= htmlspecialchars($contact_data['facebook']) ?>" target="_blank"
                            rel="noopener noreferrer" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <?php endif; ?>

                        <?php if(!empty($contact_data['instagram'])): ?>
                        <a href="<?= htmlspecialchars($contact_data['instagram']) ?>" target="_blank"
                            rel="noopener noreferrer" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <?php endif; ?>

                        <?php if(!empty($contact_data['X'])): ?>
                        <a href="<?= htmlspecialchars($contact_data['X']) ?>" target="_blank" rel="noopener noreferrer"
                            aria-label="X">
                            <i class="fab fa-x-twitter"></i>
                        </a>
                        <?php endif; ?>

                        <?php if(!empty($contact_data['email'])): ?>
                        <a href="mailto:<?= htmlspecialchars($contact_data['email']) ?>" aria-label="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p class="mb-0">&copy; <?= date('Y'); ?> Galeri Alam. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    // Form validation
    (function() {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })
    })()

    // Fungsi untuk menampilkan alert sementara
    function showTemporaryAlert(message, type = 'success') {
        const alertDiv = document.getElementById('alertMessage');
        const alertText = document.getElementById('alertText');

        // Set pesan dan tipe alert
        alertText.textContent = message;
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.style.display = 'block';

        // Sembunyikan setelah 3 detik
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(alertDiv);
            alert.close();
        }, 3000);
    }

    // Fungsi utama untuk scroll ke atas
    function scrollToTop() {
        // Method 1 - Paling reliable
        document.documentElement.scrollTop = 0;

        // Method 2 - Backup
        document.body.scrollTop = 0;

        // Method 3 - Untuk browser modern
        window.scrollTo({
            top: 0,
            behavior: 'instant'
        });
    }

    // Eksekusi saat halaman pertama load
    document.addEventListener('DOMContentLoaded', function() {
        scrollToTop();

        // Untuk handle kasus halaman di-cache oleh browser
        setTimeout(scrollToTop, 100);
    });

    // Backup untuk event load
    window.addEventListener('load', function() {
        scrollToTop();
    });

    // Pastikan scroll ke atas saat beforeunload
    window.onbeforeunload = function() {
        scrollToTop();
    };

    // Handle URL parameters dan alert
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            showTemporaryAlert("Pesan berhasil dikirim! Kami akan segera menghubungi Anda.", 'success');
            history.replaceState(null, null, window.location.pathname + '#top');
        }

        <?php if(isset($error)): ?>
        showTemporaryAlert("<?= addslashes($error) ?>", 'danger');
        <?php endif; ?>
    });

    // Pastikan halaman tetap di atas saat refresh
    window.addEventListener('load', function() {
        window.scrollTo({
            top: 0,
            behavior: 'instant'
        });
    });
    </script>
</body>

</html>
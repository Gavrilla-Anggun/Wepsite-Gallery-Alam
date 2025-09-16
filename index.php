<?php
include "koneksi.php";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subscribe'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Simpan ke database (jika diperlukan)
        $stmt = $koneksi->prepare("INSERT INTO newsletter (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        
        if ($stmt->execute()) {
            header("Location: index.php#top"); // Redirect ke bagian atas
            exit();
        } else {
            $error = "Gagal menyimpan email";
        }
    } else {
        $error = "Email tidak valid";
    }
}

$result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'home'");
$data = $result->fetch_assoc();

// Ambil 6 galeri terbaru
$galeri = $koneksi->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 6");

// Ambil data kontak dari halaman 'contact'
$contact_result = $koneksi->query("SELECT email, instagram, facebook, X FROM halaman_static WHERE halaman = 'contact' LIMIT 1");
$contact_data = $contact_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?> - Galeri Alam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
    <script>
    // Setel scroll restoration ke manual
    if (history.scrollRestoration) {
        history.scrollRestoration = 'manual';
    } else {
        window.onbeforeunload = function() {
            window.scrollTo(0, 0);
        }
    }
    </script>
    <style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
        --gradient: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
    }

    html {
        scroll-behavior: auto !important;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        scroll-behavior: smooth;
        background-color: #f8f9fa;
        color: #333;
        scroll-behavior: auto;
        padding-top: 0;
        margin-top: 0;
    }

    /* Navbar */
    .navbar {
        background: rgba(44, 62, 80, 0.9) !important;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar.scrolled {
        background: var(--primary-color) !important;
        padding: 10px 0;
    }

    .nav-link {
        position: relative;
        text-decoration: none;
        color: white !important;
        font-weight: 500;
        margin: 0 10px;
        transition: all 0.3s ease;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        height: 2px;
        width: 0;
        background-color: var(--light-color);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-link:hover::after,
    .nav-link.active::after {
        width: 100%;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: white !important;
        display: flex;
        align-items: center;
    }

    .navbar-brand i {
        margin-right: 10px;
        font-size: 1.3rem;
    }

    .full-height-offcanvas {
        height: 100vh !important;
        top: 0;
        bottom: 0;
        overflow-y: auto;
    }

    /* Hero Section */
    .hero-section {
        min-height: 100vh;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }

    .hero-text {
        color: white;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
        max-width: 900px;
        position: relative;
        z-index: 2;
        padding: 2rem;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 15px;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .hero-text h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        animation: fadeInDown 1s ease;
    }

    .hero-text p {
        font-size: 1.2rem;
        line-height: 1.6;
        margin-bottom: 2rem;
        animation: fadeInUp 1s ease;
    }

    .btn-explore {
        background: var(--secondary-color);
        color: white;
        border: none;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        animation: fadeIn 1.5s ease;
        display: inline-flex;
        align-items: center;
    }

    .btn-explore:hover {
        background: #2980b9;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
    }

    .btn-explore i {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }

    .btn-explore:hover i {
        transform: translateX(5px);
    }

    /* Gallery Section */
    .galeri-section {
        padding: 5rem 0;
        background-color: white;
    }

    .section-title {
        position: relative;
        margin-bottom: 3rem;
        text-align: center;
    }

    .section-title h2 {
        font-weight: 700;
        color: var(--dark-color);
        display: inline-block;
        position: relative;
        padding-bottom: 15px;
    }

    .section-title h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: var(--secondary-color);
    }

    .card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
        margin-bottom: 20px;
        height: 100%;
        position: relative;
    }

    .card-img-top {
        height: 250px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .card-body {
        padding: 1.5rem;
        position: relative;
    }

    .card-title {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.75rem;
    }

    .card-text {
        color: #666;
        font-size: 0.9rem;
    }

    .card.zoom-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .card.zoom-hover:hover .card-img-top {
        transform: scale(1.1);
    }

    /* Download Button */
    .download-btn {
        position: absolute;
        bottom: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.9);
        color: var(--primary-color);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        opacity: 0;
    }

    .card:hover .download-btn {
        opacity: 1;
        transform: translateY(-5px);
    }

    .download-btn:hover {
        background: var(--secondary-color);
        color: white;
        transform: translateY(-5px) scale(1.1);
    }

    .btn-view-all {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        margin-top: 2rem;
        box-shadow: 0 4px 15px rgba(44, 62, 80, 0.4);
    }

    .btn-view-all:hover {
        background: #1a252f;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(44, 62, 80, 0.6);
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
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .social-icons a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: rgba(255, 255, 255, 0.08);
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

    /* Modal Customization */
    .modal-content {
        border-radius: 15px;
        overflow: hidden;
    }

    .modal-header {
        border-bottom: none;
        background: var(--primary-color);
        color: white;
    }

    .modal-body img {
        width: 100%;
        height: auto;
        max-height: 70vh;
        object-fit: contain;
    }

    .modal-footer {
        border-top: none;
        background: #f8f9fa;
    }

    .btn-download-full {
        background: var(--secondary-color);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .btn-download-full:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .hero-text h1 {
            font-size: 2.8rem;
        }
    }

    @media (max-width: 768px) {
        .hero-text {
            padding: 1.5rem;
        }

        .hero-text h1 {
            font-size: 2.2rem;
        }

        .hero-text p {
            font-size: 1rem;
        }

        .hero-section {
            background-attachment: scroll;
            background-position: center center;
        }

        .card-img-top {
            height: 200px;
        }

        .download-btn {
            opacity: 1;
            transform: none;
        }
    }

    @media (max-width: 576px) {
        .offcanvas-body .nav-link {
            padding: 10px 15px;
            font-size: 1.1rem;
        }

        .hero-text h1 {
            font-size: 1.6rem;
        }

        .btn-explore,
        .btn-view-all {
            padding: 10px 20px;
            font-size: 1rem;
        }

        .hero-text p {
            font-size: 0.95rem;
        }

        .card-img-top {
            height: 180px;
        }

        .footer-title {
            font-size: 1.2rem;
        }

        .social-icons {
            justify-content: flex-start;
        }

        .social-icons a {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }

        .form-control {
            font-size: 0.9rem;
        }

        .btn-outline-light {
            padding: 0.4rem 0.75rem;
            font-size: 0.85rem;
        }
    }
    </style>
</head>

<body>
    <a id="top" name="top"></a>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-mountain"></i> Galeri Alam
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section"
        style="background-image: url('img/<?= isset($data['gambar']) ? $data['gambar'] : 'gambar alam4.jpeg'; ?>');">
        <div class="hero-text container px-3">
            <h1 class="display-3 fw-bold"><?= $data['judul']; ?></h1>
            <p class="lead"><?= nl2br($data['isi']); ?></p>
            <a href="#galeri" class="btn btn-explore">
                Explore Gallery <i class="fas fa-arrow-down"></i>
            </a>
        </div>
    </div>

    <!-- Gallery Section -->
    <section id="galeri" class="galeri-section">
        <div class="container">
            <div class="section-title">
                <h2>Galeri Terbaru</h2>
                <p class="text-muted">Koleksi terbaik pemandangan alam menakjubkan</p>
            </div>
            <div class="row g-4">
                <?php while ($g = $galeri->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card zoom-hover">
                        <a href="img/<?= $g['gambar']; ?>" data-lightbox="gallery" data-title="<?= $g['judul']; ?>">
                            <img src="img/<?= $g['gambar']; ?>" class="card-img-top" alt="<?= $g['judul']; ?>">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title"><?= $g['judul']; ?></h5>
                            <a href="img/<?= $g['gambar']; ?>" download="<?= $g['judul']; ?>" class="download-btn"
                                title="Download Gambar">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-5">
                <a href="gallery.php" class="btn btn-view-all">
                    <i class="fas fa-images me-2"></i> Lihat Semua Galeri
                </a>
            </div>
        </div>
    </section>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Judul Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" alt="" id="modalImage" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="#" class="btn btn-download-full" id="downloadFull">
                        <i class="fas fa-download me-2"></i> Download
                    </a>
                </div>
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
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p class="mb-0">&copy; <?= date('Y'); ?> Galeri Alam. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute("href")).scrollIntoView({
                behavior: "smooth"
            });
        });
    });

    // Lightbox configuration
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true,
        'albumLabel': 'Gambar %1 dari %2',
        'disableScrolling': true,
        'fadeDuration': 300
    });

    // Modal for image zoom and download
    const imageModal = document.getElementById('imageModal');
    if (imageModal) {
        imageModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const imgSrc = button.getAttribute('href') || button.getAttribute('data-img');
            const title = button.getAttribute('data-title') || button.getAttribute('title');

            document.getElementById('modalImage').src = imgSrc;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('downloadFull').href = imgSrc;
            document.getElementById('downloadFull').download = title || 'gambar';
        });
    }

    // Enhanced scroll to top on load
    document.addEventListener('DOMContentLoaded', function() {
        // Scroll langsung ke atas tanpa animasi
        window.scrollTo({
            top: 0,
            behavior: 'instant'
        });

        // Handle form submission
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function() {
                // Scroll ke atas sebelum submit
                window.scrollTo({
                    top: 0,
                    behavior: 'instant'
                });
            });
        }
    });

    // Pastikan halaman tetap di atas saat refresh
    window.onbeforeunload = function() {
        window.scrollTo(0, 0);
    };
    </script>
</body>

</html>
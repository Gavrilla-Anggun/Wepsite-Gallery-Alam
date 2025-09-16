<?php
include "koneksi.php";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subscribe'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Simpan ke database
        $stmt = $koneksi->prepare("INSERT INTO newsletter (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        
        if ($stmt->execute()) {
            header("Location: about.php#top");
            exit();
        } else {
            $error = "Gagal menyimpan email";
        }
    } else {
        $error = "Email tidak valid";
    }
}

$result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'about'");
$data = $result->fetch_assoc();
$about_image = !empty($data['gambar']) ? 'img/' . $data['gambar'] : 'img/Alam2.jpg';

// Ambil data kontak dari halaman 'contact'
$contact_result = $koneksi->query("SELECT email, instagram, facebook, X FROM halaman_static WHERE halaman = 'contact' LIMIT 1");
$contact_data = $contact_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title><?= $data['judul']; ?> - Galeri Alam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
    }

    html {
        scroll-behavior: auto !important;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        scroll-behavior: smooth;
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
        padding: 20px 0;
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

    /* Hero Section */
    .about-hero {
        min-height: calc(50vh - 80px);
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/about-bg.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        padding-top: 80px;
    }

    /* About Content */
    .about-section {
        padding: 5rem 0;
    }

    .about-img-container {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 20px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .about-img {
        width: 100%;
        height: auto;
        transition: transform 0.5s ease;
    }

    .about-img-container:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 40px rgba(0, 0, 0, 0.15);
    }

    .about-img-container:hover .about-img {
        transform: scale(1.05);
    }

    .about-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #555;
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

    /* Values Section */
    .values-section {
        padding: 5rem 0;
    }

    .value-card {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
        text-align: center;
    }

    .value-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .value-icon {
        font-size: 2.5rem;
        color: var(--secondary-color);
        margin-bottom: 1.5rem;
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
        .about-hero h1 {
            font-size: 2.8rem;
        }

        .offcanvas.offcanvas-end {
            height: 100vh !important;
            overflow-y: auto;
        }

    }

    @media (max-width: 768px) {
        .about-hero {
            background-attachment: scroll;
            min-height: 40vh;
            padding-top: 100px;
        }

        .about-hero h1 {
            font-size: 2.2rem;
        }

        .about-text {
            font-size: 1rem;
        }

        .about-section,
        .team-section,
        .values-section {
            padding: 3rem 0;
        }

        .footer-section {
            text-align: center;
        }

        .footer-title::after {
            left: 0;
            transform: 0;
        }

        .footer-nav {
            display: inline-block;
            text-align: left;
        }
    }

    @media (max-width: 576px) {
        .about-hero h1 {
            font-size: 1.8rem;
        }

        .btn-explore,
        .btn-view-all {
            padding: 10px 20px;
            font-size: 1rem;
        }

        .about-text {
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .section-title h2 {
            font-size: 1.5rem;
        }

        .value-card {
            padding: 1.5rem;
        }

        .social-icons {
            justify-content: flex-start;
        }

        .social-icons a {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }
    }
    </style>
</head>

<body>
    <a id="top" name="top"></a>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-mountain"></i> Galeri Alam
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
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
    <div class="about-hero">
        <div class="container">
            <h1 class="display-3 fw-bold"><?= $data['judul']; ?></h1>
            <p class="lead">Mengetahui lebih dalam tentang visi dan misi kami</p>
        </div>
    </div>

    <!-- About Content -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <div class="about-img-container">
                        <img src="<?= $about_image ?>" alt="Tentang Kami" class="about-img">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="about-text">
                        <?= nl2br($data['isi']); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-title">
                <h2>Nilai Kami</h2>
                <p class="text-muted">Prinsip yang kami pegang teguh</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-camera-retro"></i>
                        </div>
                        <h3>Kualitas</h3>
                        <p>Kami hanya menyajikan foto dengan kualitas terbaik yang diambil dengan peralatan profesional
                            dan diproses dengan standar tinggi.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Konservasi</h3>
                        <p>Kami mendukung pelestarian alam dan berkomitmen untuk meningkatkan kesadaran akan pentingnya
                            menjaga lingkungan.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Komunitas</h3>
                        <p>Kami membangun komunitas yang kuat bagi para pecinta alam dan fotografi untuk saling berbagi
                            pengetahuan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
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

    // Scroll to top on load
    document.addEventListener('DOMContentLoaded', function() {
        window.scrollTo({
            top: 0,
            behavior: 'instant'
        });

        // Handle form submission
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'instant'
                });
            });
        }
    });

    // Ensure page stays at top on refresh
    window.onbeforeunload = function() {
        window.scrollTo(0, 0);
    };
    </script>
</body>

</html>
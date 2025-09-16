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
            header("Location: gallery.php#top");
            exit();
        } else {
            $error = "Gagal menyimpan email";
        }
    } else {
        $error = "Email tidak valid";
    }
}

$galeri = $koneksi->query("SELECT * FROM gallery ORDER BY id DESC");
$result = $koneksi->query("SELECT * FROM halaman_static WHERE halaman = 'gallery'");
$data = $result->fetch_assoc();

// Ambil data kontak dari halaman 'contact'
$contact_result = $koneksi->query("SELECT email, instagram, facebook, X FROM halaman_static WHERE halaman = 'contact' LIMIT 1");
$contact_data = $contact_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Galeri Alam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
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
    .gallery-hero {
        min-height: calc(50vh - 80px);
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/gallery-hero.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-bottom: 3rem;
    }

    /* Gallery Section */
    .gallery-section {
        padding: 3rem 0;
    }

    /* Masonry Grid */
    .masonry-grid {
        column-count: 3;
        column-gap: 1.5rem;
        padding: 0 1rem;
        break-inside: avoid;
    }

    .masonry-item {
        break-inside: avoid;
        margin-bottom: 1.5rem;
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        transition: all 0.3s ease;
        display: block;
    }

    .masonry-item.hidden {
        display: none !important;
    }

    .masonry-item img {
        width: 100%;
        height: auto;
        transition: transform 0.5s ease;
    }

    .masonry-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .masonry-item:hover img {
        transform: scale(1.05);
    }

    .masonry-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
        color: white;
        padding: 1rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .masonry-item:hover .masonry-caption {
        opacity: 1;
    }

    /* Download Button */
    .download-btn {
        position: absolute;
        top: 15px;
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
        z-index: 10;
    }

    .masonry-item:hover .download-btn {
        opacity: 1;
        transform: translateY(0);
    }

    .download-btn:hover {
        background: var(--secondary-color);
        color: white;
        transform: translateY(0) scale(1.1);
    }

    /* Filter Buttons */
    .filter-buttons {
        margin-bottom: 2rem;
        text-align: center;
    }

    .filter-btn {
        background: none;
        border: 2px solid var(--secondary-color);
        color: var(--secondary-color);
        padding: 8px 20px;
        margin: 0 5px;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: var(--secondary-color);
        color: white;
    }

    .lb-nav a.lb-prev,
    .lb-nav a.lb-next {
        z-index: 9999;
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

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .masonry-grid {
            column-count: 2;
        }

        .gallery-hero h1 {
            font-size: 2.8rem;
        }
    }

    @media (max-width: 768px) {
        .masonry-grid {
            column-count: 1;
        }

        .gallery-hero {
            background-attachment: scroll;
            min-height: 55vh;
        }

        .gallery-hero h1 {
            font-size: 2.2rem;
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

        .gallery-hero h1 {
            font-size: 1.8rem;
        }

        .filter-btn {
            margin-bottom: 10px;
            display: inline-block;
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
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Hero Section -->
    <div class="gallery-hero">
        <div class="container">
            <h1 class="display-3 fw-bold"><?= $data['judul']; ?></h1>
            <p class="lead"><?= nl2br($data['isi']); ?></p>
        </div>
    </div>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <!-- Filter Buttons -->
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="gunung">Gunung</button>
                <button class="filter-btn" data-filter="pantai">Pantai</button>
                <button class="filter-btn" data-filter="hutan">Hutan</button>
                <button class="filter-btn" data-filter="sungai">Sungai</button>
            </div>

            <!-- Masonry Grid Gallery -->
            <div class="masonry-grid">
                <?php while ($g = $galeri->fetch_assoc()): 
                // Normalisasi kategori
                $category = 'all';
                if (isset($g['kategori'])) {
                    $categories = explode(' ', trim($g['kategori']));
                    $category = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $categories[0]));
                }
                
                $imagePath = 'img/' . $g['gambar'];
                if (!file_exists($imagePath)) continue; // Skip gambar yang tidak ada
                ?>
                <div class="masonry-item" data-category="<?= $category ?>" data-aos="fade-up">
                    <a href="<?= $imagePath ?>" data-lightbox="gallery-<?= $category ?>"
                        data-title="<?= $g['judul']; ?>">
                        <img src="<?= $imagePath ?>" alt="<?= $g['judul']; ?>">
                        <div class="masonry-caption">
                            <h5><?= $g['judul']; ?></h5>
                            <?php if(isset($g['kategori'])): ?>
                            <span class="badge bg-secondary"><?= $g['kategori']; ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                    <a href="<?= $imagePath ?>" download="<?= $g['judul']; ?>" class="download-btn"
                        title="Download Gambar">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
                <?php endwhile; ?>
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
                    </form>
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

    // Gallery Filter
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            const items = document.querySelectorAll('.masonry-item');

            items.forEach(item => {
                if (filter === 'all') {
                    item.style.display = 'block';
                } else {
                    const itemCategory = item.getAttribute('data-category').toLowerCase();
                    if (itemCategory === filter.toLowerCase()) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });

            // Re-init lightbox setelah filtering
            lightbox.refresh();
        });
    });

    // Lightbox configuration
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true,
        'albumLabel': 'Gambar %1 dari %2',
        'disableScrolling': true,
        'fadeDuration': 300,
        'alwaysShowNavOnTouchDevices': true,
        'filter': ':visible' // Hanya tampilkan gambar yang visible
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
    </script>
</body>

</html>
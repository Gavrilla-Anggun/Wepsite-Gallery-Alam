<?php
include "../koneksi.php";

// Ambil semua pesan dari tabel
$result = $koneksi->query("SELECT * FROM pesan ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pesan Masuk - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --light-bg: #f8f9fa;
        --dark-color: #2b2d42;
        --danger-color: #f72585;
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

    .message-item {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border-left: 4px solid var(--primary-color);
        transition: all 0.3s ease;
    }

    .message-item:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .message-user-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .message-user {
        font-weight: 600;
        color: var(--dark-color);
        font-size: 1.05rem;
    }

    .message-email {
        color: var(--primary-color);
        font-size: 0.85rem;
        font-style: italic;
    }

    .message-time {
        color: #6c757d;
        font-size: 0.8rem;
        white-space: nowrap;
        margin-left: 10px;
    }

    .message-content {
        color: #495057;
        line-height: 1.7;
        white-space: pre-line;
        margin: 15px 0;
        padding: 10px 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }

    .message-actions {
        text-align: right;
        margin-top: 15px;
    }

    .delete-btn {
        color: var(--danger-color);
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.85rem;
        padding: 5px 10px;
        border-radius: 4px;
        transition: all 0.2s;
    }

    .delete-btn:hover {
        background-color: rgba(231, 57, 70, 0.1);
    }

    /* Untuk pesan yang belum dibaca */
    .message-item.unread {
        background-color: rgba(67, 97, 238, 0.05);
        border-left: 4px solid var(--danger-color);
    }

    /* Responsif */
    @media (max-width: 768px) {
        .message-header {
            flex-direction: column;
            gap: 8px;
        }

        .message-time {
            margin-left: 0;
            align-self: flex-end;
        }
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
                        <i class="bi bi-envelope-fill text-primary me-2"></i>
                        Pesan Masuk
                    </h2>
                    <p class="text-muted mb-0">Kelima pesan yang diterima dari pengunjung</p>
                </div>
                <div>
                    <a href="index.php" class="btn btn-outline-secondary back-btn">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages List -->
        <?php if ($result->num_rows > 0): ?>
        <div class="messages-list">
            <?php while($row = $result->fetch_assoc()): 
                $isUnread = empty($row['dibaca']); // Assuming you have a 'dibaca' field
            ?>
            <div class="message-card <?= $isUnread ? 'unread' : '' ?>">
                <div class="message-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><?= htmlspecialchars($row['nama']) ?></h5>
                        <div class="message-meta mt-1">
                            <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="message-email">
                                <i class="bi bi-envelope me-1"></i>
                                <?= htmlspecialchars($row['email']) ?>
                            </a>
                        </div>
                    </div>
                    <div class="message-time">
                        <i class="bi bi-clock-history me-1"></i>
                        <?= date('d M Y H:i', strtotime($row['tanggal'])) ?>
                    </div>
                </div>
                <div class="message-body">
                    <div class="mb-3">
                        <p><?= nl2br(htmlspecialchars($row['pesan'])) ?></p>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="hapus-pesan.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-custom-danger"
                            onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                            <i class="bi bi-trash me-1"></i> Hapus Pesan
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi bi-envelope-open"></i>
            </div>
            <h4 class="mb-3">Tidak Ada Pesan</h4>
            <p class="text-muted mb-4">Belum ada pesan yang diterima dari pengunjung</p>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Add animation to message cards
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.message-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s ease ' + (index * 0.1) + 's';

            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
    });
    </script>
</body>

</html>
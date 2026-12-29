<?php
    session_start();

    include 'config.php';

    $is_logged_in = isset($_SESSION['user_id']);
    $username = '';

    if ($is_logged_in) {
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT Username FROM user WHERE UserID = '$user_id'";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $username = $user['Username'];
        }
    }

    // Ambil thread dari database
    $threads = [];
    if ($conn) {
        $thread_query = "SELECT ft.*, 
                        CASE 
                            WHEN ft.CreatedByAdmin = 1 AND a.Name IS NOT NULL THEN a.Name
                            WHEN ft.UserID IS NOT NULL AND u.Username IS NOT NULL THEN u.Username
                            ELSE 'Anonim'
                        END as AuthorName,
                        ft.CreatedByAdmin as IsAdminPost,
                        ft.IsSticky
                        FROM forumthread ft
                        LEFT JOIN admin a ON ft.AdminID = a.AdminID
                        LEFT JOIN user u ON ft.UserID = u.UserID
                        ORDER BY ft.IsSticky DESC, ft.ForumDate DESC
                        LIMIT 10";
        
        $thread_result = mysqli_query($conn, $thread_query);
        if ($thread_result && mysqli_num_rows($thread_result) > 0) {
            while ($row = mysqli_fetch_assoc($thread_result)) {
                $threads[] = $row;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Komunitas - MindCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        footer {
            background: rgba(219, 235, 251, 1) !important;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-brain"></i> MindCare</div>
        <nav>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="edukasi.php">Edukasi</a></li>
                <li><a href="tes.php">Tes Mandiri</a></li>
                <li><a href="konseling.php">Konseling</a></li>
                <li><a href="forum.php" class="active">Forum</a></li>
            </ul>
        </nav>

        <?php if ($is_logged_in): ?>
            <div class="user-box">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($username, 0, 1)); ?>
                    </div>
                    <div class="user-name">
                        <?php echo htmlspecialchars($username); ?>
                    </div>
                </div>
                <a href="logout.php" class="btn-logout" onclick="return confirmLogout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        <?php else: ?>
            <a href="login.php" class="btn-masuk">Masuk</a>
        <?php endif; ?>
    </header>

    <main>
        <div class="container">
            <div class="card mb-20">
                <h2>Forum Komunitas MindCare</h2>
                <p style="color: #666;">Ruang aman untuk berbagi cerita. Tetap sopan dan saling mendukung.</p>
                
                <?php if (!$is_logged_in): ?>
                    <div class="notification warning mt-20">
                        <i class="fas fa-info-circle"></i> Silakan login untuk mulai berbagi cerita atau memberikan dukungan.
                    </div>
                    <div class="text-center mt-20">
                        <a href="login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Login Disini
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center mt-20">
                        <a href="forum_thread.php" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Buat Thread Baru
                        </a>
                        <a href="forum_thread.php" class="btn btn-outline">
                            <i class="fas fa-list"></i> Lihat Semua Thread
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <h3>Thread Terbaru</h3>
            
            <?php if (count($threads) > 0): ?>
                <?php foreach ($threads as $thread): ?>
                <div class="card post-card">
                    <div class="post-header">
                        <div class="post-avatar" style="background: <?php echo $thread['IsAdminPost'] ? '#4CAF50' : '#4a6fa5'; ?>;">
                            <?php echo strtoupper(substr($thread['AuthorName'], 0, 1)); ?>
                        </div>
                        <div class="post-author">
                            <strong>
                                <?php echo htmlspecialchars($thread['AuthorName']); ?>
                                <?php if ($thread['IsAdminPost']): ?>
                                    <span class="status-badge" style="background: #4CAF50; color: white; font-size: 10px;">Admin</span>
                                <?php endif; ?>
                                <?php if ($thread['IsSticky']): ?>
                                    <span class="status-badge" style="background: #FF9800; color: white; font-size: 10px;">Sticky</span>
                                <?php endif; ?>
                            </strong>
                            <span>• <?php echo date('d M Y, H:i', strtotime($thread['ForumDate'])); ?></span>
                        </div>
                    </div>
                    
                    <h4 style="margin: 10px 0;"><?php echo htmlspecialchars($thread['ThreadTitle']); ?></h4>
                    
                    <div class="post-content">
                        <?php 
                        $content = htmlspecialchars($thread['ThreadContent']);
                        if (strlen($content) > 200) {
                            echo substr($content, 0, 200) . '...';
                        } else {
                            echo $content;
                        }
                        ?>
                    </div>
                    
                    <div class="post-actions">
                        <span><i class="far fa-heart"></i> 0 Dukungan</span>
                        <span><i class="far fa-comment"></i> 0 Komentar</span>
                        <a href="forum_thread.php#thread-<?php echo $thread['ThreadID']; ?>" style="margin-left: auto; color: #4a6fa5;">
                            Baca selengkapnya →
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card text-center" style="padding: 40px;">
                    <i class="fas fa-comments" style="font-size: 48px; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>Belum ada thread</h3>
                    <p style="color: #666;">Jadilah yang pertama berbagi cerita!</p>
                    <?php if ($is_logged_in): ?>
                        <a href="forum_thread.php" class="btn btn-primary mt-20">
                            <i class="fas fa-plus-circle"></i> Buat Thread Pertama
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="logo footer-logo"><i class="fas fa-brain"></i> MindCare</div>
            <div class="copyright">© 2025 Kelompok 3. All Rights Reserved.</div>
        </div>
    </footer>

    <div class="sos-btn">
        <i class="fas fa-phone-alt"></i> SOS / Darurat
    </div>

    <script>
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Di semua halaman ganti
            const sosBtn = document.querySelector('.sos-btn');
            if (sosBtn) {
                sosBtn.addEventListener('click', function() {
                    // Buka halaman SOS dalam popup atau tab baru
                    const width = 600;
                    const height = 700;
                    const left = (screen.width - width) / 2;
                    const top = (screen.height - height) / 2;
                    
                    window.open('sos_emergency.php', 'SOS Emergency', 
                            `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`);
                });
            }
            
            // Like button functionality
            const likeButtons = document.querySelectorAll('.fa-heart');
            likeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.classList.contains('far')) {
                        this.classList.remove('far');
                        this.classList.add('fas');
                        this.style.color = '#ef5350';
                        
                        // Update count
                        const parent = this.parentElement;
                        const currentText = parent.textContent;
                        const count = parseInt(currentText.match(/\d+/)) || 0;
                        parent.innerHTML = '<i class="fas fa-heart" style="color: #ef5350;"></i> ' + (count + 1) + ' Dukungan';
                    }
                });
            });
        });
    </script>
</body>
</html>
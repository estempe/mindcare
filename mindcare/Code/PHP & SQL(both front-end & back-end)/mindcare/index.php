<?php
    session_start();

    $logout_message = '';
    if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
        $logout_message = 'Anda telah berhasil logout.';
    }

    $is_logged_in = isset($_SESSION['user_id']);
    $username = '';

    if ($is_logged_in) {
        include 'config.php';
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT Username FROM user WHERE UserID = '$user_id'";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $username = $user['Username'];
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindCare - Home</title>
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
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="edukasi.php">Edukasi</a></li>
                <li><a href="tes.php">Tes Mandiri</a></li>
                <li><a href="konseling.php">Konseling</a></li>
                <li><a href="forum.php">Forum</a></li>
            </ul>
        </nav>
        
        <div class="user-box">
            <?php if ($is_logged_in && !empty($username)): ?>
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
            <?php else: ?>
                <a href="login.php" class="btn-masuk">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </a>
                <a href="register.php" style="color: #666; text-decoration: none;">
                    Daftar
                </a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <?php if ($logout_message): ?>
            <div class="container">
                <div class="notification success" style="margin: 20px auto; max-width: 800px;">
                    <i class="fas fa-check-circle"></i> <?php echo $logout_message; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($is_logged_in && !empty($username)): ?>
        <div class="container">
            <div class="card" style="background: linear-gradient(135deg, #4a6fa5 0%, #2c3e50 100%); color: white; text-align: center;">
                <h2>Selamat Datang Kembali, <?php echo htmlspecialchars($username); ?>!</h2>
                <p>Senang bertemu Anda lagi. Mari jaga kesehatan mental bersama-sama.</p>
            </div>
        </div>
        <?php endif; ?>
        
        <section class="hero">
            <div class="container">
                <h1>Kesehatan Mentalmu adalah Prioritas</h1>
                <p>MindCare hadir sebagai teman yang bisa diandalkan. Temukan dukungan, edukasi, dan konsultasi profesional di satu tempat yang aman.</p>
                <div class="hero-buttons">
                    <a href="tes.php" class="btn btn-primary"><i class="fas fa-clipboard-check"></i> Cek Kondisi Mentalmu</a>
                    <a href="konseling.php" class="btn btn-outline"><i class="fas fa-comments"></i> Konseling Sekarang</a>
                </div>
            </div>
        </section>

        <section class="container">
            <h2 class="features-title">Fitur Unggulan</h2>
            <div class="features-grid">
                <a href="edukasi.php" class="card" style="display: block; color: inherit; text-decoration: none;">
                    <div class="card-icon"><i class="fas fa-book-open"></i></div>
                    <h3>Artikel Edukasi</h3>
                    <p style="font-size: 14px; color: #666;">Pelajari cara mengelola stres dan emosi lewat artikel yang mudah dipahami.</p>
                </a>

                <a href="konseling.php" class="card" style="display: block; color: inherit; text-decoration: none;">
                    <div class="card-icon"><i class="fas fa-headset"></i></div>
                    <h3>Konseling Online</h3>
                    <p style="font-size: 14px; color: #666;">Terhubung dengan psikolog atau psikiater profesional melalui chat atau video call.</p>
                </a>

                <a href="forum.php" class="card" style="display: block; color: inherit; text-decoration: none;">
                    <div class="card-icon"><i class="fas fa-users"></i></div>
                    <h3>Komunitas Aman</h3>
                    <p style="font-size: 14px; color: #666;">Berbagi cerita di forum anonim yang suportif dan tidak menghakimi.</p>
                </a>
            </div>
        </section>

        <div class="container">
            <div class="sdg-banner">
                <h3>Mendukung SDGs Nomor 3</h3>
                <p>Good Health and Well-Being. Kami berkomitmen meningkatkan akses layanan kesehatan jiwa di Indonesia.</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="logo footer-logo"><i class="fas fa-brain"></i> MindCare</div>
                <p class= "desk">MindCare adalah platform kesehatan mental yang didedikasikan untuk membantu masyarakat Indonesia.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
            </div>
            <div class="copyright">© 2025 Kelompok 3 LB80 - Business Information Technology | School of Information System. All Rights Reserved.</div>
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
            const logoutNotification = document.querySelector('.notification');
            if (logoutNotification) {
                setTimeout(function() {
                    logoutNotification.style.display = 'none';
                }, 5000);
            }
            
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
        });
    </script>
</body>
</html>
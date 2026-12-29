<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php'; 

$user_id = $_SESSION['user_id'];
$sql = "SELECT Username FROM user WHERE UserID = '$user_id'";
$result = mysqli_query($conn, $sql);
$username = 'User';

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $username = $user['Username'];
}

$articles = [];
$article_query = "SELECT * FROM article ORDER BY ArticleDate DESC";
$article_result = mysqli_query($conn, $article_query);

if ($article_result && mysqli_num_rows($article_result) > 0) {
    while ($row = mysqli_fetch_assoc($article_result)) {
        $articles[] = $row;
    }
}

// kalau gak ada artikel, tampilkan default
$default_articles = [
    ['title' => 'Mengatasi Stres Akademik', 'category' => 'Mahasiswa', 'image' => 'assets/mengatasi_stress_akademik.jpg', 'desc' => 'Tips jitu mengatur waktu dan emosi saat menghadapi tugas kuliah.'],
    ['title' => 'Menjaga Pola Tidur Sehat', 'category' => 'Remaja', 'image' => 'assets/menjaga_pola_tidur_sehat.jpg', 'desc' => 'Kenapa begadang itu buruk bagi kesehatan mental?'],
    ['title' => 'Membangun Hubungan Positif', 'category' => 'Umum', 'image' => 'assets/membangun_hubungan_positif.jpg', 'desc' => 'Cara menciptakan lingkungan pertemanan yang saling mendukung.'],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi - MindCare</title>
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
                <li><a href="edukasi.php" class="active">Edukasi</a></li>
                <li><a href="tes.php">Tes Mandiri</a></li>
                <li><a href="konseling.php">Konseling</a></li>
                <li><a href="forum.php">Forum</a></li>
            </ul>
        </nav>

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
    </header>

    <main>
        <div class="container">
            <h2>Artikel Edukasi</h2>
            
            <div class="tabs">
                <button class="tab-btn active" data-filter="semua">Semua</button>
                <button class="tab-btn" data-filter="mahasiswa">Mahasiswa</button>
                <button class="tab-btn" data-filter="remaja">Remaja</button>
                <button class="tab-btn" data-filter="umum">Umum</button>
            </div>

            <div class="features-grid" id="articlesGrid">
                <?php if (count($articles) > 0): ?>
                    <?php foreach ($articles as $article): ?>
                    <?php
                        // Cek apakah ImageURL kosong
                        $image_url = !empty($article['ImageURL']) ? $article['ImageURL'] : 'assets/default-article.jpg';
                    ?>
                    <div class="card article-card" data-category="<?php echo strtolower($article['Category']); ?>">
                        <img src="<?php echo htmlspecialchars($image_url); ?>" 
                             alt="<?php echo htmlspecialchars($article['Title']); ?>" 
                             class="article-img">
                        <span class="status-badge <?php echo 'badge-' . strtolower($article['Category']); ?>">
                            <?php echo htmlspecialchars($article['Category']); ?>
                        </span>
                        <h3><?php echo htmlspecialchars($article['Title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($article['Content'], 0, 100) . '...'); ?></p>
                        <a href="article_detail.php?id=<?php echo $article['ArticleID']; ?>" class="read-more">
                            Baca Selengkapnya →
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($default_articles as $article): ?>
                    <div class="card article-card" data-category="<?php echo strtolower($article['category']); ?>">
                        <img src="<?php echo htmlspecialchars($article['image'] ?? 'assets/default-article.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($article['title']); ?>" 
                             class="article-img">
                        <span class="status-badge <?php echo 'badge-' . strtolower($article['category']); ?>">
                            <?php echo htmlspecialchars($article['category']); ?>
                        </span>
                        <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                        <p><?php echo htmlspecialchars($article['desc']); ?></p>
                        <a href="#" class="read-more">Baca Selengkapnya →</a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="logo footer-logo"><i class="fas fa-brain"></i> MindCare</div>
            <div class="copyright">© 2025 Kelompok 3. All Rights Reserved.</div>
        </div>
    </footer>

    <div class="sos-btn"><i class="fas fa-phone-alt"></i> SOS / Darurat</div>

    <script>
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const articles = document.querySelectorAll('.article-card');
            
            function runFilter(category) {
                tabButtons.forEach(btn => {
                    if(btn.getAttribute('data-filter') === category) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });
                
                articles.forEach(card => {
                    const cardCat = card.getAttribute('data-category');
                    
                    if (category === 'semua') {
                        card.style.display = 'block';
                    } else {
                        if (cardCat === category) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });
            }
            
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    runFilter(this.getAttribute('data-filter'));
                });
            });
            
            runFilter('semua');
            
            // untuk di semua halaman ganti
            const sosBtn = document.querySelector('.sos-btn');
            if (sosBtn) {
                sosBtn.addEventListener('click', function() {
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
<?php
// article_detail.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

$article_id = $_GET['id'] ?? '';
$article = null;

if ($article_id) {
    $query = "SELECT * FROM article WHERE ArticleID = '$article_id'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
         $article = mysqli_fetch_assoc($result); 
        $article['image'] = $article['ImageURL'] ?? 'assets/default-article.jpg';
    }
}

// Jika artikel tidak ditemukan, redirect ke edukasi.php
if (!$article) {
    header("Location: edukasi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['Title']); ?> - MindCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .article-detail {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .article-header {
            margin-bottom: 30px;
        }
        
        .article-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .article-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .article-category {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 500;
            color: white;
        }
        
        .article-date {
            color: #666;
            font-size: 14px;
        }
        
        .article-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .article-content {
            line-height: 1.8;
            color: #333;
            font-size: 16px;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #4a6fa5;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 30px;
            transition: background 0.3s;
        }
        
        .back-button:hover {
            background: #3a5a8a;
        }
        footer {
            background: rgba(62, 74, 86, 1) !important;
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
                <li><a href="forum.php">Forum</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Apakah Anda yakin ingin logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </header>

    <main>
        <div class="container article-detail">
            <?php if ($article): ?>
                <div class="article-header">
                    <h1><?php echo htmlspecialchars($article['Title']); ?></h1>
                    <div class="article-meta">
                        <span class="article-category" style="background: 
                            <?php echo $article['Category'] === 'Mahasiswa' ? 'orange' : 
                                   ($article['Category'] === 'Remaja' ? 'skyblue' : '#388e3c'); ?>">
                            <?php echo htmlspecialchars($article['Category']); ?>
                        </span>
                        <span class="article-date">
                            <i class="far fa-calendar"></i>
                            <?php echo date('d F Y', strtotime($article['ArticleDate'])); ?>
                        </span>
                    </div>
                </div>
                
                <img src="<?php echo htmlspecialchars($article['image']); ?>" 
                     alt="<?php echo htmlspecialchars($article['Title']); ?>" 
                     class="article-image">
                
                <div class="article-content">
                    <?php echo nl2br(htmlspecialchars($article['Content'])); ?>
                </div>
                
                <a href="edukasi.php" class="back-button">
                    <i class="fas fa-arrow-left"></i> Kembali ke Artikel
                </a>
            <?php else: ?>
                <div style="text-align: center; padding: 50px 20px;">
                    <h2>Artikel tidak ditemukan</h2>
                    <p>Artikel yang Anda cari tidak tersedia atau telah dihapus.</p>
                    <a href="edukasi.php" class="back-button">
                        <i class="fas fa-arrow-left"></i> Kembali ke Artikel
                    </a>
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

    <div class="sos-btn"><i class="fas fa-phone-alt"></i> SOS / Darurat</div>

    <script>
        const sosBtn = document.querySelector('.sos-btn');
        if (sosBtn) {
            sosBtn.addEventListener('click', function() {
                alert('Kontak Darurat:\n\n🚑 Ambulance: 119\n🏥 Hotline Kemenkes: 119 ext 8\n💙 Lembaga Pencegahan Bunuh Diri: 119');
            });
        }
    </script>
</body>
</html>
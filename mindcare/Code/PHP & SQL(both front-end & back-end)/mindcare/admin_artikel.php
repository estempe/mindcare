<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

$adminId = $_SESSION['admin_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url'] ?? '');
    
    if (empty($title) || empty($category) || empty($content)) {
        $error = "Judul, kategori, dan konten harus diisi!";
    } else {
        $last_article = mysqli_query($conn, "SELECT MAX(ArticleID) as max_id FROM article");
        $row = mysqli_fetch_assoc($last_article);
        $last_id = $row['max_id'];
        
        if ($last_id) {
            $num = intval(substr($last_id, 3));
            $new_num = $num + 1;
            $article_id = 'ART' . str_pad($new_num, 3, '0', STR_PAD_LEFT);
        } else {
            $article_id = 'ART001';
        }
        
        $insert_sql = "INSERT INTO article (ArticleID, AdminID, Title, Category, Content, ImageURL) 
                      VALUES ('$article_id', '$adminId', '$title', '$category', '$content', '$image_url')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $success = "Artikel berhasil diterbitkan!";
            $_POST = array(); 
        } else {
            $error = "Gagal menyimpan artikel: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Artikel - Admin MindCare</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Segoe UI', sans-serif;
            background-color: #f0f3faff;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background-color: #052a54ff; 
            color: white;
            position: fixed;
            height: 100%;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            padding: 25px 20px;
            font-size: 1.4rem;
            font-weight: bold;
            background-color: #052a54ff; 
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo:before {
            content: "🧠"; 
            font-size: 1.5rem;
            margin-right: 10px;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }
        
        .sidebar-menu li {
            margin: 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.15);
            border-left-color: #C8E6C9; 
            color: white;
            font-weight: bold;
        }
        
        .sidebar-menu a:before {
            content: "";
            display: inline-block;
            margin-right: 12px;
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-menu li:nth-child(1) a:before { content: "📊"; } 
        .sidebar-menu li:nth-child(2) a:before { content: "🚑"; } 
        .sidebar-menu li:nth-child(3) a:before { content: "📝"; } 
        .sidebar-menu li:nth-child(4) a:before { content: "🗓️"; } 
        .sidebar-menu li:nth-child(5) a:before { content: "💬"; } 
        .sidebar-menu li:nth-child(6) a:before { content: "👤"; } 
        .sidebar-menu li:nth-child(7) a:before { content: "🚪"; } 
        
        .sidebar-menu li:nth-child(7) a {
            margin-top: 30px;
            color: #FFCDD2; /* Merah muda untuk logout */
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .admin-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
        }
        
        .admin-header {
            background-color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.08);
            border-left: 5px solid #2c345c;

        }
        
        .admin-header h2 {
            color: #1f2543ff;
            font-size: 1.8rem;
        }
        
        .notification {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .notification.success {
            background-color: #E8F5E9;
            color: #2E7D32;
            border-left: 4px solid #4CAF50;
        }
        
        .notification.error {
            background-color: #FFEBEE;
            color: #C62828;
            border-left: 4px solid #F44336;
        }
        
        .notification:before {
            font-size: 1.3rem;
            margin-right: 12px;
        }
        
        .notification.success:before {
            content: "✅ ";
        }
        
        .notification.error:before {
            content: "⚠️ ";
        }
        
        .admin-form-card {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #E0F2E1;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1f2543ff;
            font-size: 1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e1eaf9ff;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #e1eaf9ff;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #1f2543ff;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
            background-color: white;
        }
        
        select.form-control {
            appearance: none;
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
        }
        
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
            line-height: 1.5;
        }
        
        button[type="submit"] {
            background-color: #1f2543ff;
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        button[type="submit"]:before {
            font-size: 1.2rem;
        }
        
        button[type="submit"]:hover {
            background-color: #2c345cff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 84, 125, 0.3);
        }
        
        button[type="submit"]:active {
            transform: translateY(0);
        }
        
        .card {
            background-color: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #E0F2E1;
        }
        
        .mt-20 {
            margin-top: 20px;
        }
        
        .card h3 {
            color: #1f2543ff;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e1eaf9ff;
            font-size: 1.4rem;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .admin-table thead {
            background-color: #e1eaf9ff;
        }
        
        .admin-table th {
            padding: 16px 15px;
            text-align: left;
            font-weight: 600;
            color: #1f2543ff;
            border-bottom: 2px solid #91baffff;
        }
        
        .admin-table td {
            padding: 15px;
            border-bottom: 1px solid #e1eaf9ff;
        }
        
        .admin-table tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .admin-table tbody tr:hover {
            background-color: #e1eaf9ff;
        }
        
        .card p {
            text-align: center;
            padding: 30px 20px;
            color: #78909C;
            font-size: 1.1rem;
        }
        
        .card p:before {
            content: "📰";
            font-size: 2.5rem;
            display: block;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        @media (max-width: 1024px) {
            .sidebar {
                width: 220px;
            }
            
            .admin-content {
                margin-left: 220px;
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                margin-bottom: 20px;
            }
            
            .admin-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                padding: 10px;
            }
            
            .sidebar-menu li {
                flex: 1 0 auto;
            }
            
            .sidebar-menu a {
                padding: 12px 15px;
                justify-content: center;
                border-left: none;
                border-bottom: 3px solid transparent;
            }
            
            .sidebar-menu a.active {
                border-left: none;
                border-bottom-color: #e1eaf9ff;
            }
            
            .sidebar-menu a span {
                display: none;
            }
            
            .sidebar-menu a:before {
                margin-right: 0;
                font-size: 1.4rem;
            }
            
            .logo {
                text-align: center;
                padding: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .admin-header,
            .admin-form-card,
            .card {
                padding: 20px;
            }
            
            .form-control {
                padding: 12px 14px;
            }
            
            button[type="submit"] {
                padding: 14px 20px;
            }
            
            .admin-table {
                display: block;
                overflow-x: auto;
            }
            
            .notification {
                padding: 14px 16px;
                font-size: 0.95rem;
            }
        }
        
        .text-center {
            text-align: center;
        }
        
        
        .footer-note {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e1eaf9ff;
            color: #78909C;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="logo">MindCare Admin</div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php"><span>Dashboard</span></a></li>
                <li><a href="admin_emergency.php"><span>Kontak Darurat</span></a></li>
                <li><a href="admin_artikel.php" class="active"><span>Buat Artikel</span></a></li>
                <li><a href="admin_konseling.php"><span>Request Konseling</span></a></li>
                <li><a href="admin_post_thread.php"><span>Forum Thread</span></a></li>
                <li><a href="admin_register.php"><span>Tambah Admin</span></a></li>
                <li><a href="logout.php"><span>Logout</span></a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h2>Buat Artikel Edukasi Baru</h2>
            </div>

            <?php if ($success): ?>
                <div class="notification success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="notification error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="admin-form-card">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Judul Artikel</label>
                        <input type="text" name="title" class="form-control" 
                               placeholder="Masukkan judul..." 
                               value="<?php echo $_POST['title'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Mahasiswa" <?php echo ($_POST['category'] ?? '') == 'Mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
                            <option value="Remaja" <?php echo ($_POST['category'] ?? '') == 'Remaja' ? 'selected' : ''; ?>>Remaja</option>
                            <option value="Umum" <?php echo ($_POST['category'] ?? '') == 'Umum' ? 'selected' : ''; ?>>Umum</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>URL Gambar Cover (opsional)</label>
                        <input type="text" name="image_url" class="form-control" 
                               placeholder="https://example.com/image.jpg"
                               value="<?php echo $_POST['image_url'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Isi Konten</label>
                        <textarea name="content" class="form-control" rows="8" 
                                  placeholder="Tulis isi artikel disini..." required><?php echo $_POST['content'] ?? ''; ?></textarea>
                    </div>

                    <button type="submit">
                        Terbitkan Artikel
                    </button>
                </form>
            </div>
            
            <div class="card mt-20">
                <h3>Artikel Terbaru</h3>
                <?php
                $recent_articles = mysqli_query($conn, 
                    "SELECT * FROM article ORDER BY ArticleDate DESC LIMIT 5");
                
                if (mysqli_num_rows($recent_articles) > 0):
                ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($article = mysqli_fetch_assoc($recent_articles)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($article['Title']); ?></td>
                                <td><span style="background-color: #e1eaf9ff; padding: 4px 10px; border-radius: 20px; font-size: 0.9rem;"><?php echo $article['Category']; ?></span></td>
                                <td><?php echo date('d M Y', strtotime($article['ArticleDate'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>
                        Belum ada artikel
                    </p>
                <?php endif; ?>
            </div>
            
            <div class="footer-note">
                MindCare Admin Panel &copy; <?php echo date('Y'); ?> - Semua hak dilindungi
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const notifications = document.querySelectorAll('.notification');
                notifications.forEach(function(notification) {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateY(-10px)';
                    setTimeout(() => notification.style.display = 'none', 300);
                });
            }, 5000);
            
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const title = document.querySelector('input[name="title"]');
                const content = document.querySelector('textarea[name="content"]');
                
                if (title.value.trim() === '') {
                    e.preventDefault();
                    alert('Judul artikel harus diisi');
                    title.focus();
                    return false;
                }
                
                if (content.value.trim() === '') {
                    e.preventDefault();
                    alert('Konten artikel harus diisi');
                    content.focus();
                    return false;
                }
            });
        });
    </script>
</body>
</html>
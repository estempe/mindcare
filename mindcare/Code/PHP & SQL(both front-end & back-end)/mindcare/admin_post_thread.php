<?php
session_start();

// Cek session admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

$adminId = $_SESSION['admin_id'];
$adminName = $_SESSION['admin_name'] ?? 'Admin MindCare';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $threadTitle = mysqli_real_escape_string($conn, $_POST['thread_title']);
    $threadContent = mysqli_real_escape_string($conn, $_POST['thread_content']);
    $isSticky = isset($_POST['is_sticky']) ? 1 : 0;
    
    if (empty($threadTitle) || empty($threadContent)) {
        $error = "Judul dan isi thread harus diisi!";
    } else {
        $prefix = "THR";
        $query = "SELECT COUNT(*) as count FROM forumthread";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $nextNumber = str_pad($row['count'] + 1, 3, '0', STR_PAD_LEFT);
        $threadId = $prefix . $nextNumber;
        
        $insertQuery = "INSERT INTO forumthread (ThreadID, AdminID, ThreadTitle, ThreadContent, ForumDate, IsSticky, CreatedByAdmin) 
                        VALUES ('$threadId', '$adminId', '$threadTitle', '$threadContent', NOW(), $isSticky, 1)";
        
        if (mysqli_query($conn, $insertQuery)) {
            $success = "Thread admin berhasil diposting!";
            $_POST['thread_title'] = '';
            $_POST['thread_content'] = '';
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Thread Forum - Admin MindCare</title>
    <style>
        /* 
        * STYLE MINDCARE - Palette Warna Baru
        * Layout sesuai gambar yang diberikan
        */
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Segoe UI', sans-serif;
            background-color: #f0f3fa;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        /* Container utama */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 250px;
            background-color: #052a54;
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
            background-color: #041e3f;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
        }
        
        .logo:before {
            content: "🧠";
            font-size: 1.8rem;
            margin-right: 12px;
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
            padding: 16px 25px;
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
            border-left-color: #e1eaf9;
            color: white;
            font-weight: bold;
        }
        
        /* Ikon dengan pseudo-elements */
        .sidebar-menu a:before {
            content: "";
            display: inline-block;
            margin-right: 15px;
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
        }
        
        /* Ikon khusus untuk setiap menu */
        .sidebar-menu li:nth-child(1) a:before { content: "📊"; }
        .sidebar-menu li:nth-child(2) a:before { content: "🚑"; }
        .sidebar-menu li:nth-child(3) a:before { content: "📝"; }
        .sidebar-menu li:nth-child(4) a:before { content: "🗓️"; }
        .sidebar-menu li:nth-child(5) a:before { content: "💬"; }
        .sidebar-menu li:nth-child(6) a:before { content: "👤"; }
        .sidebar-menu li:nth-child(7) a:before { content: "🚪"; }
        
        .sidebar-menu li:nth-child(7) a {
            margin-top: 40px;
            color: #ffcccb;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* ===== MAIN CONTENT ===== */
        .admin-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
        }
        
        /* Header */
        .admin-header {
            background-color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(5, 42, 84, 0.08);
            border-left: 5px solid #2c345c;
        }
        
        .admin-header h2 {
            color: #2c345c;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .admin-header p {
            color: #666;
            font-size: 1rem;
        }
        
        /* Notifikasi */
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
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #4CAF50;
        }
        
        .notification.error {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #f44336;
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
        
        /* Card Utama */
        .card {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1eaf9;
        }
        
        .card h3 {
            color: #2c345c;
            margin-bottom: 25px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .card h3:before {
            font-size: 1.5rem;
        }
        
        /* Form Styling */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2c345c;
            font-size: 1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 16px;
            border: 1px solid #d1d8e6;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8faff;
            font-family: 'Arial', sans-serif;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #2c345c;
            box-shadow: 0 0 0 3px rgba(44, 52, 92, 0.2);
            background-color: white;
        }
        
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
            line-height: 1.6;
        }
        
        /* Checkbox Styling - sesuai gambar */
        .sticky-checkbox {
            background: #fff8e1;
            border-radius: 8px;
            border: 1px solid #ffeaa7;
            padding: 20px;
            margin-bottom: 15px;
        }
        
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }
        
        .checkbox-container input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #2c345c;
        }
        
        .checkbox-container span {
            font-weight: 500;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .checkbox-container span:before {
            content: "📌";
            font-size: 1.2rem;
        }
        
        .form-note {
            display: block;
            color: #666;
            font-size: 0.9rem;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-note:before {
            content: "ℹ️";
        }
        
        /* Button Styling */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 28px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
        }
        
        .btn-primary {
            background-color: #2c345c;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #052a54;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 52, 92, 0.3);
        }
        
        .btn-outline {
            background-color: transparent;
            color: #2c345c;
            border: 2px solid #2c345c;
        }
        
        .btn-outline:hover {
            background-color: #2c345c;
            color: white;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        
        /* Tips Box */
        .tips-box {
            background: #f8faff;
            border-radius: 8px;
            border: 1px solid #e1eaf9;
            padding: 20px;
            margin-top: 25px;
        }
        
        .tips-box p {
            margin: 0;
            color: #666;
            font-size: 0.95rem;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        
        .tips-box p:before {
            font-size: 1.2rem;
            margin-top: 2px;
        }
        
        .admin-badge {
            background: #2c345c;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
            margin-left: 6px;
        }
        
        /* Thread Admin Terbaru */
        .threads-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .threads-table thead {
            background-color: #f5f8ff;
        }
        
        .threads-table th {
            padding: 16px 15px;
            text-align: left;
            font-weight: 600;
            color: #2c345c;
            border-bottom: 2px solid #e1eaf9;
            font-size: 0.95rem;
        }
        
        .threads-table td {
            padding: 16px 15px;
            border-bottom: 1px solid #f0f3fa;
            font-size: 0.95rem;
        }
        
        .threads-table tbody tr:hover {
            background-color: #f8faff;
        }
        
        .thread-title {
            color: #2c345c;
            font-weight: 500;
        }
        
        .thread-date {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #78909c;
        }
        
        .empty-state:before {
            content: "📭";
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        /* Utility */
        .mt-20 {
            margin-top: 20px;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: 220px;
            }
            
            .admin-content {
                margin-left: 220px;
                padding: 25px;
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
                min-width: 100px;
            }
            
            .sidebar-menu a {
                padding: 12px 15px;
                justify-content: center;
                flex-direction: column;
                border-left: none;
                border-bottom: 3px solid transparent;
                font-size: 0.85rem;
            }
            
            .sidebar-menu a.active {
                border-left: none;
                border-bottom-color: #e1eaf9;
            }
            
            .sidebar-menu a span {
                display: none;
            }
            
            .sidebar-menu a:before {
                margin-right: 0;
                margin-bottom: 5px;
                font-size: 1.2rem;
            }
            
            .logo {
                text-align: center;
                padding: 20px;
                justify-content: center;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            .admin-header {
                padding: 20px;
            }
            
            .card {
                padding: 20px;
            }
            
            .threads-table {
                display: block;
                overflow-x: auto;
            }
            
            .threads-table th,
            .threads-table td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }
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
                <li><a href="admin_artikel.php"><span>Buat Artikel</span></a></li>
                <li><a href="admin_konseling.php"><span>Request Konseling</span></a></li>
                <li><a href="admin_post_thread.php" class="active"><span>Forum Thread</span></a></li>
                <li><a href="admin_register.php"><span>Tambah Admin</span></a></li>
                <li><a href="logout.php?admin=1"><span>Logout</span></a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h2>Buat Thread Forum Baru</h2>
                <p>Sebagai Admin: <?php echo htmlspecialchars($adminName); ?></p>
            </div>

            <?php if ($success): ?>
                <div class="notification success">
                    <?php echo $success; ?>
                    <br><small><a href="forum_thread.php" style="color: #155724; text-decoration: underline;">Lihat thread di forum</a></small>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="notification error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <h3 style="color: #2c345c;">Posting Thread sebagai Admin</h3>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Judul Thread / Pengumuman</label>
                        <input type="text" 
                               name="thread_title" 
                               class="form-control" 
                               placeholder="Contoh: [PENGUMUMAN] Aturan Komunitas Baru"
                               value="<?php echo isset($_POST['thread_title']) ? htmlspecialchars($_POST['thread_title']) : ''; ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Isi Thread</label>
                        <textarea name="thread_content" 
                                  class="form-control" 
                                  placeholder="Tulis pesan atau pengumuman untuk komunitas..."
                                  rows="8"
                                  required><?php echo isset($_POST['thread_content']) ? htmlspecialchars($_POST['thread_content']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <div class="sticky-checkbox">
                            <label class="checkbox-container">
                                <input type="checkbox" name="is_sticky" id="is_sticky" value="1">
                                <span>Pin sebagai Pengumuman (Sticky Thread)</span>
                            </label>
                        </div>
                        <small class="form-note">
                            Thread sticky akan selalu tampil di bagian atas forum
                        </small>
                    </div>

                    <div class="form-group">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                                Posting Thread sebagai Admin
                            </button>
                            
                            <a href="forum_thread.php" class="btn btn-outline">
                                Lihat Thread
                            </a>
                        </div>
                    </div>
                    
                    <div class="tips-box">
                        <p>
                            <strong>Tips:</strong> Thread dari admin akan ditandai dengan badge <span class="admin-badge">Admin</span> 
                            dan dapat di-sticky untuk pengumuman penting.
                        </p>
                    </div>
                </form>
            </div>
            
            <div class="card mt-20">
                <h3 style="color: #2c345c;">Thread Admin Terbaru</h3>
                
                <?php
                $recent_query = "SELECT ThreadTitle, ForumDate FROM forumthread 
                                WHERE CreatedByAdmin = 1 
                                ORDER BY ForumDate DESC LIMIT 5";
                $recent_result = mysqli_query($conn, $recent_query);
                
                if ($recent_result && mysqli_num_rows($recent_result) > 0):
                ?>
                    <table class="threads-table">
                        <thead>
                            <tr>
                                <th>Judul Thread</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($thread = mysqli_fetch_assoc($recent_result)): ?>
                            <tr>
                                <td class="thread-title">
                                    <?php echo htmlspecialchars($thread['ThreadTitle']); ?>
                                </td>
                                <td class="thread-date">
                                    <?php echo date('d M Y', strtotime($thread['ForumDate'])); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        Belum ada thread admin
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const title = this.querySelector('[name="thread_title"]').value.trim();
                    const content = this.querySelector('[name="thread_content"]').value.trim();
                    
                    if (title.length < 5) {
                        e.preventDefault();
                        alert('Judul thread minimal 5 karakter!');
                        this.querySelector('[name="thread_title"]').focus();
                        return false;
                    }
                    
                    if (content.length < 20) {
                        e.preventDefault();
                        alert('Isi thread minimal 20 karakter untuk pengumuman admin!');
                        this.querySelector('[name="thread_content"]').focus();
                        return false;
                    }
                    
                    return true;
                });
            }
            
            const titleField = document.querySelector('[name="thread_title"]');
            if (titleField) {
                titleField.focus();
            }
            
            setTimeout(function() {
                const notifications = document.querySelectorAll('.notification');
                notifications.forEach(function(notification) {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateY(-10px)';
                    setTimeout(() => notification.style.display = 'none', 300);
                });
            }, 5000);
        });
    </script>
</body>
</html>
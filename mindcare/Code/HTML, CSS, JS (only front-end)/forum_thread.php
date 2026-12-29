<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "mindcare";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post_thread'])) {
    $threadTitle = mysqli_real_escape_string($conn, $_POST['thread_title']);
    $threadContent = mysqli_real_escape_string($conn, $_POST['thread_content']);
    
    // Validasi
    if (empty($threadTitle) || empty($threadContent)) {
        $userError = "Judul dan isi thread harus diisi!";
    } else {

        $prefix = "THR";
        $query = "SELECT MAX(CAST(SUBSTRING(ThreadID, 4) AS UNSIGNED)) as max_id FROM forumthread WHERE ThreadID LIKE 'THR%'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $nextNumber = $row['max_id'] ? $row['max_id'] + 1 : 1;
        $nextNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        $threadId = $prefix . $nextNumber;
        

        $userId = NULL;
        $adminId = NULL;
        $createdByAdmin = 0;
 
        $insertQuery = "INSERT INTO forumthread (ThreadID, UserID, AdminID, ThreadTitle, ThreadContent, ForumDate, IsSticky, CreatedByAdmin) 
                        VALUES ('$threadId', NULL, NULL, '$threadTitle', '$threadContent', NOW(), 0, $createdByAdmin)";
        
        if (mysqli_query($conn, $insertQuery)) {
            $userSuccess = "Thread Anda berhasil diposting!";
            // Refresh form
            echo "<script>setTimeout(function(){ window.location.href = window.location.href; }, 1500);</script>";
        } else {
            $userError = "Error: " . mysqli_error($conn);
        }
    }
}


mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");


$query = "SELECT ft.*, 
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
          ORDER BY ft.IsSticky DESC, ft.ForumDate DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Komunitas - MindCare</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            padding: 30px 0;
            background: white;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #2196F3;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
        }
        
        .alert {
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .forum-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        @media (min-width: 768px) {
            .forum-layout {
                grid-template-columns: 2fr 1fr;
            }
        }
        
        .threads-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .thread-card {
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #fff;
        }
        
        .thread-card.sticky {
            border-left: 5px solid #ff9800;
            background: #fff8e1;
        }
        
        .thread-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .author-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .badge {
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-admin {
            background: #4CAF50;
            color: white;
        }
        
        .badge-sticky {
            background: #ff9800;
            color: white;
        }
        
        .thread-title {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
        }
        
        .thread-content {
            color: #555;
            margin: 15px 0;
        }
        
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .btn {
            padding: 12px 20px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
        }
        
        .btn:hover {
            background: #1976D2;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Forum Komunitas MindCare</h1>
            <p>Ruang aman untuk berbagi cerita dan saling mendukung</p>
        </div>
        
        <?php if (isset($userSuccess)): ?>
            <div class="alert alert-success">
                ✅ <?php echo $userSuccess; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($userError)): ?>
            <div class="alert alert-error">
                ❌ <?php echo $userError; ?>
            </div>
        <?php endif; ?>
        
        <div class="forum-layout">
            <div class="threads-container">
                <h2>Thread Forum</h2>
                
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($thread = mysqli_fetch_assoc($result)): ?>
                        <div class="thread-card <?php echo $thread['IsSticky'] ? 'sticky' : ''; ?>">
                            <div class="thread-header">
                                <div class="author-info">
                                    <div style="font-weight: bold; color: #2196F3;">
                                        <?php echo htmlspecialchars($thread['AuthorName']); ?>
                                    </div>
                                    <?php if ($thread['IsAdminPost']): ?>
                                        <span class="badge badge-admin">Admin</span>
                                    <?php endif; ?>
                                    <?php if ($thread['IsSticky']): ?>
                                        <span class="badge badge-sticky">Sticky</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 12px; color: #777;">
                                    <?php echo date('d M Y H:i', strtotime($thread['ForumDate'])); ?>
                                </div>
                            </div>
                            
                            <h3 class="thread-title"><?php echo htmlspecialchars($thread['ThreadTitle']); ?></h3>
                            
                            <div class="thread-content">
                                <?php echo nl2br(htmlspecialchars($thread['ThreadContent'])); ?>
                            </div>
                            
                            <div style="margin-top: 15px; font-size: 14px; color: #777;">
                                <span>👍 0 Dukungan</span> | 
                                <span>💬 0 Komentar</span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Belum ada thread. Jadilah yang pertama berbagi!</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="form-container">
                <h3>Buat Thread Baru</h3>
                <p style="color: #666; margin-bottom: 20px;">Bagikan pengalaman atau pertanyaan Anda.</p>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" 
                               name="thread_title" 
                               class="form-control" 
                               placeholder="Judul thread"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="thread_content" 
                                  class="form-control" 
                                  placeholder="Isi thread"
                                  required></textarea>
                    </div>
                    
                    <button type="submit" name="post_thread" class="btn">
                        Posting Thread
                    </button>
                    
                    <p style="margin-top: 15px; font-size: 12px; color: #777; text-align: center;">
                        Posting Anda akan tampil secara anonim
                    </p>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const title = this.querySelector('[name="thread_title"]').value.trim();
            const content = this.querySelector('[name="thread_content"]').value.trim();
            
            if (title.length < 3) {
                e.preventDefault();
                alert('Judul minimal 3 karakter');
                return false;
            }
            
            if (content.length < 5) {
                e.preventDefault();
                alert('Isi thread minimal 5 karakter');
                return false;
            }
        });
    </script>
</body>
</html>

<?php 
mysqli_close($conn); 
?>
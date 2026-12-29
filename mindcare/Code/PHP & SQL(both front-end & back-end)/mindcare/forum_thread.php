<?php
    session_start();
    include 'config.php';

    $is_logged_in = isset($_SESSION['user_id']);
    $user_id = $is_logged_in ? $_SESSION['user_id'] : null;

    $success_msg = '';
    $error_msg = '';

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_thread'])) {
        if (!$is_logged_in) {
            $error_msg = "Silakan login terlebih dahulu untuk posting thread!";
        } else {
            $thread_title = mysqli_real_escape_string($conn, $_POST['thread_title']);
            $thread_content = mysqli_real_escape_string($conn, $_POST['thread_content']);
            
            if (empty($thread_title) || empty($thread_content)) {
                $error_msg = "Judul dan isi thread harus diisi!";
            } else {
                // Generate ThreadID
                $last_thread = mysqli_query($conn, "SELECT MAX(ThreadID) as max_id FROM forumthread WHERE ThreadID LIKE 'THR%'");
                $row = mysqli_fetch_assoc($last_thread);
                
                if ($row['max_id']) {
                    $num = intval(substr($row['max_id'], 3));
                    $new_num = $num + 1;
                    $thread_id = 'THR' . str_pad($new_num, 3, '0', STR_PAD_LEFT);
                } else {
                    $thread_id = 'THR001';
                }
                
                $admin_id = null;
                $created_by_admin = 0;
                
                // untuk admin yang posting
                if (isset($_SESSION['admin_id'])) {
                    $admin_id = $_SESSION['admin_id'];
                    $created_by_admin = 1;
                    $user_id = null;
                }
                
                $insert_sql = "INSERT INTO forumthread (ThreadID, UserID, AdminID, ThreadTitle, ThreadContent, IsSticky, CreatedByAdmin) 
                            VALUES ('$thread_id', " . ($user_id ? "'$user_id'" : "NULL") . ", " . ($admin_id ? "'$admin_id'" : "NULL") . ", 
                                    '$thread_title', '$thread_content', 0, $created_by_admin)";
                
                if (mysqli_query($conn, $insert_sql)) {
                    $success_msg = "Thread berhasil diposting!";
                    header("Refresh: 2; url=forum_thread.php");
                } else {
                    $error_msg = "Error: " . mysqli_error($conn);
                }
            }
        }
    }

    // Ambil semua thread
    $threads = [];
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
                    ORDER BY ft.IsSticky DESC, ft.ForumDate DESC";

    $thread_result = mysqli_query($conn, $thread_query);
    if ($thread_result && mysqli_num_rows($thread_result) > 0) {
        while ($row = mysqli_fetch_assoc($thread_result)) {
            $threads[] = $row;
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Thread - MindCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .forum-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .thread-container {
            margin-bottom: 30px;
        }
        
        .sticky-thread {
            border-left: 5px solid #FF9800;
            background: #fff8e1;
        }
        
        .admin-thread {
            border-left: 5px solid #4CAF50;
        }
        
        .thread-content {
            line-height: 1.8;
            margin: 20px 0;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
        }
        
        .reply-form {
            margin-top: 30px;
            padding: 20px;
            background: #f5f7fa;
            border-radius: 10px;
        }
        
        .replies {
            margin-top: 20px;
        }
        
        .reply {
            padding: 15px;
            margin: 10px 0;
            background: white;
            border-radius: 10px;
            border-left: 3px solid #4a6fa5;
        }
        
        /* TOMBOL BACK BARU - TIDAK UBAH CLASS YANG ADA */
        .back-to-forum {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #4a6fa5;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: background 0.3s;
            font-weight: 500;
        }
        
        .back-to-forum:hover {
            background: #3a5a8a;
        }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['admin_id'])): ?>
        <div class="admin-container">
        <aside class="sidebar">
            <div class="logo"><i class="fas fa-brain"></i> MindCare Admin</div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="admin_emergency.php"><i class="fas fa-ambulance"></i> Kontak Darurat</a></li>
                <li><a href="admin_artikel.php"><i class="fas fa-newspaper"></i> Buat Artikel</a></li>
                <li><a href="admin_konseling.php"><i class="fas fa-calendar-check"></i> Request Konseling</a></li>
                <li><a href="admin_post_thread.php" class="active"><i class="fas fa-comments"></i> Forum Thread</a></li>
                <li><a href="admin_register.php"><i class="fas fa-user-plus"></i> Tambah Admin</a></li>
                <li><a href="logout.php?admin=1" style="margin-top: 40px; color: #ef5350;">
                    <i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </aside>

            <main class="admin-content">
    <?php else: ?>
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
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <div class="user-name">
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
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
    <?php endif; ?>
    
        <div class="container forum-container">
            <!-- TOMBOL BACK BARU DITAMBAHKAN DI SINI -->
            <a href="forum.php" class="back-to-forum">
                <i class="fas fa-arrow-left"></i> Kembali ke Forum Utama
            </a>
            
            <div class="card mb-20">
                <h2>Forum Diskusi MindCare</h2>
                <p style="color: #666;">Berbagi cerita, saling mendukung, dan bertukar pengalaman.</p>
                
                <?php if ($success_msg): ?>
                    <div class="notification success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_msg): ?>
                    <div class="notification error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($is_logged_in || isset($_SESSION['admin_id'])): ?>
            <div class="card mb-20">
                <h3>Buat Thread Baru</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Judul Thread</label>
                        <input type="text" name="thread_title" class="form-control" 
                               placeholder="Masukkan judul thread" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Isi Thread</label>
                        <textarea name="thread_content" class="form-control" 
                                  placeholder="Tulis isi thread di sini..." rows="6" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <small style="color: #666;">
                            <i class="fas fa-info-circle"></i> Posting Anda akan tampil dengan nama 
                            <?php echo isset($_SESSION['admin_id']) ? 'Admin' : ($_SESSION['username'] ?? 'Anonim'); ?>
                        </small>
                    </div>
                    
                    <button type="submit" name="post_thread" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Posting Thread
                    </button>
                </form>
            </div>
            <?php else: ?>
            <div class="card mb-20">
                <div class="notification warning">
                    <i class="fas fa-info-circle"></i> Silakan <a href="login.php" style="color: #4a6fa5;">login</a> untuk membuat thread baru.
                </div>
            </div>
            <?php endif; ?>
            
            <h3>Semua Thread (<?php echo count($threads); ?>)</h3>
            
            <?php if (count($threads) > 0): ?>
                <?php foreach ($threads as $thread): ?>
                <div class="card thread-container <?php echo $thread['IsSticky'] ? 'sticky-thread' : ''; ?> <?php echo $thread['IsAdminPost'] ? 'admin-thread' : ''; ?>" 
                     id="thread-<?php echo $thread['ThreadID']; ?>">
                    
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
                    
                    <h3 style="margin: 15px 0;"><?php echo htmlspecialchars($thread['ThreadTitle']); ?></h3>
                    
                    <div class="thread-content">
                        <?php echo nl2br(htmlspecialchars($thread['ThreadContent'])); ?>
                    </div>
                    
                    <div class="post-actions">
                        <span><i class="far fa-heart"></i> 0 Dukungan</span>
                        <span><i class="far fa-comment"></i> 0 Komentar</span>
                        <span><i class="fas fa-share"></i> Bagikan</span>
                    </div>
                    
                    <div class="replies" id="replies-<?php echo $thread['ThreadID']; ?>">
                        <?php
                        // Ambil balasan dari database (SUPPORT ADMIN & USER)
                        $reply_query = "SELECT fr.*, 
                                        COALESCE(u.Username, a.Name) as Username,
                                        CASE 
                                            WHEN fr.AdminID IS NOT NULL THEN CONCAT(a.Name, ' (Admin)')
                                            ELSE u.Username 
                                        END as DisplayName,
                                        fr.AdminID as IsAdminReply
                                        FROM forum_replies fr 
                                        LEFT JOIN user u ON fr.UserID = u.UserID 
                                        LEFT JOIN admin a ON fr.AdminID = a.AdminID
                                        WHERE fr.ThreadID = '" . $thread['ThreadID'] . "' 
                                        ORDER BY fr.ReplyDate ASC";
                        $reply_result = mysqli_query($conn, $reply_query);
                        
                        if ($reply_result && mysqli_num_rows($reply_result) > 0):
                            while ($reply = mysqli_fetch_assoc($reply_result)):
                                $is_admin_reply = !empty($reply['IsAdminReply']);
                                $bg_color = $is_admin_reply ? '#4CAF50' : '#4a6fa5';
                                $text_color = $is_admin_reply ? '#155724' : '#4a6fa5';
                        ?>
                        <div class="reply" id="reply-<?php echo $reply['ReplyID']; ?>">
                            <div style="font-weight: bold; color: <?php echo $text_color; ?>;">
                                <?php echo htmlspecialchars($reply['DisplayName'] ?? 'User'); ?>
                                <?php if ($is_admin_reply): ?>
                                    <span class="status-badge" style="background: #4CAF50; color: white; font-size: 10px;">Admin</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size: 12px; color: #888; margin-bottom: 5px;">
                                <?php echo date('d M Y, H:i', strtotime($reply['ReplyDate'])); ?>
                            </div>
                            <div><?php echo nl2br(htmlspecialchars($reply['ReplyContent'])); ?></div>
                        </div>
                        <?php 
                            endwhile;
                        else:
                            // Default reply jika belum ada
                            if ($thread['IsAdminPost']):
                        ?>
                        <div class="reply">
                            <div style="font-weight: bold; color: #4CAF50;">Admin Support</div>
                            <div style="font-size: 12px; color: #888; margin-bottom: 5px;">Hari ini, 10:30</div>
                            <div>Terima kasih sudah berbagi cerita. Kami siap mendukung Anda! 💙</div>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <?php if ($is_logged_in || isset($_SESSION['admin_id'])): ?>
                    <div class="reply-form">
                        <div class="form-group">
                            <textarea class="form-control reply-textarea" 
                                    placeholder="Tulis komentar..." 
                                    rows="3"
                                    data-thread-id="<?php echo $thread['ThreadID']; ?>"></textarea>
                        </div>
                        <button class="btn btn-sm btn-outline btn-reply" 
                                data-thread-id="<?php echo $thread['ThreadID']; ?>">
                            <i class="fas fa-reply"></i> Balas
                        </button>
                    </div>
                    <?php endif; ?>

                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card text-center" style="padding: 40px;">
                    <i class="fas fa-comments" style="font-size: 48px; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>Belum ada thread</h3>
                    <p style="color: #666;">Jadilah yang pertama memulai diskusi!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php if (!isset($_SESSION['admin_id'])): ?>
        <footer>
            <div class="container">
                <div class="logo footer-logo"><i class="fas fa-brain"></i> MindCare</div>
                <div class="copyright">© 2025 Kelompok 3. All Rights Reserved.</div>
            </div>
        </footer>
    <?php endif; ?>

    <div class="sos-btn">
        <i class="fas fa-phone-alt"></i> SOS / Darurat
    </div>

    <script>
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Di semua halaman ganti:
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
            document.querySelectorAll('.fa-heart').forEach(button => {
                button.addEventListener('click', function() {
                    if (this.classList.contains('far')) {
                        this.classList.remove('far');
                        this.classList.add('fas');
                        
                        // Update count
                        const parent = this.parentElement;
                        const text = parent.textContent;
                        const count = parseInt(text.match(/\d+/)) || 0;
                        parent.innerHTML = '<i class="fas fa-heart" style="color: #ef5350;"></i> ' + (count + 1) + ' Dukungan';
                    }
                });
            });
            
            if (window.location.hash) {
                const element = document.querySelector(window.location.hash);
                if (element) {
                    setTimeout(() => {
                        element.scrollIntoView({ behavior: 'smooth' });
                    }, 100);
                }
            }
        });

        // untuk handle balasan admin
        document.addEventListener('DOMContentLoaded', function() {
            // Handle reply button click
            document.querySelectorAll('.btn-reply').forEach(button => {
                button.addEventListener('click', function() {
                    const threadId = this.getAttribute('data-thread-id');
                    const textarea = document.querySelector(`.reply-textarea[data-thread-id="${threadId}"]`);
                    const replyContent = textarea.value.trim();
                    
                    if (!replyContent) {
                        alert('Silakan tulis balasan terlebih dahulu');
                        textarea.focus();
                        return;
                    }
                    
                    // Kirim balasan via AJAX
                    const formData = new FormData();
                    formData.append('thread_id', threadId);
                    formData.append('reply_content', replyContent);
                    
                    fetch('forum_reply.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Tambahkan balasan baru ke list
                            const repliesDiv = document.getElementById(`replies-${threadId}`);
                            const newReply = document.createElement('div');
                            newReply.className = 'reply';
                            newReply.id = `reply-${data.reply_id}`;
                            
                            // Tentukan warna berdasarkan admin atau user
                            const isAdmin = data.is_admin || false;
                            const bgColor = isAdmin ? '#4CAF50' : '#4a6fa5';
                            const textColor = isAdmin ? '#155724' : '#4a6fa5';
                            
                            newReply.innerHTML = `
                                <div style="font-weight: bold; color: ${textColor};">
                                    ${data.username}
                                    ${isAdmin ? '<span class="status-badge" style="background: #4CAF50; color: white; font-size: 10px;">Admin</span>' : ''}
                                </div>
                                <div style="font-size: 12px; color: #888; margin-bottom: 5px;">
                                    ${data.timestamp}
                                </div>
                                <div>${data.content}</div>
                            `;
                            repliesDiv.appendChild(newReply);
                            
                            // Reset textarea
                            textarea.value = '';
                            
                            // Scroll ke balasan baru
                            newReply.scrollIntoView({ behavior: 'smooth' });
                        } else {
                            alert(data.message || 'Gagal mengirim balasan');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat mengirim balasan');
                    });
                });
            });
            
            // Enter untuk submit reply 
            document.querySelectorAll('.reply-textarea').forEach(textarea => {
                textarea.addEventListener('keydown', function(e) {
                    if (e.ctrlKey && e.key === 'Enter') {
                        const threadId = this.getAttribute('data-thread-id');
                        document.querySelector(`.btn-reply[data-thread-id="${threadId}"]`).click();
                    }
                });
            });
        });
    </script>
</body>
</html>
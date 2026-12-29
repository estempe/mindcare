<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($username) || empty($name) || empty($email) || empty($password)) {
        $error = "Semua field harus diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        // Cek apakah username/email sudah ada
        $check_sql = "SELECT * FROM admin WHERE Username = '$username' OR Email = '$email'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Username atau email sudah terdaftar!";
        } else {
            // Generate AdminID
            $last_admin = mysqli_query($conn, "SELECT MAX(AdminID) as max_id FROM admin");
            $row = mysqli_fetch_assoc($last_admin);
            $last_id = $row['max_id'];
            
            if ($last_id) {
                $num = intval(substr($last_id, 3));
                $new_num = $num + 1;
                $admin_id = 'ADM' . str_pad($new_num, 3, '0', STR_PAD_LEFT);
            } else {
                $admin_id = 'ADM001';
            }
            
            // untuk Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // untuk Insert admin baru
            $insert_sql = "INSERT INTO admin (AdminID, Username, Password, Name, Email) 
                          VALUES ('$admin_id', '$username', '$hashed_password', '$name', '$email')";
            
            if (mysqli_query($conn, $insert_sql)) {
                $success = "Admin baru berhasil ditambahkan!";
                $_POST = array(); 
            } else {
                $error = "Gagal menambahkan admin: " . mysqli_error($conn);
            }
        }
    }
}

// Ambil daftar admin
$admins = [];
$admin_result = mysqli_query($conn, "SELECT * FROM admin ORDER BY CreatedAt DESC");
if ($admin_result && mysqli_num_rows($admin_result) > 0) {
    while($row = mysqli_fetch_assoc($admin_result)) {
        $admins[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin Baru - MindCare</title>
    <style>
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
            margin-bottom: 5px;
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
        
        /* Form Card - Sesuai gambar */
        .admin-form-card {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1eaf9;
        }
        
        .admin-form-card h3 {
            color: #2c345c;
            font-size: 1.4rem;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f3fa;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .admin-form-card h3:before {
            content: "👤";
            font-size: 1.5rem;
        }
        
        /* Form Styling */
        .form-group {
            margin-bottom: 10px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c345c;
            font-size: 1rem;
        }
        
        .form-group label:after {
            content: "*";
            color: #f44336;
            margin-left: 4px;
        }
        
        .form-control {
            width: 100%;
            padding: 16px;
            border: 1px solid #d1d8e6;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8faff;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #2c345c;
            box-shadow: 0 0 0 3px rgba(44, 52, 92, 0.2);
            background-color: white;
        }
        
        .form-control::placeholder {
            color: #999;
        }
        
        /* Password input styling */
        .password-info {
            font-size: 0.85rem;
            color: #666;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .password-info:before {
            content: "ℹ️";
            font-size: 0.9rem;
        }
        
        /* Button Styling */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 32px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            width: 100%;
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
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        /* Daftar Admin Card */
        .admin-list-card {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1eaf9;
        }
        
        .admin-list-card h3 {
            color: #2c345c;
            font-size: 1.4rem;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f3fa;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .admin-list-card h3:before {
            content: "📋";
            font-size: 1.5rem;
        }
        
        /* Table Styling */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .admin-table thead {
            background-color: #f5f8ff;
        }
        
        .admin-table th {
            padding: 18px 16px;
            text-align: left;
            font-weight: 600;
            color: #2c345c;
            border-bottom: 2px solid #e1eaf9;
            font-size: 0.95rem;
        }
        
        .admin-table td {
            padding: 16px;
            border-bottom: 1px solid #f0f3fa;
            font-size: 0.95rem;
        }
        
        .admin-table tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .admin-table tbody tr:hover {
            background-color: #f8faff;
        }
        
        /* Table cell styling */
        .username-cell {
            font-weight: 600;
            color: #2c345c;
        }
        
        .name-cell {
            color: #333;
        }
        
        .email-cell {
            color: #2c345c;
        }
        
        .date-cell {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #78909c;
        }
        
        .empty-state:before {
            content: "👥";
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .empty-state p {
            margin: 0;
            font-size: 1.1rem;
        }
        
        /* Grid layout untuk form (sesuai gambar) */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        
        .form-full-width {
            grid-column: span 2;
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
            
            .form-grid {
                gap: 20px;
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
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .form-full-width {
                grid-column: span 1;
            }
            
            .admin-table {
                display: block;
                overflow-x: auto;
            }
        }
        
        @media (max-width: 480px) {
            .admin-header {
                padding: 20px;
            }
            
            .admin-form-card,
            .admin-list-card {
                padding: 20px;
            }
            
            .admin-table th,
            .admin-table td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 14px 20px;
                font-size: 1rem;
            }
        }
        
        /* Utility */
        .mt-20 {
            margin-top: 20px;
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
                <li><a href="admin_post_thread.php"><span>Forum Thread</span></a></li>
                <li><a href="admin_register.php" class="active"><span>Tambah Admin</span></a></li>
                <li><a href="logout.php?admin=1"><span>Logout</span></a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h2>Tambah Admin Baru</h2>
            </div>

            <?php if ($error): ?>
                <div class="notification error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="notification success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="admin-form-card">
                <h3>Tambah Admin Baru</h3>
                
                <form method="POST" action="">
                    <!-- Ganti .form-grid dengan .form-layout -->
                    <div class="form-layout">
                        <!-- Baris 1: Username dan Nama (2 kolom) -->
                        <div class="form-row">
                            <div class="form-column">
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" 
                                        placeholder="Masukkan username" 
                                        value="<?php echo $_POST['username'] ?? ''; ?>" required>
                                </div>
                            </div>
                            <div class="form-column">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" 
                                        placeholder="Masukkan nama lengkap"
                                        value="<?php echo $_POST['name'] ?? ''; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Baris 2: Email (full width) -->
                        <div class="form-row">
                            <div class="form-column full-width">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" 
                                        placeholder="admin@mindcare.com"
                                        value="<?php echo $_POST['email'] ?? ''; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Divider -->
                        <div class="form-divider"></div>
                        
                        <!-- Baris 3: Password dan Konfirmasi (2 kolom) -->
                        <div class="form-row">
                            <div class="form-column">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" 
                                        placeholder="Minimal 6 karakter" required>
                                    <div class="password-info">Password minimal 6 karakter</div>
                                </div>
                            </div>
                            <div class="form-column">
                                <div class="form-group">
                                    <label>Konfirmasi Password</label>
                                    <input type="password" name="confirm_password" class="form-control" 
                                        placeholder="Ulangi password" required>
                                    <div class="password-info">Pastikan password sama</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tombol Submit -->
                        <div class="form-row">
                            <div class="form-column full-width">
                                <button type="submit" class="btn btn-primary">
                                    👥 Tambah Admin
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
                    </div>
                </form>
            </div>
            
            <div class="admin-list-card mt-20">
                <h3>Daftar Admin</h3>
                
                <?php if (count($admins) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td class="username-cell"><?php echo htmlspecialchars($admin['Username']); ?></td>
                                <td class="name-cell"><?php echo htmlspecialchars($admin['Name']); ?></td>
                                <td class="email-cell"><?php echo htmlspecialchars($admin['Email']); ?></td>
                                <td class="date-cell"><?php echo date('d M Y', strtotime($admin['CreatedAt'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Belum ada admin terdaftar</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide notifications
            setTimeout(function() {
                const notifications = document.querySelectorAll('.notification');
                notifications.forEach(function(notification) {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateY(-10px)';
                    setTimeout(() => notification.style.display = 'none', 300);
                });
            }, 5000);
            
            // Password validation
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const password = this.querySelector('[name="password"]').value;
                    const confirmPassword = this.querySelector('[name="confirm_password"]').value;
                    const username = this.querySelector('[name="username"]').value;
                    
                    // Username validation
                    if (username.length < 3) {
                        e.preventDefault();
                        alert('Username minimal 3 karakter!');
                        this.querySelector('[name="username"]').focus();
                        return false;
                    }
                    
                    // Password validation
                    if (password.length < 6) {
                        e.preventDefault();
                        alert('Password minimal 6 karakter!');
                        this.querySelector('[name="password"]').focus();
                        return false;
                    }
                    
                    // Confirm password validation
                    if (password !== confirmPassword) {
                        e.preventDefault();
                        alert('Password dan konfirmasi password tidak cocok!');
                        this.querySelector('[name="confirm_password"]').focus();
                        return false;
                    }
                    
                    return true;
                });
            }
            
            // Auto-focus username fieldnya
            const usernameField = document.querySelector('[name="username"]');
            if (usernameField) {
                usernameField.focus();
            }
            
            // menampilkan password strength
            const passwordField = document.querySelector('[name="password"]');
            if (passwordField) {
                passwordField.addEventListener('input', function() {
                    const strength = this.value.length;
                    const infoDiv = this.nextElementSibling;
                    
                    if (strength === 0) {
                        infoDiv.textContent = 'Password minimal 6 karakter';
                    } else if (strength < 6) {
                        infoDiv.textContent = 'Password terlalu pendek (minimal 6 karakter)';
                    } else if (strength < 8) {
                        infoDiv.textContent = 'Password cukup';
                    } else {
                        infoDiv.textContent = 'Password kuat';
                    }
                });
            }
        });
    </script>
</body>
</html>
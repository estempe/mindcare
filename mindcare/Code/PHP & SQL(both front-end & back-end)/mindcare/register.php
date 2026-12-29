<?php
    session_start();
    include 'config.php';

    if (isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }

    if (isset($_SESSION['admin_id'])) {
        header("Location: admin_dashboard.php");
        exit;
    }

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $role = $_POST['role'] ?? 'user'; 
        
        // Validasi
        if (empty($username) || empty($email) || empty($password)) {
            $error = "Semua field harus diisi!";
        } elseif ($password !== $confirm_password) {
            $error = "Password tidak cocok!";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter!";
        } else {
            // Cek apakah email sudah terdaftar
            $check_sql = "SELECT * FROM user WHERE Email = '$email'";
            $check_result = mysqli_query($conn, $check_sql);
            
            if (mysqli_num_rows($check_result) > 0) {
                $error = "Email sudah terdaftar!";
            } else {
                // Generate UserID
                $last_user = mysqli_query($conn, "SELECT MAX(UserID) as max_id FROM user");
                $row = mysqli_fetch_assoc($last_user);
                $last_id = $row['max_id'];
                
                if ($last_id) {
                    $num = intval(substr($last_id, 1));
                    $new_num = $num + 1;
                    $user_id = 'U' . str_pad($new_num, 5, '0', STR_PAD_LEFT);
                } else {
                    $user_id = 'U00001';
                }
                
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert ke database
                $insert_sql = "INSERT INTO user (UserID, Username, Email, Password) 
                            VALUES ('$user_id', '$username', '$email', '$hashed_password')";
                
                if (mysqli_query($conn, $insert_sql)) {
                    $success = "Registrasi berhasil! Silakan login.";
                    header("Refresh: 2; url=login.php");
                } else {
                    $error = "Gagal mendaftar: " . mysqli_error($conn);
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - MindCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-brain"></i> MindCare</div>
        <a href="index.php" style="color: #666;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </header>

    <main>
        <div class="auth-container">
            <h2>Buat Akun Baru</h2>
            
            <?php if ($error): ?>
                <div class="notification error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="notification success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="username" class="form-control" 
                           placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="contoh@email.com" required>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Minimal 6 karakter" required>
                </div>
                
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-control" 
                           placeholder="Ulangi password" required>
                </div>
                
                <input type="hidden" name="role" value="user">
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>
            
            <p class="text-center mt-20">
                Sudah punya akun? <a href="login.php" style="color: var(--primary-color);">Login disini</a>
            </p>
        </div>
    </main>

    <div class="sos-btn">
        <i class="fas fa-phone-alt"></i> SOS / Darurat
    </div>
</body>
</html>
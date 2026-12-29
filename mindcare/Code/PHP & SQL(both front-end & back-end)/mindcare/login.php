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

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];
        $role = $_POST['role'] ?? 'user'; 

        if (empty($email) || empty($password)) {
            $error = "Mohon isi semua field!";
        } else {
            if ($role === 'admin') {
                // Login sebagai admin
                $sql = "SELECT * FROM admin WHERE Username = ? OR Email = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $email, $email);
            } else {
                // Login sebagai user
                $sql = "SELECT * FROM user WHERE Email = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $email);
            }
            
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);
                
                if (password_verify($password, $user['Password'])) {
                    if ($role === 'admin') {
                        // Set session admin
                        $_SESSION['admin_id'] = $user['AdminID'];
                        $_SESSION['admin_name'] = $user['Name'];
                        $_SESSION['admin_username'] = $user['Username'];
                        header("Location: admin_dashboard.php");
                    } else {
                        // Set session user
                        $_SESSION['user_id'] = $user['UserID'];
                        $_SESSION['username'] = $user['Username'];
                        $_SESSION['email'] = $user['Email'];
                        header("Location: index.php");
                    }
                    exit;
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Akun tidak ditemukan!";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MindCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .role-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .role-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            text-align: center;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .role-btn.active {
            border-color: var(--primary-color);
            background: var(--primary-light);
            color: var(--primary-color);
        }
        
        .role-btn i {
            margin-right: 8px;
        }
        
        .role-input {
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-brain"></i> MindCare</div>
        <a href="index.php" style="color: #666;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </header>

    <main>
        <div class="auth-container">
            <h2>Masuk ke MindCare</h2>
            
            <?php if ($error): ?>
                <div class="notification error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="role-selector">
                    <label class="role-btn active" id="roleUser">
                        <i class="fas fa-user"></i> User
                        <input type="radio" name="role" value="user" class="role-input" checked>
                    </label>
                    <label class="role-btn" id="roleAdmin">
                        <i class="fas fa-shield-alt"></i> Admin
                        <input type="radio" name="role" value="admin" class="role-input">
                    </label>
                </div>
                
                <div class="form-group">
                    <label id="emailLabel">Email</label>
                    <input type="text" name="email" class="form-control" 
                           placeholder="Masukkan email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="********" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            
            <p class="text-center mt-20">
                Belum punya akun? <a href="register.php" style="color: var(--primary-color);">Daftar disini</a>
            </p>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleUser = document.getElementById('roleUser');
            const roleAdmin = document.getElementById('roleAdmin');
            const emailLabel = document.getElementById('emailLabel');
            const emailInput = document.querySelector('input[name="email"]');
            const roleInputs = document.querySelectorAll('input[name="role"]');
            
            // Set default role
            document.querySelector('input[name="role"][value="user"]').checked = true;
            
            roleUser.addEventListener('click', function() {
                roleUser.classList.add('active');
                roleAdmin.classList.remove('active');
                emailLabel.textContent = 'Email';
                emailInput.placeholder = 'Masukkan email';
                roleInputs[0].checked = true;
            });
            
            roleAdmin.addEventListener('click', function() {
                roleAdmin.classList.add('active');
                roleUser.classList.remove('active');
                emailLabel.textContent = 'Username atau Email';
                emailInput.placeholder = 'Masukkan username atau email';
                roleInputs[1].checked = true;
            });
            
            // Handle form submission 
            const loginForm = document.getElementById('loginForm');
            loginForm.addEventListener('submit', function(e) {
                const selectedRole = document.querySelector('input[name="role"]:checked');
                if (!selectedRole) {
                    e.preventDefault();
                    alert('Pilih tipe login (User atau Admin)');
                    return false;
                }
                return true;
            });
        });
    </script>
</body>
</html>
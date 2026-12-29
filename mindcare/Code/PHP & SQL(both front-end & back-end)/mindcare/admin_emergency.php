

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Darurat - Admin</title>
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
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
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
        }
        
        .logo:before {
            content: "🧠 ";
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
            border-left-color: #e1eaf9;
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
            color: #ffcccb;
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
            box-shadow: 0 4px 15px rgba(5, 42, 84, 0.08);
            border-left: 5px solid #2c345c;
        }
        
        .admin-header h2 {
            color: #2c345c;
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
        
        .admin-form-card {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1eaf9;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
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
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232c345c' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            border: none;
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
            color: #f44336;
            border: 1px solid #f44336;
            padding: 8px 16px;
            font-size: 0.9rem;
        }
        
        .btn-outline:hover {
            background-color: #f44336;
            color: white;

        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .admin-table thead {
            background-color: #f5f8ff;
        }
        
        .admin-table th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            color: #2c345c;
            border-bottom: 2px solid #e1eaf9;
        }
        
        .admin-table td {
            padding: 16px 15px;
            border-bottom: 1px solid #f0f3fa;
        }
        
        .admin-table tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .admin-table tbody tr:hover {
            background-color: #f8faff;
        }
        
        .admin-table td[colspan] {
            text-align: center;
            padding: 40px 20px;
            color: #78909c;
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
                border-bottom-color: #e1eaf9;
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
            
            .admin-table {
                display: block;
                overflow-x: auto;
            }
            
            .admin-form-card .form-control {
                margin-bottom: 15px;
            }
        }
        
        @media (max-width: 480px) {
            .admin-header,
            .admin-form-card {
                padding: 20px;
            }
            
            .admin-table th,
            .admin-table td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
        
        .mt-20 {
            margin-top: 20px;
            border-radius: 10px;
            padding-left: 10px;
        }
        
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
    require_once 'emergency_contact.php';
    
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success" style="position: fixed; top: 20px; right: 20px; z-index: 1000; padding: 10px 20px; background: #4CAF50; color: white; border-radius: 5px;">';
        echo $_SESSION['success'];
        echo '</div>';
        unset($_SESSION['success']);
    }
    
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-error" style="position: fixed; top: 20px; right: 20px; z-index: 1000; padding: 10px 20px; background: #f44336; color: white; border-radius: 5px;">';
        echo $_SESSION['error'];
        echo '</div>';
        unset($_SESSION['error']);
    }
    ?>
    
    <div class="admin-container">
        <aside class="sidebar">
            <div class="logo"><i class="fas fa-brain"></i> MindCare Admin</div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="admin_emergency.php" class="active"><i class="fas fa-ambulance"></i> Kontak Darurat</a></li>
                <li><a href="admin_artikel.php"><i class="fas fa-newspaper"></i> Buat Artikel</a></li>
                <li><a href="admin_konseling.php"><i class="fas fa-calendar-check"></i> Request Konseling</a></li>
                <li><a href="admin_post_thread.php"><i class="fas fa-comments"></i> Forum Thread</a></li>
                <li><a href="admin_register.php"><i class="fas fa-user-plus"></i> Tambah Admin</a></li>
                <li><a href="logout.php?admin=1" style="margin-top: 40px; color: #ef5350;">
                    <i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h2>Kelola Kontak Darurat</h2>
            </div>

            <div class="admin-form-card" style="margin-bottom: 30px;">
                <h3 style="margin-bottom: 20px;">+ Tambah Kontak Baru</h3>
                <form method="POST" action="emergency_crud.php">
                    <input type="hidden" name="action" value="add">
                    <div style="display: flex; gap: 20px;">
                        <input type="text" name="service_name" class="form-control" 
                               placeholder="Nama Layanan (misal: Polisi)" style="flex: 1;" required>
                        <input type="text" name="emergency_num" class="form-control" 
                               placeholder="Nomor Telepon" style="flex: 1;" required>
                    </div>
                    <div style="margin-top: 15px;">
                        <select name="service_type" class="form-control" style="margin-bottom: 15px;" required>
                            <option value="" disabled selected>Pilih Tipe Layanan...</option>
                            <option value="Medis">Medis</option>
                            <option value="Keamanan">Keamanan</option>
                            <option value="Psikologis">Psikologis</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Simpan Kontak</button>
                    </div>
                </form>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama Layanan</th>
                        <th>Nomor</th>
                        <th>Tipe</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($contacts)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px;">
                                Belum ada kontak darurat. Tambahkan kontak baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($contact['ServiceName']); ?></td>
                            <td style="color:#ef5350; font-weight:bold;"><?php echo htmlspecialchars($contact['EmergencyNum']); ?></td>
                            <td><?php echo htmlspecialchars($contact['ServiceType']); ?></td>
                            <td>
                                <form method="POST" action="emergency_crud.php" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="service_name" value="<?php echo htmlspecialchars($contact['ServiceName']); ?>">
                                    <button type="submit" class="btn btn-outline" 
                                            onclick="return confirm('Hapus kontak <?php echo htmlspecialchars($contact['ServiceName']); ?>?')"
                                            style="padding: 5px 10px;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
    
    <script>
       setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>
<?php $conn->close(); ?>
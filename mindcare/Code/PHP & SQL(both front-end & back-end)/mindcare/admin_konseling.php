<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

$success = '';
$error = '';

if (isset($_GET['action']) && isset($_GET['session_id'])) {
    $session_id = mysqli_real_escape_string($conn, $_GET['session_id']);
    $action = $_GET['action'];
    
    if ($action == 'approve') {
        $status = 'Approved';
        $message = 'Permintaan konseling disetujui!';
    } elseif ($action == 'reject') {
        $status = 'Rejected';
        $message = 'Permintaan konseling ditolak!';
    }
    
    $update_sql = "UPDATE counselingsession SET Status = '$status' WHERE SessionID = '$session_id'";
    if (mysqli_query($conn, $update_sql)) {
        $success = $message;
    } else {
        $error = "Gagal memperbarui status: " . mysqli_error($conn);
    }
}

$requests = [];
$query = "SELECT cs.*, u.Username, p.Name as PsychologistName 
          FROM counselingsession cs
          JOIN user u ON cs.UserID = u.UserID
          JOIN psychologist p ON cs.PsychologistID = p.PsychologistID
          ORDER BY cs.CounselingDate DESC";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $requests[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Konseling - Admin MindCare</title>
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
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-align: center;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .btn-approve {
            background-color: #4CAF50;
            color: white;
        }
        
        .btn-reject {
            background-color: #f44336;
            color: white;
        }
        
        .btn-approve:hover {
            background-color: #45a049;
            transform: translateY(-1px);
        }
        
        .btn-reject:hover {
            background-color: #da190b;
            transform: translateY(-1px);
        }
        
        .admin-table td[colspan] {
            text-align: center;
            padding: 40px 20px;
            color: #78909c;
        }
        
        .admin-table td[colspan]:before {
            content: "📥";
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
        }
        
        @media (max-width: 480px) {
            .admin-header {
                padding: 20px;
            }
            
            .admin-table th,
            .admin-table td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }
            
            .btn-sm {
                padding: 5px 8px;
                font-size: 0.8rem;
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
                <li><a href="admin_konseling.php" class="active"><span>Request Konseling</span></a></li>
                <li><a href="admin_post_thread.php"><span>Forum Thread</span></a></li>
                <li><a href="admin_register.php"><span>Tambah Admin</span></a></li>
                <li><a href="logout.php?admin=1"><span>Logout</span></a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h2>Permintaan Konseling Masuk</h2>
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

            <table class="admin-table" id="counselingTable">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Dokter Pilihan</th>
                        <th>Jenis</th>
                        <th>Jadwal</th>
                        <th>Durasi</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($requests) > 0): ?>
                        <?php foreach ($requests as $request): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($request['Username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($request['PsychologistName']); ?></td>
                            <td><?php echo $request['CounselingType']; ?></td>
                            <td><?php echo date('d M, H:i', strtotime($request['CounselingDate'])); ?></td>
                            <td><?php echo $request['Duration']; ?></td>
                            <td style="max-width: 200px;">
                                <?php 
                                echo strlen($request['Notes']) > 50 
                                    ? substr($request['Notes'], 0, 50) . '...' 
                                    : $request['Notes']; 
                                ?>
                            </td>
                            <td>
                                <span class="status-badge 
                                    <?php 
                                    if ($request['Status'] == 'Pending') echo 'status-pending';
                                    elseif ($request['Status'] == 'Approved') echo 'status-approved';
                                    else echo 'status-rejected';
                                    ?>">
                                    <?php echo $request['Status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($request['Status'] == 'Pending'): ?>
                                <a href="admin_konseling.php?action=approve&session_id=<?php echo $request['SessionID']; ?>" 
                                   class="btn btn-sm btn-approve">
                                    ✅ Terima
                                </a>
                                <a href="admin_konseling.php?action=reject&session_id=<?php echo $request['SessionID']; ?>" 
                                   class="btn btn-sm btn-reject">
                                    ❌ Tolak
                                </a>
                                <?php else: ?>
                                <span style="color: #888; font-size: 12px;">Telah diproses</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">
                                Belum ada permintaan konseling
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
            
            const rejectButtons = document.querySelectorAll('a[href*="action=reject"]');
            rejectButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Anda yakin menolak permintaan konseling ini?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>
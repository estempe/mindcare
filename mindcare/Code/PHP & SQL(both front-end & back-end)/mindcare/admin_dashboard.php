<?php
    session_start();
    include 'config.php';

    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit;
    }

    $stats = [
        'total_users' => 0,
        'total_psychologists' => 0,
        'total_articles' => 0,
        'total_pending' => 0
    ];

    $user_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM user");
    if ($user_result) {
        $row = mysqli_fetch_assoc($user_result);
        $stats['total_users'] = $row['count'];
    }

    $psy_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM psychologist");
    if ($psy_result) {
        $row = mysqli_fetch_assoc($psy_result);
        $stats['total_psychologists'] = $row['count'];
    }

    $art_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM article");
    if ($art_result) {
        $row = mysqli_fetch_assoc($art_result);
        $stats['total_articles'] = $row['count'];
    }

    $pending_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM counselingsession WHERE Status = 'Pending'");
    if ($pending_result) {
        $row = mysqli_fetch_assoc($pending_result);
        $stats['total_pending'] = $row['count'];
    }

    $activities = [];
    $activity_query = "SELECT 
        cs.*,
        u.Username as user_name,
        p.Name as psychologist_name,
        cs.Status as status,
        cs.CounselingDate as time
    FROM counselingsession cs
    LEFT JOIN user u ON cs.UserID = u.UserID
    LEFT JOIN psychologist p ON cs.PsychologistID = p.PsychologistID
    ORDER BY cs.CounselingDate DESC
    LIMIT 5";

    $activity_result = mysqli_query($conn, $activity_query);
    if ($activity_result && mysqli_num_rows($activity_result) > 0) {
        while ($row = mysqli_fetch_assoc($activity_result)) {
            $activities[] = $row;
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MindCare</title>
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
        }
        
        .text-center {
            text-align: center;
        }

        

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1eaf9;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            font-size: 28px;
            margin: 0;
            color: #2c345c;
        }
        
        .stat-card p {
            margin: 5px 0 0;
            color: #666;
            font-size: 0.9rem;
        }
        
        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1eaf9;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #2c345c;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .refresh-btn {
            background: #2c345c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .refresh-btn:hover {
            background: #052a54;
            transform: translateY(-2px);
        }
        
        .mb-20 {
            margin-bottom: 20px;
            padding-left:10px;
            border-radius: 5px;
        }
        
        .text-center {
            text-align: center;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-approved {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1eaf9;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="logo"><i class="fas fa-brain"></i> MindCare Admin</div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="admin_emergency.php"><i class="fas fa-ambulance"></i> Kontak Darurat</a></li>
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
                <h2>Dashboard Overview</h2>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
                        </div>
                        <div class="user-name"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></div>
                    </div>
                    <button class="refresh-btn" onclick="location.reload()">
                        <span style="font-size: 16px;">↻</span> Refresh
                    </button>
                </div>
            </div>
            
            <div class="card mb-20" style="background: linear-gradient(135deg, #4a6fa5 0%, #2c3e50 100%); color: white;">
                <h3>Selamat datang di Panel Admin</h3>
                <p>Kelola konten dan pantau aktivitas pengguna MindCare.</p>
                <p style="font-size: 12px; opacity: 0.8;">
                    <span style="font-size: 14px;">🕒</span> Terakhir update: <?php echo date('d M Y H:i:s'); ?>
                </p>
            </div>

            <div class="features-grid">
                <div class="card stat-card">
                    <span style="color: #4a6fa5; font-size: 30px;">👥</span>
                    <div>
                        <h3 id="stat-users"><?php echo $stats['total_users']; ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="card stat-card">
                    <span style="color: orange; font-size: 30px;">👨‍⚕️</span>
                    <div>
                        <h3 id="stat-psych"><?php echo $stats['total_psychologists']; ?></h3>
                        <p>Psikolog</p>
                    </div>
                </div>
                <div class="card stat-card">
                    <span style="color: #ef5350; font-size: 30px;">📄</span>
                    <div>
                        <h3 id="stat-articles"><?php echo $stats['total_articles']; ?></h3>
                        <p>Artikel</p>
                    </div>
                </div>
                <div class="card stat-card">
                    <span style="color: #fbc02d; font-size: 30px;">⏱️</span>
                    <div>
                        <h3 id="stat-pending"><?php echo $stats['total_pending']; ?></h3>
                        <p>Pending Request</p>
                    </div>
                </div>
            </div>

            <div class="card mt-20">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3>Aktivitas Terbaru</h3>
                    <span style="font-size: 12px; color: #888;">
                        <?php echo count($activities); ?> aktivitas
                    </span>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Psikolog</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($activities) > 0): ?>
                            <?php foreach ($activities as $activity): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($activity['user_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($activity['psychologist_name']); ?></td>
                                <td><?php echo date('d M', strtotime($activity['CounselingDate'])); ?></td>
                                <td>
                                    <span class="status-badge <?php 
                                        echo $activity['Status'] == 'Pending' ? 'status-pending' : 
                                            ($activity['Status'] == 'Approved' ? 'status-approved' : 'status-rejected'); 
                                    ?>">
                                        <?php echo $activity['Status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('H:i', strtotime($activity['time'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">
                                    <span style="font-size: 30px; color: #ddd; margin: 20px; display: block;">📭</span>
                                    <p>Belum ada aktivitas</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card chart-container">
                <h3>Statistik Sistem</h3>
                <div style="height: 300px; position: relative;">
                    <canvas id="statsChart"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Buat chartnya
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('statsChart');
            const ctx = canvas.getContext('2d');
            
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = 300;
            
            const stats = [
                <?php echo $stats['total_users']; ?>,
                <?php echo $stats['total_psychologists']; ?>,
                <?php echo $stats['total_articles']; ?>,
                <?php echo $stats['total_pending']; ?>
            ];
            
            const labels = ['Users', 'Psikolog', 'Artikel', 'Pending'];
            const colors = ['#4a6fa5', 'orange', '#ef5350', '#fbc02d'];
            
            const maxValue = Math.max(...stats);
            
            
            const padding = 40;
            const chartWidth = canvas.width - padding * 2;
            const chartHeight = canvas.height - padding * 2;
            const barWidth = (chartWidth / stats.length) * 0.6;
            
            
            ctx.strokeStyle = '#e1eaf9';
            ctx.lineWidth = 1;
            
            for (let i = 0; i <= 5; i++) {
                const y = padding + (chartHeight / 5) * i;
                ctx.beginPath();
                ctx.moveTo(padding, y);
                ctx.lineTo(canvas.width - padding, y);
                ctx.stroke();
                
                ctx.fillStyle = '#666';
                ctx.font = '12px Arial';
                ctx.textAlign = 'right';
                ctx.fillText(Math.round(maxValue * (5 - i) / 5), padding - 10, y + 4);
            }
            
            for (let i = 0; i < stats.length; i++) {
                const x = padding + i * (chartWidth / stats.length) + (chartWidth / stats.length - barWidth) / 2;
                const barHeight = (stats[i] / maxValue) * chartHeight;
                const y = padding + chartHeight - barHeight;
                
                ctx.fillStyle = colors[i];
                ctx.fillRect(x, y, barWidth, barHeight);
                
                ctx.beginPath();
                ctx.moveTo(x, y);
                ctx.lineTo(x + barWidth, y);
                ctx.lineTo(x + barWidth, y + Math.min(10, barHeight));
                ctx.quadraticCurveTo(x + barWidth, y, x + barWidth - Math.min(10, barWidth), y);
                ctx.closePath();
                ctx.fill();
                
                ctx.fillStyle = '#333';
                ctx.font = 'bold 14px Arial';
                ctx.textAlign = 'center';
                ctx.fillText(stats[i], x + barWidth / 2, y - 10);
                
                ctx.fillStyle = '#666';
                ctx.font = '12px Arial';
                ctx.fillText(labels[i], x + barWidth / 2, canvas.height - padding + 20);
            }
            
            ctx.beginPath();
            ctx.moveTo(padding, padding);
            ctx.lineTo(padding, padding + chartHeight);
            ctx.lineTo(canvas.width - padding, padding + chartHeight);
            ctx.strokeStyle = '#2c345c';
            ctx.lineWidth = 2;
            ctx.stroke();
            
            ctx.fillStyle = '#2c345c';
            ctx.font = 'bold 16px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('Statistik Sistem', canvas.width / 2, 20);
            
            setInterval(() => {
                location.reload();
            }, 30000);
        });
        
        window.addEventListener('resize', function() {
            const canvas = document.getElementById('statsChart');
            const event = new Event('DOMContentLoaded');
            document.dispatchEvent(event);
        });
    </script>
</body>
</html>
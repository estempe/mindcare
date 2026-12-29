<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    include 'config.php';
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT Username FROM user WHERE UserID = '$user_id'";
    $result = mysqli_query($conn, $sql);
    $username = 'User';

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $username = $user['Username'];
    }

    $success_msg = '';
    $error_msg = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_konseling'])) {
        $psychologist_id = mysqli_real_escape_string($conn, $_POST['psychologist_id']);
        $counseling_type = mysqli_real_escape_string($conn, $_POST['counseling_type']);
        $counseling_date = mysqli_real_escape_string($conn, $_POST['counseling_date']);
        $duration = mysqli_real_escape_string($conn, $_POST['duration']);
        $notes = mysqli_real_escape_string($conn, $_POST['notes']);
        
        // Generate SessionID
        $last_session = mysqli_query($conn, "SELECT MAX(SessionID) as max_id FROM counselingsession");
        $row = mysqli_fetch_assoc($last_session);
        $session_id = $row['max_id'] ? $row['max_id'] + 1 : 100001;
        
        $admin_id = 'ADM001'; 
        $status = 'Pending';
        
        $insert_sql = "INSERT INTO counselingsession 
                    (SessionID, UserID, PsychologistID, AdminID, CounselingType, CounselingDate, Duration, Notes, Status) 
                    VALUES ('$session_id', '$user_id', '$psychologist_id', '$admin_id', '$counseling_type', '$counseling_date', '$duration', '$notes', '$status')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $success_msg = "Permintaan konseling berhasil dikirim! Menunggu konfirmasi admin.";
        } else {
            $error_msg = "Gagal mengirim permintaan: " . mysqli_error($conn);
        }
    }

    // Ambil data psikolog
    $psychologists = [];
    $psych_result = mysqli_query($conn, "SELECT * FROM psychologist ORDER BY Name");
    if ($psych_result && mysqli_num_rows($psych_result) > 0) {
        while ($row = mysqli_fetch_assoc($psych_result)) {
            $psychologists[] = $row;
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konseling - MindCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        footer {
            background: rgba(219, 235, 251, 1) !important;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-brain"></i> MindCare</div>
        <nav>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="edukasi.php">Edukasi</a></li>
                <li><a href="tes.php">Tes Mandiri</a></li>
                <li><a href="konseling.php" class="active">Konseling</a></li>
                <li><a href="forum.php">Forum</a></li>
            </ul>
        </nav>

        <div class="user-box">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                </div>
                <div class="user-name">
                    <?php echo htmlspecialchars($username); ?>
                </div>
            </div>
            <a href="logout.php" class="btn-logout" onclick="return confirmLogout()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Layanan Konseling Profesional</h2>
            <p class="mb-20">Pilih profesional yang sesuai dengan kebutuhanmu. Konsultasi dilakukan secara online via chat, video call, atau telepon.</p>
            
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
            
            <div class="features-grid">
                <?php if (count($psychologists) > 0): ?>
                    <?php foreach ($psychologists as $psych): ?>
                    <div class="card">
                        <img src="assets/dokter<?php echo $psych['PsychologistID'] == 'PSY001' ? '3' : ($psych['PsychologistID'] == 'PSY002' ? '1' : '2'); ?>.jpeg" 
                             class="doctor-img" alt="<?php echo $psych['Name']; ?>" 
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                        
                        <h3><?php echo $psych['Name']; ?></h3>
                        <p style="color: #666; font-size: 14px; margin-bottom: 10px;">
                            <i class="fas fa-graduation-cap"></i> <?php echo $psych['Education']; ?>
                        </p>
                        <p style="color: #666; font-size: 14px; margin-bottom: 10px;">
                            <i class="fas fa-star"></i> <?php echo $psych['Specialization']; ?>
                        </p>
                        
                        <div class="mb-20">
                            <?php if ($psych['Availability'] == 'Available'): ?>
                                <span class="status-badge" style="background: #4CAF50; color: white;">
                                    <i class="fas fa-check-circle"></i> Tersedia
                                </span>
                            <?php elseif ($psych['Availability'] == 'Busy'): ?>
                                <span class="status-badge" style="background: #FF9800; color: white;">
                                    <i class="fas fa-clock"></i> Sibuk
                                </span>
                            <?php else: ?>
                                <span class="status-badge" style="background: #F44336; color: white;">
                                    <i class="fas fa-times-circle"></i> Jadwal Penuh
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <button class="btn btn-primary btn-block" 
                                onclick="openRequestModal('<?php echo $psych['PsychologistID']; ?>', '<?php echo addslashes($psych['Name']); ?>')"
                                <?php echo $psych['Availability'] == 'Full' ? 'disabled' : ''; ?>>
                            <?php echo $psych['Availability'] == 'Full' ? 'Buat Janji' : 'Request Konseling'; ?>
                        </button>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card">
                        <img src="assets/dokter3.jpeg" class="doctor-img" alt="Dokter" 
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                        <h3>Dr. Sarah Utami, M.Psi</h3>
                        <p style="color: #666; font-size: 14px;">Psikolog Klinis</p>
                        <span class="status-badge" style="background: #4CAF50; color: white;">
                            <i class="fas fa-check-circle"></i> Tersedia
                        </span>
                        <button class="btn btn-primary btn-block mt-20" onclick="openRequestModal('PSY001', 'Dr. Sarah Utami, M.Psi')">
                            Request Konseling
                        </button>
                    </div>
                    
                    <div class="card">
                        <img src="assets/dokter1.jpeg" class="doctor-img" alt="Dokter" 
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                        <h3>dr. Budi Santoso, Sp.KJ</h3>
                        <p style="color: #666; font-size: 14px;">Psikiater</p>
                        <span class="status-badge" style="background: #FF9800; color: white;">
                            <i class="fas fa-clock"></i> Sibuk
                        </span>
                        <button class="btn btn-primary btn-block mt-20" onclick="openRequestModal('PSY002', 'dr. Budi Santoso, Sp.KJ')">
                            Request Konseling
                        </button>
                    </div>
                    
                    <div class="card">
                        <img src="assets/dokter2.jpeg" class="doctor-img" alt="Dokter" 
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                        <h3>Dinda Pertiwi, S.Psi</h3>
                        <p style="color: #666; font-size: 14px;">Konselor Teman Sebaya</p>
                        <span class="status-badge" style="background: #F44336; color: white;">
                            <i class="fas fa-times-circle"></i> Jadwal Penuh
                        </span>
                        <button class="btn btn-outline btn-block mt-20" onclick="openRequestModal('PSY003', 'Dinda Pertiwi, S.Psi')" disabled>
                            Buat Janji
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modal Request Konseling -->
    <div id="requestModal" class="modal-overlay">
        <div class="modal-content">
            <h2>Request Konseling</h2>
            <p id="modalPsychologistName" style="color: #666; margin-bottom: 20px;"></p>
            
            <form method="POST" action="" id="requestForm">
                <input type="hidden" name="psychologist_id" id="psychologist_id">
                <input type="hidden" name="request_konseling" value="1">
                
                <div class="form-group">
                    <label for="counseling_type">Jenis Konseling:</label>
                    <select name="counseling_type" id="counseling_type" class="form-control" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Chat Online">Chat Online</option>
                        <option value="Video Call">Video Call</option>
                        <option value="Telepon">Telepon</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="counseling_date">Tanggal & Waktu:</label>
                    <input type="datetime-local" name="counseling_date" id="counseling_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="duration">Durasi:</label>
                    <select name="duration" id="duration" class="form-control" required>
                        <option value="">-- Pilih Durasi --</option>
                        <option value="30 menit">30 menit</option>
                        <option value="1 jam">1 jam</option>
                        <option value="1.5 jam">1.5 jam</option>
                        <option value="2 jam">2 jam</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="notes">Catatan/Keluhan:</label>
                    <textarea name="notes" id="notes" class="form-control" 
                              placeholder="Ceritakan keluhan atau permasalahan yang Anda alami..." 
                              rows="4" required></textarea>
                </div>
                
                <div class="result-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Request
                    </button>
                    <button type="button" class="btn btn-outline" onclick="closeRequestModal()">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="logo footer-logo"><i class="fas fa-brain"></i> MindCare</div>
            <div class="copyright">© 2025 Kelompok 3. All Rights Reserved.</div>
        </div>
    </footer>

    <div class="sos-btn">
        <i class="fas fa-phone-alt"></i> SOS / Darurat
    </div>

    <script>
        function openRequestModal(psychId, psychName) {
            document.getElementById('psychologist_id').value = psychId;
            document.getElementById('modalPsychologistName').textContent = 'Dengan: ' + psychName;
            
            // Set minimum date ke sekarang
            const today = new Date().toISOString().slice(0, 16);
            document.getElementById('counseling_date').min = today;
            
            document.getElementById('requestModal').style.display = 'flex';
        }
        
        function closeRequestModal() {
            document.getElementById('requestModal').style.display = 'none';
            document.getElementById('requestForm').reset();
        }
        
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Di semua halaman ganti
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
            
            const modal = document.getElementById('requestModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeRequestModal();
                    }
                });
            }
            
            // Set default date 
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            tomorrow.setHours(10, 0, 0, 0);
            const tomorrowStr = tomorrow.toISOString().slice(0, 16);
            document.getElementById('counseling_date').value = tomorrowStr;
        });
    </script>
</body>
</html>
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

    $test_submitted = false;
    $test_data = null;
    $error_msg = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_test'])) {
        $total_score = 0;
        for ($i = 1; $i <= 5; $i++) {
            if (isset($_POST["q$i"])) {
                $total_score += intval($_POST["q$i"]);
            }
        }
        
        if ($total_score <= 5) {
            $feedback = "Kondisi Mental Anda Sehat. Pertahankan gaya hidup positif!";
            $consult_link = "edukasi.php";
            $consult_text = "Lihat Artikel Edukasi";
            $icon = "fas fa-smile";
            $icon_color = "#26a69a";
            $score_color = "#26a69a";
        } elseif ($total_score <= 10) {
            $feedback = "Indikasi Stres Ringan hingga Sedang. Istirahatlah sejenak.";
            $consult_link = "konseling.php";
            $consult_text = "Cari Konselor";
            $icon = "fas fa-meh";
            $icon_color = "#fbc02d";
            $score_color = "#fbc02d";
        } else {
            $feedback = "Indikasi Stres Sedang/Berat. Disarankan konsultasi profesional.";
            $consult_link = "konseling.php";
            $consult_text = "Cari Konselor";
            $icon = "fas fa-clipboard-check";
            $icon_color = "#bf5e4f";
            $score_color = "#bf5e4f";
        }
        
        $last_test = mysqli_query($conn, "SELECT MAX(TestID) as max_id FROM mentalhealthtest");
        $row = mysqli_fetch_assoc($last_test);
        $last_id = $row['max_id'];
        
        if ($last_id) {
            $num = intval(substr($last_id, 1));
            $new_num = $num + 1;
            $test_id = 'T' . str_pad($new_num, 5, '0', STR_PAD_LEFT);
        } else {
            $test_id = 'T00001';
        }
        
        $test_date = date('Y-m-d');
        
        $insert_sql = "INSERT INTO mentalhealthtest (TestID, UserID, TestDate, Score, Feedback) 
                    VALUES ('$test_id', '$user_id', '$test_date', '$total_score', '$feedback')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $test_submitted = true;
            $test_data = [
                'score' => $total_score,
                'feedback' => $feedback,
                'consult_link' => $consult_link,
                'consult_text' => $consult_text,
                'icon' => $icon,
                'icon_color' => $icon_color,
                'score_color' => $score_color
            ];
        } else {
            $error_msg = "Gagal menyimpan hasil tes: " . mysqli_error($conn);
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Mandiri - MindCare</title>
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
                <li><a href="tes.php" class="active">Tes Mandiri</a></li>
                <li><a href="konseling.php">Konseling</a></li>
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
            <?php if ($error_msg): ?>
                <div class="notification error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!$test_submitted): ?>
            <div id="quizSection" class="fade-in">
                <h2>Tes Kesehatan Mental Mandiri</h2>
                <p class="mb-20">Jawab pertanyaan berikut berdasarkan perasaan Anda selama <strong>2 minggu terakhir</strong>.</p>

                <div class="card">
                    <form method="POST" action="" id="mentalHealthForm">
                        <input type="hidden" name="submit_test" value="1">
                        
                        <?php for ($q = 1; $q <= 5; $q++): ?>
                        <div class="quiz-item">
                            <p>
                                <?php 
                                $questions = [
                                    1 => 'Saya merasa cemas, gelisah, atau tegang.',
                                    2 => 'Saya tidak mampu menghentikan atau mengendalikan kekhawatiran.',
                                    3 => 'Saya merasa sedih, tertekan, atau putus asa.',
                                    4 => 'Saya kehilangan minat atau kesenangan dalam melakukan sesuatu.',
                                    5 => 'Saya merasa sulit tidur atau tidur terlalu banyak.'
                                ];
                                echo $q . '. ' . $questions[$q];
                                ?>
                            </p>
                            <div class="quiz-options">
                                <?php 
                                $options = [
                                    ['value' => 0, 'text' => 'Tidak Pernah'],
                                    ['value' => 1, 'text' => 'Jarang'],
                                    ['value' => 2, 'text' => 'Sering'],
                                    ['value' => 3, 'text' => 'Selalu']
                                ];
                                foreach ($options as $option): 
                                ?>
                                <label class="option-label">
                                    <input type="radio" name="q<?php echo $q; ?>" value="<?php echo $option['value']; ?>" required>
                                    <div class="option-btn"><?php echo $option['value']; ?> - <?php echo $option['text']; ?></div>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endfor; ?>
                        
                        <button type="submit" class="btn btn-primary btn-block mt-20">
                            <i class="fas fa-paper-plane"></i> Kirim Jawaban
                        </button>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <div id="resultSection" class="fade-in">
                <div class="result-card">
                    <div class="result-icon" style="color: <?php echo $test_data['icon_color']; ?>;">
                        <i class="<?php echo $test_data['icon']; ?>"></i>
                    </div>
                    <h2 class="result-title">Hasil Tes Anda</h2>
                    <div class="score-box">
                        <span class="score-number" style="color: <?php echo $test_data['score_color']; ?>;">
                            <?php echo $test_data['score']; ?>
                        </span>
                        <span class="score-total">/ 15</span>
                    </div>
                    <p class="result-desc">
                        <?php echo $test_data['feedback']; ?>
                    </p>
                    <div class="result-buttons">
                        <a href="tes.php" class="btn btn-outline">
                            <i class="fas fa-redo"></i> Ulangi Tes
                        </a>
                        <a href="<?php echo $test_data['consult_link']; ?>" class="btn btn-primary">
                            <i class="fas fa-comments"></i> <?php echo $test_data['consult_text']; ?>
                        </a>
                    </div>
                    
                    <div class="mt-20" style="padding-top: 20px; border-top: 1px solid #eee;">
                        <p style="font-size: 12px; color: #888;">
                            <i class="fas fa-info-circle"></i> Hasil tes telah disimpan di riwayat Anda.
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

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
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const sosBtn = document.querySelector('.sos-btn');
            if (sosBtn) {
                sosBtn.addEventListener('click', function() {
                    alert('Kontak Darurat:\n\n🚑 Ambulance: 119\n🏥 Hotline Kemenkes: 119 ext 8\n💙 Lembaga Pencegahan Bunuh Diri: 119');
                });
            }
            
            const optionButtons = document.querySelectorAll('.option-btn');
            optionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const radioName = this.closest('.option-label').querySelector('input[type="radio"]').name;
                    const allOptions = document.querySelectorAll(`input[name="${radioName}"] + .option-btn`);
                    
                    allOptions.forEach(opt => {
                        opt.style.transform = 'scale(1)';
                        opt.style.boxShadow = 'none';
                    });
                    
                    this.style.transform = 'scale(1.05)';
                    this.style.boxShadow = '0 3px 10px rgba(74, 111, 165, 0.2)';
                });
            });
        });
    </script>
</body>
</html>
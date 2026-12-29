<?php

    session_start();
    include 'config.php';

    // Ambil kontak darurat dari database
    $emergency_contacts = [];
    $query = "SELECT ServiceName, EmergencyNum, ServiceType FROM emergencycontact ORDER BY ServiceType";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $emergency_contacts[] = $row;
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Darurat - MindCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .emergency-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .emergency-header {
            background: linear-gradient(135deg, #ef5350 0%, #d32f2f 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(239, 83, 80, 0.3);
        }
        
        .emergency-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border-left: 5px solid #ef5350;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .emergency-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        
        .emergency-card.medical {
            border-left-color: #26a69a;
        }
        
        .emergency-card.security {
            border-left-color: #4a6fa5;
        }
        
        .emergency-card.psychological {
            border-left-color: #7e57c2;
        }
        
        .emergency-icon {
            font-size: 24px;
            margin-right: 15px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .emergency-icon.medical { background: #26a69a; }
        .emergency-icon.security { background: #4a6fa5; }
        .emergency-icon.psychological { background: #7e57c2; }
        
        .emergency-number {
            font-size: 20px;
            font-weight: bold;
            color: #ef5350;
            margin-top: 5px;
        }
        
        .emergency-type {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 5px;
        }
        
        .emergency-type.medical { background: #e0f2f1; color: #00796b; }
        .emergency-type.security { background: #e8eaf6; color: #283593; }
        .emergency-type.psychological { background: #f3e5f5; color: #4a148c; }
        
        .call-button {
            background: #ef5350;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            width: 100%;
            transition: background 0.3s;
        }
        
        .call-button:hover {
            background: #d32f2f;
        }

        footer {
            background: rgba(219, 235, 251, 1) !important;
        }
        

    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-brain"></i> MindCare</div>
        <a href="javascript:history.back()" class="back-button" style="color: #666;">
        </a>
    </header>

    <main>
        <div class="emergency-container">
            <div class="emergency-header">
                <h1><i class="fas fa-phone-alt"></i> SOS / Darurat</h1>
                <p>Hubungi layanan darurat sesuai kebutuhan Anda</p>
            </div>
            
            <?php if (count($emergency_contacts) > 0): ?>
                <?php foreach ($emergency_contacts as $contact): ?>
                <?php
                $card_class = '';
                $icon_class = '';
                $type_class = '';
                
                switch($contact['ServiceType']) {
                    case 'Medis':
                        $card_class = 'emergency-card medical';
                        $icon_class = 'emergency-icon medical';
                        $type_class = 'emergency-type medical';
                        $icon = 'fas fa-ambulance';
                        break;
                    case 'Keamanan':
                        $card_class = 'emergency-card security';
                        $icon_class = 'emergency-icon security';
                        $type_class = 'emergency-type security';
                        $icon = 'fas fa-shield-alt';
                        break;
                    case 'Psikologis':
                        $card_class = 'emergency-card psychological';
                        $icon_class = 'emergency-icon psychological';
                        $type_class = 'emergency-type psychological';
                        $icon = 'fas fa-heartbeat';
                        break;
                }
                ?>
                <div class="<?php echo $card_class; ?>" 
                     onclick="callEmergency('<?php echo $contact['EmergencyNum']; ?>', '<?php echo $contact['ServiceName']; ?>')">
                    <div style="display: flex; align-items: center;">
                        <div class="<?php echo $icon_class; ?>">
                            <i class="<?php echo $icon; ?>"></i>
                        </div>
                        <div style="flex: 1;">
                            <h3 style="margin: 0 0 5px 0;"><?php echo htmlspecialchars($contact['ServiceName']); ?></h3>
                            <div class="<?php echo $type_class; ?>">
                                <?php echo $contact['ServiceType']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="emergency-number">
                        <?php echo htmlspecialchars($contact['EmergencyNum']); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card text-center" style="padding: 40px;">
                    <i class="fas fa-ambulance" style="font-size: 50px; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>Belum ada kontak darurat</h3>
                    <p>Admin belum menambahkan kontak darurat</p>
                </div>
            <?php endif; ?>
            
            <button class="call-button" onclick="callEmergency('119', 'Ambulance')">
                <i class="fas fa-phone"></i> PANGGIL DARURAT (119)
            </button>
            
            <div style="margin-top: 30px; padding: 20px; background: #fff3cd; border-radius: 10px; border: 1px solid #ffeaa7;">
                <h4><i class="fas fa-info-circle"></i> Informasi Penting:</h4>
                <ul style="margin: 10px 0 0 20px;">
                    <li>Gunakan layanan ini hanya dalam keadaan darurat</li>
                    <li>Pastikan Anda berada di lokasi yang aman sebelum menghubungi</li>
                    <li>Siapkan informasi penting: lokasi, kejadian, dan identitas</li>
                </ul>
            </div>
        </div>
    </main>

    <script>
        function callEmergency(number, serviceName) {
            const cleanNumber = number.replace(/\D/g, '');
            
            if (confirm(`Hubungi ${serviceName} (${number})?`)) {
                if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                    window.location.href = 'tel:' + cleanNumber;
                } else {
                    alert(`Nomor ${serviceName}: ${number}\n\nDi perangkat mobile, ini akan membuka aplikasi telepon.`);
                }
            }
        }
        
        // Auto close setelah 30 detik
        if (window.opener) {
            setTimeout(() => {
                window.close();
            }, 30000);
        }
    </script>
</body>
</html>
<?php
    header('Content-Type: text/html');

    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'mindcare';

    $conn = new mysqli($host, $username, $password, $database);

    if ($conn->connect_error) {
        die("Koneksi database gagal");
    }

    $sql = "SELECT ServiceName, EmergencyNum, ServiceType FROM emergencycontact ORDER BY ServiceType";
    $result = $conn->query($sql);

    $emergencyContacts = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $emergencyContacts[] = $row;
        }
    }

    $conn->close();
?>

<div class="emergency-btn-group">
    <?php if (empty($emergencyContacts)): ?>
        <button class="emer-btn">
            <i class="fas fa-ambulance"></i> Ambulance (119)
        </button>
        <button class="emer-btn">
            <i class="fas fa-heartbeat"></i> Hotline Kemenkes (119 ext 8)
        </button>
        <button class="emer-btn">
            <i class="fas fa-globe"></i> Lembaga Pencegahan Bunuh Diri (1199)
        </button>
    <?php else: ?>
        <?php foreach ($emergencyContacts as $contact): ?>
        <?php 
            $icon = 'fas fa-phone-alt';
            if ($contact['ServiceType'] === 'Medis') {
                $icon = 'fas fa-ambulance';
            } elseif ($contact['ServiceType'] === 'Keamanan') {
                $icon = 'fas fa-shield-alt';
            } elseif ($contact['ServiceType'] === 'Psikologis') {
                $icon = 'fas fa-heartbeat';
            }
        ?>
        <button class="emer-btn" onclick="callEmergency('<?php echo $contact['EmergencyNum']; ?>')">
            <i class="<?php echo $icon; ?>"></i> 
            <?php echo htmlspecialchars($contact['ServiceName']); ?> (<?php echo htmlspecialchars($contact['EmergencyNum']); ?>)
        </button>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function callEmergency(number) {
    var cleanNumber = number.replace(/\D/g, '');
    
    if (confirm('Hubungi ' + number + '?')) {

        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            window.location.href = 'tel:' + cleanNumber;
        } else {
            alert('Nomor yang akan dihubungi: ' + number + '\n\nDi perangkat mobile, ini akan membuka aplikasi telepon.');
        }
    }
}
</script>
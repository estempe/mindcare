<?php

    session_start();
    include 'config.php';

    // Hanya admin yang bisa akses
    if (!isset($_SESSION['admin_id'])) {
        header("Location: admin_login.php");
        exit;
    }

    // untuk mendptkan nomor darurat
    function getEmergencyContacts($conn) {
        $sql = "SELECT ServiceName, EmergencyNum, ServiceType FROM emergencycontact ORDER BY ServiceType, ServiceName";
        $result = $conn->query($sql);
        
        $contacts = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $contacts[] = $row;
            }
        }
        
        return $contacts;
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            // Tambah kontak baru
            $serviceName = trim($_POST['service_name'] ?? '');
            $emergencyNum = trim($_POST['emergency_num'] ?? '');
            $serviceType = $_POST['service_type'] ?? '';
            $adminID = $_SESSION['admin_id'] ?? 'ADM001';
            
            // Validasi
            if (empty($serviceName) || empty($emergencyNum) || empty($serviceType)) {
                $_SESSION['error'] = "Semua field harus diisi!";
            } else {
                // Cek apakah sudah ada
                $check_sql = "SELECT ServiceName FROM emergencycontact WHERE ServiceName = ?";
                $check_stmt = $conn->prepare($check_sql);
                $check_stmt->bind_param("s", $serviceName);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
                
                if ($check_result->num_rows > 0) {
                    $_SESSION['error'] = "Nama layanan sudah ada!";
                } else {
                    $sql = "INSERT INTO emergencycontact (ServiceName, EmergencyNum, AdminID, ServiceType) 
                            VALUES (?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ssss", $serviceName, $emergencyNum, $adminID, $serviceType);
                    
                    if ($stmt->execute()) {
                        $_SESSION['success'] = "Kontak darurat berhasil ditambahkan!";
                    } else {
                        $_SESSION['error'] = "Gagal menambahkan kontak: " . $conn->error;
                    }
                    $stmt->close();
                }
                $check_stmt->close();
            }
            
        } elseif ($_POST['action'] === 'delete') {
            // Hapus kontak
            $serviceName = trim($_POST['service_name'] ?? '');
            
            if (empty($serviceName)) {
                $_SESSION['error'] = "Nama layanan tidak valid!";
            } else {
                $sql = "DELETE FROM emergencycontact WHERE ServiceName = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $serviceName);
                
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Kontak berhasil dihapus!";
                } else {
                    $_SESSION['error'] = "Gagal menghapus kontak: " . $conn->error;
                }
                $stmt->close();
            }
        }
        
        // Redirect kembali ke halaman emergency
        header("Location: admin_emergency.php");
        exit();
    }

    // untuk render kontak
    function renderEmergencyContactsTable($conn) {
        $contacts = getEmergencyContacts($conn);
        
        if (empty($contacts)) {
            return '<tr>
                        <td colspan="4" style="text-align: center; padding: 20px;">
                            <i class="fas fa-inbox" style="font-size: 30px; color: #ddd; display: block; margin-bottom: 10px;"></i>
                            Belum ada kontak darurat. Tambahkan kontak baru.
                        </td>
                    </tr>';
        }
        
        $html = '';
        foreach ($contacts as $contact) {
            $html .= '<tr>
                        <td>' . htmlspecialchars($contact['ServiceName']) . '</td>
                        <td style="color:#ef5350; font-weight:bold;">' . htmlspecialchars($contact['EmergencyNum']) . '</td>
                        <td>
                            <span class="status-badge">' . htmlspecialchars($contact['ServiceType']) . '</span>
                        </td>
                        <td>
                            <form method="POST" action="emergency_crud.php" style="display: inline;" 
                                onsubmit="return confirm(\'Hapus kontak ' . htmlspecialchars($contact['ServiceName']) . '?\')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="service_name" value="' . htmlspecialchars($contact['ServiceName']) . '">
                                <button type="submit" class="btn btn-outline btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>';
        }
        
        return $html;
    }

    // Untuk AJAX request 
    if (isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        
        if ($_GET['ajax'] === 'get_contacts') {
            $contacts = getEmergencyContacts($conn);
            echo json_encode(['success' => true, 'data' => $contacts]);
        }
        
        exit;
    }
?>
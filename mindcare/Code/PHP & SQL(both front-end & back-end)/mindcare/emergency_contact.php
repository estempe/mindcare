<?php

    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'mindcare';

    $conn = new mysqli($host, $username, $password, $database);

    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }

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
            $serviceName = $_POST['service_name'];
            $emergencyNum = $_POST['emergency_num'];
            $serviceType = $_POST['service_type'];
            $adminID = 'ADM001'; 
            
            if (empty($serviceName) || empty($emergencyNum) || empty($serviceType)) {
                $_SESSION['error'] = "Semua field harus diisi!";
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
            }
            
            header("Location: admin_emergency.php");
            exit();
        }
        
        if ($_POST['action'] === 'delete') {
            $serviceName = $_POST['service_name'];
            
            $sql = "DELETE FROM emergencycontact WHERE ServiceName = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $serviceName);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Kontak berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus kontak: " . $conn->error;
            }
            
            header("Location: admin_emergency.php");
            exit();
        }
    }

    $contacts = getEmergencyContacts($conn);
?>
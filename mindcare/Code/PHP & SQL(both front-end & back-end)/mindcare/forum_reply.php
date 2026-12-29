<?php
    session_start();
    include 'config.php';

    $is_user_logged_in = isset($_SESSION['user_id']);
    $is_admin_logged_in = isset($_SESSION['admin_id']);

    if (!$is_user_logged_in && !$is_admin_logged_in) {
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['thread_id']) && isset($_POST['reply_content'])) {
        $thread_id = mysqli_real_escape_string($conn, $_POST['thread_id']);
        $reply_content = mysqli_real_escape_string($conn, $_POST['reply_content']);
        
        if (empty($reply_content)) {
            echo json_encode(['success' => false, 'message' => 'Konten balasan tidak boleh kosong']);
            exit;
        }
        
        // Tentukan UserID atau AdminID
        $user_id = null;
        $is_admin_reply = false;
        $username = '';
        
        if ($is_admin_logged_in) {
            // Admin yang reply
            $is_admin_reply = true;
            $admin_id = $_SESSION['admin_id'];
            
            // Ambil nama admin
            $admin_query = "SELECT Name FROM admin WHERE AdminID = '$admin_id'";
            $admin_result = mysqli_query($conn, $admin_query);
            if ($admin_result && mysqli_num_rows($admin_result) > 0) {
                $admin = mysqli_fetch_assoc($admin_result);
                $username = $admin['Name'] . ' (Admin)';
            } else {
                $username = 'Admin';
            }
        } else {
            // User yang reply
            $user_id = $_SESSION['user_id'];
            
            // Ambil username user
            $user_query = "SELECT Username FROM user WHERE UserID = '$user_id'";
            $user_result = mysqli_query($conn, $user_query);
            if ($user_result && mysqli_num_rows($user_result) > 0) {
                $user = mysqli_fetch_assoc($user_result);
                $username = $user['Username'];
            } else {
                $username = 'User';
            }
        }
        
        // Generate ReplyID
        $last_reply = mysqli_query($conn, "SELECT MAX(ReplyID) as max_id FROM forum_replies");
        $row = mysqli_fetch_assoc($last_reply);
        $last_id = $row['max_id'];
        
        if ($last_id) {
            $num = intval(substr($last_id, 4));
            $new_num = $num + 1;
            $reply_id = 'REPL' . str_pad($new_num, 3, '0', STR_PAD_LEFT);
        } else {
            $reply_id = 'REPL001';
        }
        
        // Insert reply ke database
        if ($is_admin_reply) {
            // Admin reply
            $insert_sql = "INSERT INTO forum_replies (ReplyID, ThreadID, AdminID, ReplyContent) 
                        VALUES ('$reply_id', '$thread_id', '$admin_id', '$reply_content')";
        } else {
            // User reply
            $insert_sql = "INSERT INTO forum_replies (ReplyID, ThreadID, UserID, ReplyContent) 
                        VALUES ('$reply_id', '$thread_id', '$user_id', '$reply_content')";
        }
        
        if (mysqli_query($conn, $insert_sql)) {
            echo json_encode([
                'success' => true,
                'reply_id' => $reply_id,
                'username' => $username,
                'content' => $reply_content,
                'timestamp' => date('d M Y, H:i'),
                'is_admin' => $is_admin_reply
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengirim balasan: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
    }
?>
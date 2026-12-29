<?php
    session_start();

    $is_admin = isset($_SESSION['admin_id']);

    session_unset();
    session_destroy();

    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    if ($is_admin || isset($_GET['admin'])) {
        header("Location: index.php?logout=success");
    } else {
        header("Location: index.php?logout=success");
    }
    exit;
?>
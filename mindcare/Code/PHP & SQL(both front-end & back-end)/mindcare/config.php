<?php

    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "mindcare";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    // untuk koneksi procedural (untuk kode lama)
    function getConnection() {
        global $host, $user, $pass, $db;
        $link = mysqli_connect($host, $user, $pass, $db);
        if (!$link) {
            die("Koneksi procedural gagal: " . mysqli_connect_error());
        }
        mysqli_set_charset($link, "utf8mb4");
        return $link;
    }
?>
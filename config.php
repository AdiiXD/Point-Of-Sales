<?php
session_start();
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_pos_sederhana';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Gagal koneksi DB: " . mysqli_connect_error());

// Escape dasar (pengganti prepared statement)
function esc($data) {
    global $conn;
    return mysqli_real_escape_string($conn, $data);
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit;
}

// Cek login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) redirect('login.php');
}
?>
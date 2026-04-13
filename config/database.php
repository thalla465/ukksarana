<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
$conn = mysqli_connect("localhost", "root", "", "ukk_pengaduan");
if (!$conn) die("Koneksi gagal");

function q($s) { 
    global $conn; 
    return mysqli_query($conn, $s); 
}
?>
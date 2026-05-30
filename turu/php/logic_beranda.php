<?php
session_start();
include 'koneksi.php'; 
/** @var mysqli $conn */

$is_logged_in = false;
$huruf_awal = ""; 

if (isset($_SESSION['username'])) {
    $is_logged_in = true;
    $huruf_awal = strtoupper(substr($_SESSION['username'], 0, 1)); 
}

$daftar_kos = [];
$query_kos = @mysqli_query($conn, "SELECT * FROM kost ORDER BY id_kost DESC LIMIT 4");

if ($query_kos && mysqli_num_rows($query_kos) > 0) {
    while($row = mysqli_fetch_assoc($query_kos)) {
        $daftar_kos[] = $row;
    }
}
?>
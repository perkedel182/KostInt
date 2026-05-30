<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */

header('Content-Type: application/json');

$response = [
    'is_logged_in' => false,
    'huruf_awal'   => '',
    'daftar_kos'   => []
];

if (isset($_SESSION['username'])) {
    $response['is_logged_in'] = true;
    $response['huruf_awal'] = strtoupper(substr($_SESSION['username'], 0, 1)); 
}

$query_kos = mysqli_query($conn, "SELECT * FROM kost ORDER BY id_kost DESC LIMIT 4"); 

if ($query_kos) {
    while($row = mysqli_fetch_assoc($query_kos)) {
        $response['daftar_kos'][] = $row;
    }
}

echo json_encode($response);
?>
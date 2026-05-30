<?php
include 'koneksi.php';
/** @var mysqli $conn */
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $res = mysqli_query($conn, "SELECT * FROM mypickup");
    $data = mysqli_fetch_all($res, MYSQLI_ASSOC);
    echo json_encode([
        'total_kendaraan' => count($data),
        'list' => $data
    ]);
}
if ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $_DELETE);
    $id = $_DELETE['id_kost'];
    
    $hapus = mysqli_query($conn, "DELETE FROM kost WHERE id_kost = '$id'");
    if($hapus) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}
?>
<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $res  = mysqli_query($conn, "SELECT * FROM kost ORDER BY id_kost DESC");
        $data = mysqli_fetch_all($res, MYSQLI_ASSOC);
        echo json_encode($data);
        break;

    case 'POST':
        $id    = $_POST['id_kost'] ?? null;
        $nama  = $_POST['nama_kos'];
        $kota  = $_POST['kota'];
        $harga = $_POST['harga'];

        if ($id) {
            $sql = "UPDATE kost SET nama_kos='$nama', kota='$kota', harga_bulan='$harga' WHERE id_kost='$id'";
        } else {
            $sql = "INSERT INTO kost (nama_kos, kota, harga_bulan) VALUES ('$nama', '$kota', '$harga')";
        }

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'sukses']);
        }
        break;

    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $id = $_DELETE['id_kost'];
        
        $query = "DELETE FROM kost WHERE id_kost='$id'";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'sukses']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'pesan' => 'Method Tidak Diizinkan']);
        break;
}
?>
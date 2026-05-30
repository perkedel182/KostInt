<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $pemilik_res = mysqli_query($conn, "SELECT id_user, username, email AS email, 'pemilik' as role FROM pemilik ORDER BY id_user DESC");
        $penyewa_res = mysqli_query($conn, "SELECT id_user, username, email AS email, 'penyewa' as role FROM penyewa ORDER BY id_user DESC");
        
        $pemilik_data = mysqli_fetch_all($pemilik_res, MYSQLI_ASSOC);
        $penyewa_data = mysqli_fetch_all($penyewa_res, MYSQLI_ASSOC);
        
        $semua_user = array_merge($pemilik_data, $penyewa_data);
        echo json_encode($semua_user);
        break;

    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $role = mysqli_real_escape_string($conn, $_DELETE['role']);
        $id   = mysqli_real_escape_string($conn, $_DELETE['id_user']);

        if ($role === 'pemilik' || $role === 'penyewa') {
            $query_hapus = "DELETE FROM $role WHERE id_user = '$id'";
            if (mysqli_query($conn, $query_hapus)) {
                echo json_encode(['status' => 'sukses']);
            } else {
                echo json_encode(['status' => 'error', 'pesan' => mysqli_error($conn)]);
            }
        } else {
            echo json_encode(['status' => 'error', 'pesan' => 'Role tidak dikenali']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'pesan' => 'Method Not Allowed']);
        break;
}
mysqli_close($conn);
?>
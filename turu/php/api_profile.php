<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PUT, DELETE");

$conn = mysqli_connect("localhost", "root", "", "db_kostint");

if (!$conn) {
    die(json_encode(["status" => "error", "message" => "Koneksi Database Gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

$user_id = 1; 

switch ($method) {
   case 'GET':
    $sql_user = "SELECT * FROM tb_users WHERE id='$user_id'";
    $res_user = mysqli_query($conn, $sql_user);
    $user_data = mysqli_fetch_assoc($res_user);

    $sql_kost = "SELECT * FROM tb_pemesanan WHERE id_user='$user_id'";
    $res_kost = mysqli_query($conn, $sql_kost);
    $kost_history = mysqli_fetch_all($res_kost, MYSQLI_ASSOC);

    $sql_pickup = "SELECT * FROM tb_pickup WHERE id_user='$user_id'";
    $res_pickup = mysqli_query($conn, $sql_pickup);
    $pickup_history = mysqli_fetch_all($res_pickup, MYSQLI_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $user_data,
        "history_kost" => $kost_history,
        "history_pickup" => $pickup_history
    ]);
    break;

    case 'PUT':
        $nama = mysqli_real_escape_string($conn, $input['nama_lengkap']);
        $email = mysqli_real_escape_string($conn, $input['email']);
        $no_telepon = mysqli_real_escape_string($conn, $input['no_telepon']);
        $alamat = mysqli_real_escape_string($conn, $input['alamat']);

        $sql = "UPDATE tb_users SET nama_lengkap='$nama', email='$email', no_telepon='$no_telepon', alamat='$alamat' WHERE id='$user_id'";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "message" => "Profil berhasil diperbarui!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal update: " . mysqli_error($conn)]);
        }
        break;

    case 'DELETE':
        $sql = "DELETE FROM tb_users WHERE id='$user_id'";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "message" => "Akun berhasil dihapus permanen!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal hapus akun: " . mysqli_error($conn)]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Method tidak diizinkan"]);
        break;

        
}

mysqli_close($conn);
?>
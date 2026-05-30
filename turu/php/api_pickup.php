<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

$conn = mysqli_connect("localhost", "root", "", "db_kostint");

if (!$conn) {
    die(json_encode(["status" => "error", "message" => "Koneksi Gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        $sql = "SELECT * FROM tb_pickup ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case 'POST':
        $nama = mysqli_real_escape_string($conn, $input['nama_user']);
        $barang = mysqli_real_escape_string($conn, $input['barang']);
        $lokasi = mysqli_real_escape_string($conn, $input['titik_jemput']);

        $sql = "INSERT INTO tb_pickup (nama_user, barang, titik_jemput) VALUES ('$nama', '$barang', '$lokasi')";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "message" => "Request PickUp berhasil dibuat!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal: " . mysqli_error($conn)]);
        }
        break;

    case 'PUT':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $status = isset($input['status']) ? mysqli_real_escape_string($conn, $input['status']) : '';
            
            $sql = "UPDATE tb_pickup SET status='$status' WHERE id='$id'";
            if (mysqli_query($conn, $sql)) {
                echo json_encode(["status" => "success", "message" => "Status pesanan berhasil diperbarui"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal update: " . mysqli_error($conn)]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "ID tidak ditemukan"]);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $sql = "DELETE FROM tb_pickup WHERE id='$id'";
            if (mysqli_query($conn, $sql)) {
                echo json_encode(["status" => "success", "message" => "Pesanan berhasil dibatalkan"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal hapus: " . mysqli_error($conn)]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "ID tidak ditemukan"]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Method tidak diizinkan"]);
        break;
}

mysqli_close($conn);
?>
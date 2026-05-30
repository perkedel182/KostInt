<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_kostint';

error_reporting(0);

$conn = @new mysqli($host, $user, $pass, $db);

if (isset($_GET['api'])) {

    header('Content-Type: application/json');

    $method = $_SERVER['REQUEST_METHOD'];
    $api_endpoint = $_GET['api'];

    if ($conn->connect_error) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Koneksi database gagal!'
        ]);
        exit;
    }

    $input_data = json_decode(file_get_contents('php://input'), true);

    try {

        if ($api_endpoint === 'profile') {

            if ($method === 'GET') {

                $result = $conn->query("SELECT * FROM profile WHERE id=1");

                if ($result && $result->num_rows > 0) {

                    $profile = $result->fetch_assoc();

                } else {

                    $profile = [
                        'name' => 'Default User',
                        'role' => 'Pemilik Kost',
                        'email' => '-',
                        'phone' => '-',
                        'location' => '-'
                    ];
                }

                echo json_encode([
                    'status' => 'success',
                    'data' => $profile
                ]);
            }

            
            elseif ($method === 'PUT') {

                $stmt = $conn->prepare("
                    UPDATE profile 
                    SET 
                        name=?,
                        email=?,
                        phone=?,
                        location=?
                    WHERE id=1
                ");

                $stmt->bind_param(
                    "ssss",
                    $input_data['name'],
                    $input_data['email'],
                    $input_data['phone'],
                    $input_data['location']
                );

                if ($stmt->execute()) {

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Profile berhasil diupdate'
                    ]);

                } else {

                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Gagal update profile'
                    ]);
                }
            }
        }

        elseif ($api_endpoint === 'kost') {

            if ($method === 'GET') {

                $result = $conn->query("
                    SELECT * FROM kost 
                    ORDER BY id_kost DESC
                ");

                $kosts = [];

                while ($row = $result->fetch_assoc()) {
                    $kosts[] = $row;
                }

                echo json_encode([
                    'status' => 'success',
                    'data' => $kosts
                ]);
            }

            elseif ($method === 'POST') {

                $stmt = $conn->prepare("
                    INSERT INTO kost
                    (
                        id_pemilik,
                        nama_kos,
                        tipe_kos,
                        kota,
                        alamat_lengkap,
                        harga_bulan,
                        sisa_kamar,
                        fasilitas,
                        foto_utama,
                        deskripsi
                    )
                    VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "issssissss",

                    $input_data['id_pemilik'],
                    $input_data['nama_kos'],
                    $input_data['tipe_kos'],
                    $input_data['kota'],
                    $input_data['alamat_lengkap'],
                    $input_data['harga_bulan'],
                    $input_data['sisa_kamar'],
                    $input_data['fasilitas'],
                    $input_data['foto_utama'],
                    $input_data['deskripsi']
                );

                if ($stmt->execute()) {

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data kost berhasil ditambahkan'
                    ]);

                } else {

                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Gagal tambah kost'
                    ]);
                }
            }

            elseif ($method === 'PUT') {

                $id_kost = $_GET['id'];

                $stmt = $conn->prepare("
                    UPDATE kost
                    SET
                        nama_kos=?,
                        tipe_kos=?,
                        kota=?,
                        alamat_lengkap=?,
                        harga_bulan=?,
                        sisa_kamar=?,
                        fasilitas=?,
                        deskripsi=?
                    WHERE id_kost=?
                ");

                $stmt->bind_param(
                    "ssssisssi",

                    $input_data['nama_kos'],
                    $input_data['tipe_kos'],
                    $input_data['kota'],
                    $input_data['alamat_lengkap'],
                    $input_data['harga_bulan'],
                    $input_data['sisa_kamar'],
                    $input_data['fasilitas'],
                    $input_data['deskripsi'],
                    $id_kost
                );

                if ($stmt->execute()) {

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data kost berhasil diupdate'
                    ]);

                } else {

                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Gagal update kost'
                    ]);
                }
            }

            elseif ($method === 'DELETE') {

                $id_kost = $_GET['id'];

                $stmt = $conn->prepare("
                    DELETE FROM kost
                    WHERE id_kost=?
                ");

                $stmt->bind_param("i", $id_kost);

                if ($stmt->execute()) {

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Kost berhasil dihapus'
                    ]);

                } else {

                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Gagal hapus kost'
                    ]);
                }
            }
        }

    } catch (Exception $e) {

        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }

    exit;
}
?>
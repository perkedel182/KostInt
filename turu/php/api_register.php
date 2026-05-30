<?php
include 'koneksi.php';
/** @var mysqli $conn */

header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'pesan'  => 'Terjadi kesalahan sistem.'
];

switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        $username     = mysqli_real_escape_string($conn, $_POST['username']);
        $email        = mysqli_real_escape_string($conn, $_POST['email']);
        $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
        $no_hp        = mysqli_real_escape_string($conn, $_POST['no_hp']);
        $role         = mysqli_real_escape_string($conn, $_POST['role']);

        $password_mentah = $_POST['password'];
        $password_aman   = hash('sha256', $password_mentah);

        switch ($role) {
            case 'pemilik':
                $tabel_tujuan = 'pemilik';
                break;
            case 'penyewa':
                $tabel_tujuan = 'penyewa';
                break;
            default:
                $response['pesan'] = 'Role tidak valid!';
                echo json_encode($response);
                exit();
        }

        $cek_user = mysqli_query($conn, "SELECT username FROM $tabel_tujuan WHERE username='$username'");
        
        if (mysqli_num_rows($cek_user) > 0) {
            $response['pesan'] = 'Username sudah terdaftar, silakan cari yang lain!';
        } else {
            $sql = "INSERT INTO $tabel_tujuan (username, email, password, role, nama_lengkap, no_hp) 
                    VALUES ('$username', '$email', '$password_aman', '$role', '$nama_lengkap', '$no_hp')";

            if (mysqli_query($conn, $sql)) {
                $response['status'] = 'sukses';
                $response['pesan']  = 'Pendaftaran Berhasil! Silakan Login.';
            } else {
                $response['pesan'] = 'Gagal menyimpan ke database: ' . mysqli_error($conn);
            }
        }
        break;

    default:
        $response['pesan'] = 'Metode request tidak diizinkan.';
        break;
}

echo json_encode($response);
?>
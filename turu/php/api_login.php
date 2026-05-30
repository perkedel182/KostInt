<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */
header('Content-Type: application/json');

$response = [
    'status'   => 'error',
    'pesan'    => 'Terjadi kesalahan sistem.',
    'redirect' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    $password_mentah = $_POST['password'];
    $password_aman   = hash('sha256', $password_mentah); 

    if ($role != 'pemilik' && $role != 'penyewa') {
        $response['pesan'] = 'Role tidak valid!';
        echo json_encode($response);
        exit();
    }

    $query = "SELECT * FROM $role WHERE username='$username' AND password='$password_aman'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['id_user'] = $row['id_user']; 
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $role;

        $response['status'] = 'sukses';
        $response['pesan']  = 'Login berhasil! Memuat dashboard...';

        if ($role == 'pemilik') {
            $response['redirect'] = 'profile.html'; 
        } else {
            $response['redirect'] = 'beranda.html'; 
        }
    } else {
        $response['pesan'] = 'Username atau password salah, Bos!';
    }
}

echo json_encode($response);
?>
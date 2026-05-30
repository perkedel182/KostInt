<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */

if (isset($_POST['login_admin'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = hash('sha256', $_POST['password']);
    
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['id'] = $row['id']; 
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = 'admin'; 
        
        header("Location: admin_dashboard.php"); 
        exit();
    } else {
        echo "<script>alert('Akses Ditolak! Lu bukan Admin atau Password Salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
:root{
    --primary:#007bff;
    --bg:#f4f7f9;
    --white:#fff;
    --text:#333;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:var(--bg);

    display:flex;
    justify-content:center;
    align-items:center;

    min-height:100vh;
}

.login-box{
    width:100%;
    max-width:400px;

    background:var(--white);

    padding:40px;
    border-radius:16px;

    border-top:5px solid var(--primary);

    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.login-box h1{
    margin-bottom:10px;
    color:var(--text);
}

.login-box p{
    color:#666;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    margin-bottom:6px;
    color:var(--text);
}

.input-group input{
    width:100%;
    padding:12px;

    border:1px solid #ddd;
    border-radius:10px;

    outline:none;
}

.input-group input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(0,123,255,.15);
}

.login-btn{
    width:100%;
    padding:12px;

    border:none;
    border-radius:10px;

    background:var(--primary);
    color:white;

    font-weight:600;
    cursor:pointer;

    transition:.3s;
}

.login-btn:hover{
    background:#0069d9;
}
</style>
</head>
<body>

<div class="login-container">

    <div class="login-box">

        <h1>Login Admin</h1>
        <p>Masuk untuk mengelola dashboard kost.</p>

        <form method="POST">

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" name="login_admin" class="login-btn">
                Login
            </button>

        </form>

        <div class="login-footer">
            © 2026 KostIn Admin Panel
        </div>

    </div>

</div>

</body>
</html>
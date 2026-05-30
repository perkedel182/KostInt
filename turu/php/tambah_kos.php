<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='login_admin.php';</script>";
    exit();
}

if (isset($_POST['simpan_kos'])) {
    $id_pemilik     = 1; 
    $nama_kos       = mysqli_real_escape_string($conn, $_POST['nama_kos']);
    $tipe_kos       = mysqli_real_escape_string($conn, $_POST['tipe_kos']);
    $kota           = mysqli_real_escape_string($conn, $_POST['kota']);
    $alamat_lengkap = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);
    $harga_bulan    = mysqli_real_escape_string($conn, $_POST['harga_bulan']);
    $sisa_kamar     = mysqli_real_escape_string($conn, $_POST['sisa_kamar']);
    $fasilitas      = mysqli_real_escape_string($conn, $_POST['fasilitas']);
    $deskripsi      = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $nama_file = $_FILES['foto_utama']['name'];
    $tmp_file  = $_FILES['foto_utama']['tmp_name'];
    $ukuran    = $_FILES['foto_utama']['size'];
    $error     = $_FILES['foto_utama']['error'];

    if ($error === 0) {
        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        $ekstensi_file  = explode('.', $nama_file);
        $ekstensi_file  = strtolower(end($ekstensi_file));

        if (in_array($ekstensi_file, $ekstensi_valid)) {
            $nama_file_baru = uniqid() . '.' . $ekstensi_file;
            $tujuan_upload = 'uploads/' . $nama_file_baru;

            if (move_uploaded_file($tmp_file, $tujuan_upload)) {
            
                $query = "INSERT INTO kost 
                          (id_pemilik, nama_kos, tipe_kos, kota, alamat_lengkap, harga_bulan, sisa_kamar, fasilitas, foto_utama, deskripsi) 
                          VALUES 
                          ('$id_pemilik', '$nama_kos', '$tipe_kos', '$kota', '$alamat_lengkap', '$harga_bulan', '$sisa_kamar', '$fasilitas', '$nama_file_baru', '$deskripsi')";
                
                if (mysqli_query($conn, $query)) {
                    echo "<script>alert('Data Kos Berhasil Ditambahkan!'); window.location='admin_dashboard.php';</script>";
                } else {
                    echo "<script>alert('Gagal menyimpan ke database!');</script>";
                }
            } else {
                echo "<script>alert('Gagal mengupload foto!');</script>";
            }
        } else {
            echo "<script>alert('Format foto harus JPG, JPEG, atau PNG!');</script>";
        }
    } else {
        echo "<script>alert('Pilih foto terlebih dahulu!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kos - Admin KostInt</title>
    <link rel="stylesheet" href="../css/properti.css">
    
<body>

    <div class="container">
        <header>
            <h1>Tambah Properti Kost</h1>
            <p>Lengkapi data kost Anda agar terlihat menarik bagi calon penyewa.</p>
        </header>

        <form action="" method="POST" enctype="multipart/form-data">
        <form class="main-content">
            <div class="column-left">
                <div class="card">
                    <h3>Informasi Umum</h3>
                    <div class="form-group">
                        <label>Nama Kost</label>
                        <input type="text" name="nama_kos" placeholder="Contoh: Kost Griya Telkom Tipe A">
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label>Tipe Kost</label>
                            <select name="tipe_kos">
                                <option>Campur</option>
                                <option>Putra</option>
                                <option>Putri</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Kamar</label>
                            <input type="number" name="sisa_kamar" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" placeholder="Jelaskan fasilitas sekitar, aturan kost, dll..."></textarea>
                    </div>
                </div>

                <div class="card">
                    <h3>Lokasi & Harga</h3>
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <input type="text" name="alamat_lengkap" placeholder="Jalan, RT/RW, Kelurahan">
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label>Kota/Kabupaten</label>
                            <input type="text" name="kota" value="Bandung">
                        </div>
                        <div class="form-group">
                            <label>Harga (Per Bulan)</label>
                            <div class="input-price">
                                <span>Rp</span>
                                <input type="text" name="harga_bulan" value="1.500.000">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="column-right">
                <div class="card">
                    <h3>Foto Kost</h3>
                    <div class="upload-box">
                        <div class="upload-icon">☁️</div>
                        <p >Drag & Drop foto di sini atau klik untuk memilih (Max 5MB)</p>
                        <input type="file" name="foto_utama" accept="uploads/png, uploads/jpeg, image/jpg" required>
                    </div>
                    <div class="photo-previews">
                        <div class="preview-box"></div>
                        <div class="preview-box"></div>
                    </div>
                </div>

                <div class="card">
                    <h3>Fasilitas</h3>
                    <div class="checkbox-grid" >
                        <label><input type="checkbox" name="fasilitas"> WiFi</label>
                        <label><input type="checkbox" name="fasilitas"> AC</label>
                        <label><input type="checkbox" name="fasilitas"> KM Dalam</label>
                        <label><input type="checkbox" name="fasilitas"> Kasur</label>
                        <label><input type="checkbox" name="fasilitas"> Lemari</label>
                        <label><input type="checkbox" name="fasilitas"> Meja</label>
                        <label><input type="checkbox" name="fasilitas"> Parkir Mbl</label>
                        <label><input type="checkbox" name="fasilitas"> Parkir Mtr</label>
                    </div>
                </div>

                <div class="actions">
                    <button type="button" class="btn-cancel">Batal</button>
                    <button type="submit" name="simpan_kos" class="btn-submit">Simpan & Terbitkan</button>
                </div>
            </div>
        </form>
        </form>
    </div>

</body>

</html>
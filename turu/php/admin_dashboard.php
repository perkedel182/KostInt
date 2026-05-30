<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='login_admin.php';</script>";
    exit();
}


function hitungData($conn, $tabel) {
    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM $tabel");
    $data = mysqli_fetch_assoc($res);
    return $data['total'];
}

function tampilkos($conn, $tabel) {

}

$total_pemilik = hitungData($conn, 'pemilik');
$total_penyewa = hitungData($conn, 'penyewa');
$total_kos     = hitungData($conn, 'kost');
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KostInt Admin - Dashboard</title>
    <link rel="stylesheet" href="../css/dsb_admin.css"> 
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>KostInt Admin</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="kelola_user.php">Kelola akun</a></li>
            <li><a href="tambah_kos.php">Listing Kost</a></li>
            <li><a href="laporan.php">Laporan Transaksi</a></li>
            <li><a href="logout.php" style="color: red;">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <h2>Dashboard Admin</h2>
            <div>Halo, Bos <strong><?php echo $_SESSION['username']; ?></strong></div>
        </div>

        <p>Ikhtisar singkat dari platform KostInt Anda.</p><br>

        <div class="card-container">
            <div class="card" style="border-top-color: #007bff;">
                <h3>Total Pemilik Terdaftar</h3>
                <div class="number"><?php echo $total_pemilik; ?></div>
            </div>
            
            <div class="card" style="border-top-color: #28a745;">
                <h3>Total Penyewa Terdaftar</h3>
                <div class="number"><?php echo $total_penyewa; ?></div>
            </div>

            <div class="card" style="border-top-color: #ffc107;">
                <h3>Listing Kos Aktif</h3>
                <div class="number"><?php echo $total_kos; ?></div>
            </div>
        </div>

        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <h3>Aktivitas Terbaru</h3>
            <div class="aktivitas-container" style="background: white; padding: 20px; border-radius: 8px; margin-top: 20px;">
               <div id="recent-kost-list">
                  <p style="color: #666;">Memuat aktivitas...</p>
               </div>
</div>
        </div>

    </div>
    

</body>

<script>
function muatAktivitasTerbaru() {
    fetch('api_admin_kost.php')
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('recent-kost-list');
            container.innerHTML = ''; // Bersihkan tulisan "Memuat..."

            if (data.length === 0) {
                container.innerHTML = '<p>Belum ada kost yang terdaftar.</p>';
                return;
            }

            // Ambil 3 data terbaru saja
            const terbaru = data.slice(0, 3);

            terbaru.forEach(kos => {
                container.innerHTML += `
                    <div class="activity-card" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding: 15px 0;">
                        <div>
                            <strong style="display: block;">${kos.nama_kos}</strong>
                            <small style="color: #888;">${kos.kota} - Rp ${parseInt(kos.harga_bulan).toLocaleString()}</small>
                        </div>
                        <div class="action-buttons">
                            <button onclick="editKost(${kos.id_kost})" style="background: #ffc107; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">Edit</button>
                            <button onclick="hapusKost(${kos.id_kost})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Hapus</button>
                        </div>
                    </div>
                `;
            });
        });
}

// Fungsi Hapus (Method: DELETE)
function hapusKost(id) {
    if(confirm('Yakin ingin menghapus kost ini?')) {
        fetch('api_admin_kost.php', {
            method: 'DELETE',
            body: new URLSearchParams({'id_kost': id})
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'sukses') {
                alert('Kost berhasil dihapus!');
                muatAktivitasTerbaru(); // Refresh daftar aktivitas
                updateStatsRealTime();  // Refresh angka statistik di atas
            }
        });
    }
}

// Fungsi Edit (Arahkan ke halaman edit)
function editKost(id) {
    window.location.href = `tambah_kos.php?id=${id}`;
}

// Jalankan saat halaman dibuka
muatAktivitasTerbaru();
</script>
</html>
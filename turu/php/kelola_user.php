<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='login_admin.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KostInt Admin - Kelola Pengguna</title>
    <link rel="stylesheet" href="../css/dsb_admin.css">
    <style>
        .user-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .user-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .user-table th, .user-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .user-table th { background-color: #f8f9fa; color: #333; }
        .btn-delete { background: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
        .btn-delete:hover { opacity: 0.9; }
        .badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-pemilik { background: #e3f2fd; color: #0d47a1; }
        .badge-penyewa { background: #e8f5e9; color: #1b5e20; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><h2>KostInt Admin</h2></div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="kelola_user.php" class="active">Kelola akun</a></li>
            <li><a href="tambah_kos.php">Listing Kost</a></li>
            <li><a href="laporan.php">Laporan Transaksi</a></li>
            <li><a href="logout.php" style="color: red;">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <h2>Manajemen Data Pengguna</h2>
            <div>Halo, Bos <strong><?php echo $_SESSION['username']; ?></strong></div>
        </div>

        <div class="user-section">
            <h3><span class="badge badge-pemilik">Pemilik Kost Aktif</span></h3>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-pemilik">
                    <tr><td colspan="3" style="color:#888;">Memuat data pemilik...</td></tr>
                </tbody>
            </table>
        </div>

        <div class="user-section">
            <h3><span class="badge badge-penyewa">Penyewa Kost Aktif</span></h3>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-penyewa">
                    <tr><td colspan="3" style="color:#888;">Memuat data penyewa...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>

    async function muatPenggunaRealTime() {
        try {
            const response = await fetch('api_admin_users.php');
            const users = await response.json();

            const tabelPemilik = document.getElementById('tabel-pemilik');
            const tabelPenyewa = document.getElementById('tabel-penyewa');

            tabelPemilik.innerHTML = '';
            tabelPenyewa.innerHTML = '';

            const pemilik = users.filter(u => u.role === 'pemilik');
            const penyewa = users.filter(u => u.role === 'penyewa');

            if (pemilik.length === 0) {
                tabelPemilik.innerHTML = `
                    <tr>
                        <td colspan="3">Tidak ada pemilik terdaftar.</td>
                    </tr>
                `;
            } else {
                pemilik.forEach(user => {
                    tabelPemilik.innerHTML += `
                        <tr id="user-${user.role}-${user.id}">
                            <td><strong>${user.username}</strong></td>
                            <td>${user.email}</td>
                            <td>
                                <button 
                                    class="btn-delete"
                                    onclick="hapusUser('${user.role}', ${user.id})"
                                >
                                    Hapus Akun
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            if (penyewa.length === 0) {
                tabelPenyewa.innerHTML = `
                    <tr>
                        <td colspan="3">Tidak ada penyewa terdaftar.</td>
                    </tr>
                `;
            } else {
                penyewa.forEach(user => {
                    tabelPenyewa.innerHTML += `
                        <tr id="user-${user.role}-${user.id}">
                            <td><strong>${user.username}</strong></td>
                            <td>${user.email}</td>
                            <td>
                                <button 
                                    class="btn-delete"
                                    onclick="hapusUser('${user.role}', ${user.id})"
                                >
                                    Hapus Akun
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

        } catch (error) {
            console.error("Error sinkronisasi user:", error);
        }
    }

    // Hapus User
    async function hapusUser(role, id_user) {

        const konfirmasi = confirm(
            `Yakin ingin menghapus akun ${role} ini secara permanen?`
        );

        if (!konfirmasi) return;

        try {

            const response = await fetch('api_admin_users.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    role: role,
                    id_user: id_user
                })
            });

            const data = await response.json();

            if (data.status === 'sukses') {

                // Hapus row realtime
                document
                    .getElementById(`user-${role}-${id_user}`)
                    .remove();

                alert('Akun berhasil didelete dari platform KostInt!');

            } else {

                alert('Gagal menghapus akun: ' + data.pesan);

            }

        } catch (error) {

            console.error('Error hapus user:', error);
            alert('Terjadi kesalahan saat menghapus user.');

        }
    }

    // Auto realtime
    muatPenggunaRealTime();
    setInterval(muatPenggunaRealTime, 3000);

</script>
</body>
</html>
<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$menunggu = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM aspirasi WHERE status='Menunggu'"))['total'];
$proses = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM aspirasi WHERE status='Proses'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM aspirasi WHERE status='Selesai'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Dashboard Admin</h2>

    <div class="dashboard-content">
        <div class="stats-section">
            <h3>Statistik</h3>
            <div class="stat-box">
                <div class="card red">Menunggu<br><b><?php echo $menunggu; ?></b></div>
                <div class="card orange">Proses<br><b><?php echo $proses; ?></b></div>
                <div class="card green">Selesai<br><b><?php echo $selesai; ?></b></div>
            </div>
        </div>

        <div class="recent-section">
            <h3>Menu Cepat</h3>
            <div class="recent-box">
                <a href="list_aspirasi.php" class="quick-link">📋 Data Pengaduan</a>
                <a href="form_aspirasi.php" class="quick-link">➕ Isi Aspirasi (Siswa)</a>
                <a href="histori.php" class="quick-link">📜 Histori Aspirasi</a>
                <a href="update_status.php" class="quick-link">🔄 Update Status</a>
                <a href="login.php?logout=1" class="quick-link logout">🚪 Logout</a>
            </div>
        </div>
    </div>

</div>

</body>
</html>
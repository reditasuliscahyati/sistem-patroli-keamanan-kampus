<?php
include '../config/database.php';

// Hitung statistik
$sql_petugas = "SELECT COUNT(*) as total FROM petugas_keamanan";
$sql_lokasi = "SELECT COUNT(*) as total FROM lokasi_patroli";
$sql_patroli = "SELECT COUNT(*) as total FROM patroli";
$sql_kejadian = "SELECT COUNT(*) as total FROM kejadian";

$result_petugas = $conn->query($sql_petugas);
$result_lokasi = $conn->query($sql_lokasi);
$result_patroli = $conn->query($sql_patroli);
$result_kejadian = $conn->query($sql_kejadian);

$total_petugas = $result_petugas->fetch_assoc()['total'];
$total_lokasi = $result_lokasi->fetch_assoc()['total'];
$total_patroli = $result_patroli->fetch_assoc()['total'];
$total_kejadian = $result_kejadian->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Patroli Keamanan Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css?v=2">
    <meta name="theme-color" content="#0f766e">
</head>
<body>
    <header>
        <div class="top">
            <h1> Sistem Patroli Keamanan</h1>
        </div>
        <p>Dashboard Universitas Nurul Jadid</p>
        <nav>
            <ul>
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="petugas.php">Petugas</a></li>
                <li><a href="lokasi.php">Lokasi</a></li>
                <li><a href="patroli.php">Patroli</a></li>
                <li><a href="kejadian.php">Kejadian</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2>Ringkasan Sistem Patroli</h2>
        
        <div class="dashboard-stats">
            <div class="stat-box">
                <h3>Petugas Aktif</h3>
                <div class="stat-number"><?php echo $total_petugas; ?></div>
                <a href="petugas.php" class="btn btn-primary">Kelola Petugas</a>
            </div>

            <div class="stat-box">
                <h3>Lokasi Patroli</h3>
                <div class="stat-number"><?php echo $total_lokasi; ?></div>
                <a href="lokasi.php" class="btn btn-primary">Kelola Lokasi</a>
            </div>

            <div class="stat-box">
                <h3>Total Patroli</h3>
                <div class="stat-number"><?php echo $total_patroli; ?></div>
                <a href="patroli.php" class="btn btn-primary">Lihat Data</a>
            </div>

            <div class="stat-box">
                <h3>Kejadian Tercatat</h3>
                <div class="stat-number"><?php echo $total_kejadian; ?></div>
                <a href="kejadian.php" class="btn btn-primary">Lihat Laporan</a>
            </div>
        </div>

        <h2 style="margin-top: 48px; margin-bottom: 24px;">Aktivitas Terbaru</h2>
        
        <div class="table-wrap">
            <div class="table-actions">
                <div>
                    <h3>Riwayat Patroli</h3>
                </div>
                <input class="table-search" placeholder="🔍 Cari petugas, lokasi...">
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Petugas Keamanan</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.id_patroli, pk.nama_petugas, lp.nama_lokasi, p.tanggal, p.jam, p.kondisi
                            FROM patroli p
                            JOIN petugas_keamanan pk ON p.id_petugas = pk.id_petugas
                            JOIN lokasi_patroli lp ON p.id_lokasi = lp.id_lokasi
                            ORDER BY p.tanggal DESC, p.jam DESC
                            LIMIT 5";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                            $badge_class = 'badge-' . strtolower(str_replace(' ', '', $row['kondisi']));
                            echo "<tr>";
                            echo "<td><strong>$no</strong></td>";
                            echo "<td>" . htmlspecialchars($row['nama_petugas']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_lokasi']) . "</td>";
                            echo "<td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>";
                            echo "<td>" . $row['jam'] . "</td>";
                            echo "<td><span class='badge " . $badge_class . "'>" . $row['kondisi'] . "</span></td>";
                            echo "</tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 32px; color: var(--text-tertiary);'>📭 Belum ada aktivitas patroli</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../js/app.js"></script>
</body>
</html>

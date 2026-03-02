<?php
include '../config/database.php';

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == 'add') {
            $id_patroli = $conn->real_escape_string($_POST['id_patroli']);
            $keterangan = $conn->real_escape_string($_POST['keterangan']);
            $tindakan = $conn->real_escape_string($_POST['tindakan']);

            $sql = "INSERT INTO kejadian (id_patroli, keterangan, tindakan) 
                    VALUES ('$id_patroli', '$keterangan', '$tindakan')";
            if ($conn->query($sql)) {
                $message = "Kejadian berhasil ditambahkan!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'edit') {
            $id = $conn->real_escape_string($_POST['id_kejadian']);
            $id_patroli = $conn->real_escape_string($_POST['id_patroli']);
            $keterangan = $conn->real_escape_string($_POST['keterangan']);
            $tindakan = $conn->real_escape_string($_POST['tindakan']);

            $sql = "UPDATE kejadian SET id_patroli='$id_patroli', keterangan='$keterangan', 
                    tindakan='$tindakan' WHERE id_kejadian='$id'";
            if ($conn->query($sql)) {
                $message = "Kejadian berhasil diperbarui!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'delete') {
            $id = $conn->real_escape_string($_POST['id_kejadian']);
            $sql = "DELETE FROM kejadian WHERE id_kejadian='$id'";
            if ($conn->query($sql)) {
                $message = "Kejadian berhasil dihapus!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        }
    }
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $conn->real_escape_string($_GET['edit']);
    $sql = "SELECT * FROM kejadian WHERE id_kejadian='$id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kejadian - Sistem Patroli Keamanan Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css?v=2">
    <meta name="theme-color" content="#06b6d4">
</head>
<body>
    <header>
        <div class="top">
            <h1>Sistem Patroli Keamanan</h1>
        </div>
        <p>Universitas Nurul Jadid</p>
        <nav>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="petugas.php">Petugas</a></li>
                <li><a href="lokasi.php">Lokasi</a></li>
                <li><a href="patroli.php">Patroli</a></li>
                <li><a href="kejadian.php" class="active">Kejadian</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2><?php echo $edit_data ? 'Edit Kejadian' : 'Lapor Kejadian'; ?></h2>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'add'; ?>">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_kejadian" value="<?php echo $edit_data['id_kejadian']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="id_patroli">Data Patroli</label>
                    <select id="id_patroli" name="id_patroli" required>
                        <option value="">-- Pilih Data Patroli --</option>
                        <?php
                        $sql_patroli = "SELECT p.id_patroli, pk.nama_petugas, lp.nama_lokasi, p.tanggal, p.jam
                                        FROM patroli p
                                        JOIN petugas_keamanan pk ON p.id_petugas = pk.id_petugas
                                        JOIN lokasi_patroli lp ON p.id_lokasi = lp.id_lokasi
                                        ORDER BY p.tanggal DESC, p.jam DESC";
                        $result_patroli = $conn->query($sql_patroli);
                        while ($patroli = $result_patroli->fetch_assoc()) {
                            $selected = ($edit_data && $edit_data['id_patroli'] == $patroli['id_patroli']) ? 'selected' : '';
                            echo "<option value='" . $patroli['id_patroli'] . "' $selected>";
                            echo "[" . $patroli['id_patroli'] . "] " . $patroli['nama_petugas'] . " - " . $patroli['nama_lokasi'] . " (" . date('d/m/Y H:i', strtotime($patroli['tanggal'] . ' ' . $patroli['jam'])) . ")";
                            echo "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan Kejadian</label>
                    <textarea id="keterangan" name="keterangan" required placeholder="Jelaskan detail kejadian yang terjadi dengan jelas dan lengkap..."><?php echo $edit_data ? $edit_data['keterangan'] : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tindakan">Tindakan yang Diambil</label>
                    <input type="text" id="tindakan" name="tindakan" required 
                           value="<?php echo $edit_data ? $edit_data['tindakan'] : ''; ?>"
                           placeholder="Contoh: Pemanggilan polisi, Evakuasi, Penyelamatan, dll">
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_data ? 'Update Kejadian' : 'Lapor Kejadian'; ?>
                    </button>
                    <a href="kejadian.php" class="btn btn-info">Kembali</a>
                </div>
            </form>
        </div>

        <h2 style="margin-top: 48px; margin-bottom: 24px;">Daftar Kejadian</h2>

        <div class="table-wrap">
            <div class="table-actions">
                <div style="flex: 1;"></div>
                <input class="table-search" placeholder="Cari kejadian, petugas, tindakan...">
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Petugas</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Tindakan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT k.id_kejadian, pk.nama_petugas, lp.nama_lokasi, k.keterangan, k.tindakan, p.tanggal, p.jam
                            FROM kejadian k
                            JOIN patroli p ON k.id_patroli = p.id_patroli
                            JOIN petugas_keamanan pk ON p.id_petugas = pk.id_petugas
                            JOIN lokasi_patroli lp ON p.id_lokasi = lp.id_lokasi
                            ORDER BY p.tanggal DESC, p.jam DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><strong>" . $row['id_kejadian'] . "</strong></td>";
                            echo "<td>" . $row['nama_petugas'] . "</td>";
                            echo "<td>" . $row['nama_lokasi'] . "</td>";
                            echo "<td>" . substr($row['keterangan'], 0, 40) . (strlen($row['keterangan']) > 40 ? '...' : '') . "</td>";
                            echo "<td>" . substr($row['tindakan'], 0, 30) . (strlen($row['tindakan']) > 30 ? '...' : '') . "</td>";
                            echo "<td style='display: flex; gap: 8px;'>";
                            echo "<a href='kejadian.php?edit=" . $row['id_kejadian'] . "' class='btn btn-warning'>Edit</a> ";
                            echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Yakin hapus kejadian ini?\")'>";
                            echo "<input type='hidden' name='action' value='delete'>";
                            echo "<input type='hidden' name='id_kejadian' value='" . $row['id_kejadian'] . "'>";
                            echo "<button type='submit' class='btn btn-danger'>Hapus</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 24px; color: var(--text-muted);'>Belum ada data kejadian</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../js/app.js"></script>
</body>
</html>

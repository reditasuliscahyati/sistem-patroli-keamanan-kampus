<?php
include '../config/database.php';

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == 'add') {
            $nama = $conn->real_escape_string($_POST['nama_petugas']);
            $shift = $conn->real_escape_string($_POST['shift']);

            $sql = "INSERT INTO petugas_keamanan (nama_petugas, shift) VALUES ('$nama', '$shift')";
            if ($conn->query($sql)) {
                $message = "Petugas berhasil ditambahkan!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'edit') {
            $id = $conn->real_escape_string($_POST['id_petugas']);
            $nama = $conn->real_escape_string($_POST['nama_petugas']);
            $shift = $conn->real_escape_string($_POST['shift']);

            $sql = "UPDATE petugas_keamanan SET nama_petugas='$nama', shift='$shift' WHERE id_petugas='$id'";
            if ($conn->query($sql)) {
                $message = "Petugas berhasil diperbarui!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'delete') {
            $id = $conn->real_escape_string($_POST['id_petugas']);
            $sql = "DELETE FROM petugas_keamanan WHERE id_petugas='$id'";
            if ($conn->query($sql)) {
                $message = "Petugas berhasil dihapus!";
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
    $sql = "SELECT * FROM petugas_keamanan WHERE id_petugas='$id'";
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
    <title>Petugas Keamanan - Sistem Patroli Keamanan Kampus</title>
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
                <li><a href="petugas.php" class="active">Petugas</a></li>
                <li><a href="lokasi.php">Lokasi</a></li>
                <li><a href="patroli.php">Patroli</a></li>
                <li><a href="kejadian.php">Kejadian</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2><?php echo $edit_data ? 'Edit Petugas Keamanan' : 'Tambah Petugas Keamanan'; ?></h2>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'add'; ?>">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_petugas" value="<?php echo $edit_data['id_petugas']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama_petugas">Nama Petugas</label>
                    <input type="text" id="nama_petugas" name="nama_petugas" required 
                           placeholder="Masukkan nama lengkap petugas..."
                           value="<?php echo $edit_data ? $edit_data['nama_petugas'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="shift">Shift Kerja</label>
                    <select id="shift" name="shift" required>
                        <option value="">-- Pilih Shift --</option>
                        <option value="Pagi" <?php echo ($edit_data && $edit_data['shift'] == 'Pagi') ? 'selected' : ''; ?>>Pagi (06:00 - 14:00)</option>
                        <option value="Siang" <?php echo ($edit_data && $edit_data['shift'] == 'Siang') ? 'selected' : ''; ?>>Siang (14:00 - 22:00)</option>
                        <option value="Malam" <?php echo ($edit_data && $edit_data['shift'] == 'Malam') ? 'selected' : ''; ?>>Malam (22:00 - 06:00)</option>
                    </select>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_data ? 'Update Petugas' : 'Tambah Petugas'; ?>
                    </button>
                    <a href="petugas.php" class="btn btn-info">Kembali</a>
                </div>
            </form>
        </div>

        <h2 style="margin-top: 48px; margin-bottom: 24px;">Daftar Petugas Keamanan</h2>

        <div class="table-wrap">
            <div class="table-actions">
                <div style="flex: 1;"></div>
                <input class="table-search" placeholder="Cari nama petugas, shift...">
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Petugas</th>
                        <th>Shift</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM petugas_keamanan ORDER BY id_petugas DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $shift_icon = '';
                            if ($row['shift'] == 'Pagi') $shift_icon = '🌅';
                            elseif ($row['shift'] == 'Siang') $shift_icon = '☀️';
                            else $shift_icon = '🌙';
                            
                            echo "<tr>";
                            echo "<td><strong>" . $row['id_petugas'] . "</strong></td>";
                            echo "<td>" . $row['nama_petugas'] . "</td>";
                            echo "<td>" . $shift_icon . " " . $row['shift'] . "</td>";
                            echo "<td style='display: flex; gap: 8px;'>";
                            echo "<a href='petugas.php?edit=" . $row['id_petugas'] . "' class='btn btn-warning'>Edit</a> ";
                            echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Yakin hapus petugas ini?\")'>";
                            echo "<input type='hidden' name='action' value='delete'>";
                            echo "<input type='hidden' name='id_petugas' value='" . $row['id_petugas'] . "'>";
                            echo "<button type='submit' class='btn btn-danger'>Hapus</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center; padding: 24px; color: var(--text-muted);'>Belum ada data petugas</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../js/app.js"></script>
</body>
</html>

<?php
include '../config/database.php';

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == 'add') {
            $nama = $conn->real_escape_string($_POST['nama_lokasi']);

            $sql = "INSERT INTO lokasi_patroli (nama_lokasi) VALUES ('$nama')";
            if ($conn->query($sql)) {
                $message = "Lokasi berhasil ditambahkan!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'edit') {
            $id = $conn->real_escape_string($_POST['id_lokasi']);
            $nama = $conn->real_escape_string($_POST['nama_lokasi']);

            $sql = "UPDATE lokasi_patroli SET nama_lokasi='$nama' WHERE id_lokasi='$id'";
            if ($conn->query($sql)) {
                $message = "Lokasi berhasil diperbarui!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'delete') {
            $id = $conn->real_escape_string($_POST['id_lokasi']);
            $sql = "DELETE FROM lokasi_patroli WHERE id_lokasi='$id'";
            if ($conn->query($sql)) {
                $message = "Lokasi berhasil dihapus!";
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
    $sql = "SELECT * FROM lokasi_patroli WHERE id_lokasi='$id'";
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
    <title>Lokasi Patroli - Sistem Patroli Keamanan Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css?v=2">
    <meta name="theme-color" content="#06b6d4">
</head>
<body>
    <header>
        <div class="top">
            <h1>Sistem Patroli Keamanan</h1>
        </div>
        <p> Universitas Nurul Jadid</p>
        <nav>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="petugas.php">Petugas</a></li>
                <li><a href="lokasi.php" class="active">Lokasi</a></li>
                <li><a href="patroli.php">Patroli</a></li>
                <li><a href="kejadian.php">Kejadian</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2><?php echo $edit_data ? 'Edit Lokasi Patroli' : 'Tambah Lokasi Patroli'; ?></h2>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'add'; ?>">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_lokasi" value="<?php echo $edit_data['id_lokasi']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama_lokasi">Nama Lokasi</label>
                    <input type="text" id="nama_lokasi" name="nama_lokasi" required 
                           value="<?php echo $edit_data ? $edit_data['nama_lokasi'] : ''; ?>"
                           placeholder="Contoh: Gerbang Utama, Gedung A, Parkir Atas, dll">
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_data ? 'Update Lokasi' : ' Tambah Lokasi'; ?>
                    </button>
                    <a href="lokasi.php" class="btn btn-info"> Kembali</a>
                </div>
            </form>
        </div>

        <h2 style="margin-top: 48px; margin-bottom: 24px;">Daftar Lokasi Patroli</h2>

        <div class="table-wrap">
            <div class="table-actions">
                <div style="flex: 1;"></div>
                <input class="table-search" placeholder="Cari lokasi...">
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM lokasi_patroli ORDER BY id_lokasi DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><strong>" . $row['id_lokasi'] . "</strong></td>";
                            echo "<td>" . $row['nama_lokasi'] . "</td>";
                            echo "<td style='display: flex; gap: 8px;'>";
                            echo "<a href='lokasi.php?edit=" . $row['id_lokasi'] . "' class='btn btn-warning'>✏️ Edit</a> ";
                            echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Yakin hapus lokasi ini?\")'>";
                            echo "<input type='hidden' name='action' value='delete'>";
                            echo "<input type='hidden' name='id_lokasi' value='" . $row['id_lokasi'] . "'>";
                            echo "<button type='submit' class='btn btn-danger'>🗑️ Hapus</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align: center; padding: 24px; color: var(--text-muted);'>Belum ada data lokasi</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../js/app.js"></script>
</body>
</html>

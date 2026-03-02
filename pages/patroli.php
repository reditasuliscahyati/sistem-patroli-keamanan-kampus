<?php
include '../config/database.php';

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == 'add') {
            $id_petugas = $conn->real_escape_string($_POST['id_petugas']);
            $id_lokasi = $conn->real_escape_string($_POST['id_lokasi']);
            $tanggal = $conn->real_escape_string($_POST['tanggal']);
            $jam = $conn->real_escape_string($_POST['jam']);
            $kondisi = $conn->real_escape_string($_POST['kondisi']);

            $sql = "INSERT INTO patroli (id_petugas, id_lokasi, tanggal, jam, kondisi) 
                    VALUES ('$id_petugas', '$id_lokasi', '$tanggal', '$jam', '$kondisi')";
            if ($conn->query($sql)) {
                $message = "Data patroli berhasil ditambahkan!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'edit') {
            $id = $conn->real_escape_string($_POST['id_patroli']);
            $id_petugas = $conn->real_escape_string($_POST['id_petugas']);
            $id_lokasi = $conn->real_escape_string($_POST['id_lokasi']);
            $tanggal = $conn->real_escape_string($_POST['tanggal']);
            $jam = $conn->real_escape_string($_POST['jam']);
            $kondisi = $conn->real_escape_string($_POST['kondisi']);

            $sql = "UPDATE patroli SET id_petugas='$id_petugas', id_lokasi='$id_lokasi', 
                    tanggal='$tanggal', jam='$jam', kondisi='$kondisi' WHERE id_patroli='$id'";
            if ($conn->query($sql)) {
                $message = "Data patroli berhasil diperbarui!";
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "danger";
            }
        } elseif ($action == 'delete') {
            $id = $conn->real_escape_string($_POST['id_patroli']);
            $sql = "DELETE FROM patroli WHERE id_patroli='$id'";
            if ($conn->query($sql)) {
                $message = "Data patroli berhasil dihapus!";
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
    $sql = "SELECT * FROM patroli WHERE id_patroli='$id'";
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
    <title>Data Patroli - Sistem Patroli Keamanan Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css?v=2">
    <meta name="theme-color" content="#06b6d4">
</head>
<body>
    <header>
        <div class="top">
            <h1> Sistem Patroli Keamanan</h1>
        </div>
        <p>Universitas Nurul Jadid</p>
        <nav>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="petugas.php">Petugas</a></li>
                <li><a href="lokasi.php">Lokasi</a></li>
                <li><a href="patroli.php" class="active">Patroli</a></li>
                <li><a href="kejadian.php">Kejadian</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2><?php echo $edit_data ? 'Edit Data Patroli' : 'Tambah Data Patroli'; ?></h2>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'add'; ?>">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_patroli" value="<?php echo $edit_data['id_patroli']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="id_petugas">Petugas Keamanan</label>
                    <select id="id_petugas" name="id_petugas" required>
                        <option value="">-- Pilih Petugas --</option>
                        <?php
                        $sql_petugas = "SELECT * FROM petugas_keamanan ORDER BY nama_petugas";
                        $result_petugas = $conn->query($sql_petugas);
                        while ($petugas = $result_petugas->fetch_assoc()) {
                            $selected = ($edit_data && $edit_data['id_petugas'] == $petugas['id_petugas']) ? 'selected' : '';
                            echo "<option value='" . $petugas['id_petugas'] . "' $selected>" . $petugas['nama_petugas'] . " (" . $petugas['shift'] . ")</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_lokasi">Lokasi Patroli</label>
                    <select id="id_lokasi" name="id_lokasi" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <?php
                        $sql_lokasi = "SELECT * FROM lokasi_patroli ORDER BY nama_lokasi";
                        $result_lokasi = $conn->query($sql_lokasi);
                        while ($lokasi = $result_lokasi->fetch_assoc()) {
                            $selected = ($edit_data && $edit_data['id_lokasi'] == $lokasi['id_lokasi']) ? 'selected' : '';
                            echo "<option value='" . $lokasi['id_lokasi'] . "' $selected>" . $lokasi['nama_lokasi'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required 
                           value="<?php echo $edit_data ? $edit_data['tanggal'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="jam">Jam</label>
                    <input type="time" id="jam" name="jam" required 
                           value="<?php echo $edit_data ? $edit_data['jam'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="kondisi">Kondisi Lokasi</label>
                    <select id="kondisi" name="kondisi" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Aman" <?php echo ($edit_data && $edit_data['kondisi'] == 'Aman') ? 'selected' : ''; ?>>Aman</option>
                        <option value="Waspada" <?php echo ($edit_data && $edit_data['kondisi'] == 'Waspada') ? 'selected' : ''; ?>> Waspada</option>
                        <option value="Bermasalah" <?php echo ($edit_data && $edit_data['kondisi'] == 'Bermasalah') ? 'selected' : ''; ?>>Bermasalah</option>
                    </select>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_data ? 'Update' : 'Tambah'; ?>
                    </button>
                    <a href="patroli.php" class="btn btn-info">Kembali</a>
                </div>
            </form>
        </div>

        <h2 style="margin-top: 48px; margin-bottom: 24px;">Daftar Data Patroli</h2>

        <div class="table-wrap">
            <div class="table-actions">
                <div style="flex: 1;"></div>
                <input class="table-search" placeholder="Cari petugas, lokasi, kondisi...">
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Petugas</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.id_patroli, pk.nama_petugas, lp.nama_lokasi, p.tanggal, p.jam, p.kondisi
                            FROM patroli p
                            JOIN petugas_keamanan pk ON p.id_petugas = pk.id_petugas
                            JOIN lokasi_patroli lp ON p.id_lokasi = lp.id_lokasi
                            ORDER BY p.tanggal DESC, p.jam DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $badge_class = 'badge-' . strtolower(str_replace(' ', '', $row['kondisi']));
                            echo "<tr>";
                            echo "<td><strong>" . $row['id_patroli'] . "</strong></td>";
                            echo "<td>" . $row['nama_petugas'] . "</td>";
                            echo "<td>" . $row['nama_lokasi'] . "</td>";
                            echo "<td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>";
                            echo "<td>" . $row['jam'] . "</td>";
                            echo "<td><span class='badge " . $badge_class . "'>" . $row['kondisi'] . "</span></td>";
                            echo "<td style='display: flex; gap: 8px;'>";
                            echo "<a href='patroli.php?edit=" . $row['id_patroli'] . "' class='btn btn-warning'> Edit</a> ";
                            echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Yakin hapus data patroli ini?\")'>";
                            echo "<input type='hidden' name='action' value='delete'>";
                            echo "<input type='hidden' name='id_patroli' value='" . $row['id_patroli'] . "'>";
                            echo "<button type='submit' class='btn btn-danger'>Hapus</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center; padding: 24px; color: var(--text-muted);'>Belum ada data patroli</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../js/app.js"></script>
</body>
</html>

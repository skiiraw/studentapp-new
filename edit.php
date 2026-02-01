<?php
include_once("config.php");

// Pastikan $mysqli valid
if (!isset($mysqli) || $mysqli->connect_error) {
    die("Koneksi database bermasalah. Cek config.php. Error: " . ($mysqli->connect_error ?? "mysqli belum dibuat"));
}

// Cek parameter id
if (!isset($_GET['id']) || $_GET['id'] === '') {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id']; // paksa integer biar aman

// Ambil data siswa
$stmt = $mysqli->prepare("SELECT * FROM siswa WHERE id = ?");
if (!$stmt) {
    die("Prepare gagal: " . $mysqli->error);
}

$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    die("Execute gagal: " . $stmt->error);
}

$result = $stmt->get_result();
$data = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$data) {
    die("Data tidak ditemukan!");
}

// Amankan nama file foto (hindari path traversal)
$foto_filename = $data['foto_filename'] ?? '';
$foto_safe = basename($foto_filename);
$foto_path = "uploads/" . $foto_safe;
$has_photo = ($foto_safe !== '') && file_exists($foto_path);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Siswa</title>

    <style>
        body { font-family: sans-serif; margin: 40px; }
        form { border: 1px solid #ddd; padding: 20px; border-radius: 5px; width: 50%; }
        table { border-collapse: collapse; width: 100%; }
        td { padding: 8px; vertical-align: top; }
        input[type=text], input[type=number] { width: 95%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        input[type=submit] { background-color: #ffc107; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        a { text-decoration: none; }
        img { width: 150px; height: auto; display: block; margin-bottom: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>Edit Data Siswa</h2>
    <p><a href="index.php"> &larr; Kembali ke Daftar Siswa</a></p>

    <form action="proses_edit.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars((string)$data['id']) ?>">
        <input type="hidden" name="old_foto_filename" value="<?= htmlspecialchars($foto_safe) ?>">

        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?= htmlspecialchars($data['nama'] ?? '') ?>" required></td>
            </tr>
            <tr>
                <td>Nomor Presensi</td>
                <td><input type="number" name="nomor_presensi" value="<?= htmlspecialchars((string)($data['nomor_presensi'] ?? '')) ?>" required></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas'] ?? '') ?>" required></td>
            </tr>
            <tr>
                <td>Foto Saat Ini</td>
                <td>
                    <?php if ($has_photo): ?>
                        <img src="<?= htmlspecialchars($foto_path) ?>" alt="Foto saat ini">
                    <?php else: ?>
                        <p>Tidak ada foto.</p>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Ganti Foto (Opsional)</td>
                <td><input type="file" name="foto" accept="image/*"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="update" value="Update Data"></td>
            </tr>
        </table>
    </form>
</body>
</html>

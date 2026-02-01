<?php
include_once("config.php");

if (!isset($mysqli) || $mysqli->connect_error) {
    die("Koneksi database bermasalah. Cek config.php. Error: " . ($mysqli->connect_error ?? "mysqli belum dibuat"));
}

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama'] ?? '');
    $nomor_presensi = (int)($_POST['nomor_presensi'] ?? 0);
    $kelas = trim($_POST['kelas'] ?? '');
    $foto_filename = '';

    $target_dir = "uploads/";

    // Upload foto (opsional)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['foto'];

        // Validasi ekstensi sederhana
        $allowed_ext = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext, true)) {
            die("Format foto tidak didukung. Gunakan: JPG/JPEG/PNG/WEBP.");
        }

        // Nama file aman + unik
        $foto_filename = uniqid('foto_', true) . '.' . $ext;
        $target_file = $target_dir . $foto_filename;

        if (!move_uploaded_file($file['tmp_name'], $target_file)) {
            die("Maaf, terjadi error saat mengunggah file Anda.");
        }
    }

    // Insert data
    $stmt = $mysqli->prepare("INSERT INTO siswa (nama, nomor_presensi, kelas, foto_filename) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare gagal: " . $mysqli->error);
    }

    // ✅ tipe: nama(s), nomor_presensi(i), kelas(s), foto_filename(s)
    $stmt->bind_param("siss", $nama, $nomor_presensi, $kelas, $foto_filename);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

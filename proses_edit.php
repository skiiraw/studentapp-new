<?php
include_once("config.php");

if (!isset($mysqli) || $mysqli->connect_error) {
    die("Koneksi database bermasalah. Cek config.php. Error: " . ($mysqli->connect_error ?? "mysqli belum dibuat"));
}

if (isset($_POST['update'])) {
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $nomor_presensi = (int)($_POST['nomor_presensi'] ?? 0);
    $kelas = trim($_POST['kelas'] ?? '');

    // Default: pakai foto lama (amankan dengan basename)
    $foto_filename = basename($_POST['old_foto_filename'] ?? '');

    $target_dir = "uploads/";

    // Jika ada foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file_baru = $_FILES['foto'];

        // (Opsional tapi disarankan) validasi tipe file sederhana
        $allowed_ext = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($file_baru['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext, true)) {
            die("Format foto tidak didukung. Gunakan: JPG/JPEG/PNG/WEBP.");
        }

        // Nama file baru unik + aman
        $new_filename = uniqid('foto_', true) . '.' . $ext;
        $target_file_baru = $target_dir . $new_filename;

        if (move_uploaded_file($file_baru['tmp_name'], $target_file_baru)) {
            // Hapus file lama kalau ada
            if ($foto_filename !== '' && file_exists($target_dir . $foto_filename)) {
                @unlink($target_dir . $foto_filename);
            }
            $foto_filename = $new_filename;
        } else {
            die("Maaf, terjadi error saat mengunggah file baru Anda.");
        }
    }

    // Update data
    $stmt = $mysqli->prepare("UPDATE siswa SET nama=?, nomor_presensi=?, kelas=?, foto_filename=? WHERE id=?");
    if (!$stmt) {
        die("Prepare gagal: " . $mysqli->error);
    }

    // ✅ INI YANG PENTING: tipe bind_param yang benar = s i s s i
    $stmt->bind_param("sissi", $nama, $nomor_presensi, $kelas, $foto_filename, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error saat memperbarui data: " . $stmt->error;
    }

    $stmt->close();
}
?>

<?php
// actions/testimonial_save.php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();
require_role(['owner', 'manager']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/tokopi/views/testimonials.php');
}

verify_csrf();

$id         = (int)($_POST['id'] ?? 0);
$nama       = trim($_POST['nama'] ?? '');
$teks       = trim($_POST['teks'] ?? '');
$rating     = (int)($_POST['rating'] ?? 5);
$is_visible = (int)($_POST['is_visible'] ?? 1);

if ($nama === '' || $teks === '') {
    flash_set('error', 'Nama dan isi testimoni wajib diisi.');
    redirect('/tokopi/views/testimonials.php');
}

try {
    if ($id > 0) {
        // Update
        $stmt = $pdo->prepare("
            UPDATE testimonials 
            SET nama = ?, teks = ?, rating = ?, is_visible = ?
            WHERE id = ?
        ");
        $stmt->execute([$nama, $teks, $rating, $is_visible, $id]);
        $msg = 'Testimoni berhasil diperbarui.';
    } else {
        // Insert
        $stmt = $pdo->prepare("
            INSERT INTO testimonials (nama, teks, rating, is_visible)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$nama, $teks, $rating, $is_visible]);
        $msg = 'Testimoni berhasil ditambahkan.';
    }

    redirect('/tokopi/views/testimonials.php?success=' . urlencode($msg));

} catch (Throwable $e) {
    error_log('[testimonial_save] ' . $e->getMessage());
    flash_set('error', 'Terjadi kesalahan sistem.');
    redirect('/tokopi/views/testimonials.php');
}
<?php
// actions/testimonial_delete.php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();
require_role(['owner', 'manager']);

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        flash_set('success', 'Testimoni berhasil dihapus.');
    } catch (Throwable $e) {
        error_log('[testimonial_delete] ' . $e->getMessage());
        flash_set('error', 'Terjadi kesalahan sistem.');
    }
}

redirect('/tokopi/views/testimonials.php');
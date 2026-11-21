<?php
// views/testimonials.php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();
require_role(['owner', 'manager']);

$page_title = 'Kelola Testimoni';
$active_menu = 'testimonials';

// Ambil semua testimoni
$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
$testimonials = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Testimoni Pelanggan</h4>
        <p class="text-muted small mb-0">Kelola ulasan yang tampil di halaman utama Company Profile.</p>
    </div>
    <button class="btn btn-espresso" data-bs-toggle="modal" data-bs-target="#modalTesti" onclick="openTambah()">
        <i class="bi bi-plus-lg me-1"></i> Tambah Testimoni
    </button>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle me-2"></i> <?= e($_GET['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm" style="border-radius:1rem; overflow:hidden;">
    <div class="d-flex justify-content-end p-2 border-bottom"><div class="table-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" class="form-control form-control-sm" placeholder="Cari testimoni…" aria-label="Cari testimoni" data-table-filter="#tbl_testimonials"></div></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tbl_testimonials" data-enhance data-page-size="25">
            <thead style="background:#FAF9F5;">
                <tr>
                    <th class="ps-4" style="width:200px;">Nama</th>
                    <th>Ulasan</th>
                    <th style="width:100px;">Rating</th>
                    <th style="width:120px;">Status</th>
                    <th data-nosort class="text-end pe-4" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($testimonials)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-chat-quote fs-2 d-block mb-2"></i>
                            Belum ada testimoni.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($testimonials as $t): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold" style="color:var(--espresso);"><?= e($t['nama']) ?></div>
                                <div class="small text-muted"><?= date('d M Y', strtotime($t['created_at'])) ?></div>
                            </td>
                            <td>
                                <div class="text-muted text-truncate" style="max-width:400px;">
                                    "<?= e($t['teks']) ?>"
                                </div>
                            </td>
                            <td>
                                <div class="text-warning">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $t['rating'] ? '-fill' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($t['is_visible']): ?>
                                    <span class="badge bg-success">Tampil</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Disembunyikan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-dark" onclick='openEdit(<?= json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' data-bs-toggle="modal" data-bs-target="#modalTesti">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="/tokopi/actions/testimonial_delete.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus testimoni ini?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH/EDIT -->
<div class="modal fade" id="modalTesti" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:1rem; border:none;">
            <form action="/tokopi/actions/testimonial_save.php" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="testi-id" value="">
                
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title" id="modal-title">Tambah Testimoni</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Pelanggan</label>
                        <input type="text" name="nama" id="testi-nama" class="form-control" required placeholder="Misal: Budi Santoso">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Isi Testimoni</label>
                        <textarea name="teks" id="testi-teks" class="form-control" rows="4" required placeholder="Tulis ulasan..."></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Rating (1-5)</label>
                            <select name="rating" id="testi-rating" class="form-select" required>
                                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                <option value="4">⭐⭐⭐⭐ (4)</option>
                                <option value="3">⭐⭐⭐ (3)</option>
                                <option value="2">⭐⭐ (2)</option>
                                <option value="1">⭐ (1)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Status Tampil</label>
                            <select name="is_visible" id="testi-visible" class="form-select" required>
                                <option value="1">Tampilkan di Web</option>
                                <option value="0">Sembunyikan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-espresso">Simpan Testimoni</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openTambah() {
        document.getElementById('modal-title').innerText = 'Tambah Testimoni';
        document.getElementById('testi-id').value = '';
        document.getElementById('testi-nama').value = '';
        document.getElementById('testi-teks').value = '';
        document.getElementById('testi-rating').value = '5';
        document.getElementById('testi-visible').value = '1';
    }

    function openEdit(data) {
        document.getElementById('modal-title').innerText = 'Edit Testimoni';
        document.getElementById('testi-id').value = data.id;
        document.getElementById('testi-nama').value = data.nama;
        document.getElementById('testi-teks').value = data.teks;
        document.getElementById('testi-rating').value = data.rating;
        document.getElementById('testi-visible').value = data.is_visible;
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
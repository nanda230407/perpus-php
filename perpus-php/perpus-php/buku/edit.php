<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$title = 'Edit Buku';
$id = trim((string)($_GET['id'] ?? $_POST['id_buku'] ?? ''));
$stmt = $pdo->prepare('SELECT * FROM buku WHERE id_buku = ?');
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) { set_flash('warning', 'Buku tidak ditemukan.'); redirect('buku/'); }
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data['judul'] = post_string('judul');
    $data['pengarang'] = post_string('pengarang');
    $data['penerbit'] = post_string('penerbit');
    $tahun = post_string('tahun_terbit');
    $stok = post_string('stok');

    // Stok tidak boleh lebih kecil daripada jumlah buku yang sedang dipinjam.
    $cek = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE id_buku = ? AND status = 'dipinjam'");
    $cek->execute([$id]);
    $sedangDipinjam = (int)$cek->fetchColumn();

    if ($data['judul'] === '' || $data['pengarang'] === '' || !ctype_digit($stok) || (int)$stok < $sedangDipinjam
        || ($tahun !== '' && (!ctype_digit($tahun) || (int)$tahun > (int)date('Y')))) {
        $error = 'Input tidak valid. Stok harus minimal sebanyak buku yang sedang dipinjam dan tahun tidak boleh di masa depan.';
        $data['tahun_terbit'] = $tahun;
        $data['stok'] = $stok;
    } else {
        $stmt = $pdo->prepare('UPDATE buku SET judul=?, pengarang=?, penerbit=?, tahun_terbit=?, stok=? WHERE id_buku=?');
        $stmt->execute([$data['judul'], $data['pengarang'], $data['penerbit'] ?: null,
            $tahun !== '' ? (int)$tahun : null, (int)$stok, $id]);
        set_flash('success', 'Data buku berhasil diperbarui.');
        redirect('buku/');
    }
}
$mode = 'edit';
require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 page-title mb-3">Edit Buku</h1>
<div class="card shadow-sm"><div class="card-body">
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php require __DIR__ . '/_form.php'; ?>
    <button class="btn btn-primary">Simpan Perubahan</button>
    <a class="btn btn-secondary" href="index.php">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

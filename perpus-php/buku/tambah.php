<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$title = 'Tambah Buku';
$data = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [
        'id_buku' => strtoupper(post_string('id_buku')),
        'judul' => post_string('judul'),
        'pengarang' => post_string('pengarang'),
        'penerbit' => post_string('penerbit'),
        'tahun_terbit' => post_string('tahun_terbit'),
        'stok' => post_string('stok'),
    ];
    if (!preg_match('/^B[0-9]{3}$/', $data['id_buku']) || $data['judul'] === '' || $data['pengarang'] === ''
        || !ctype_digit($data['stok']) || (int)$data['stok'] < 0
        || ($data['tahun_terbit'] !== '' && (!ctype_digit($data['tahun_terbit']) || (int)$data['tahun_terbit'] > (int)date('Y')))) {
        $error = 'Periksa kembali input. ID harus Bxxx, judul/pengarang wajib, stok tidak boleh negatif, dan tahun tidak boleh melebihi tahun berjalan.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO buku (id_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$data['id_buku'], $data['judul'], $data['pengarang'], $data['penerbit'] ?: null,
                $data['tahun_terbit'] !== '' ? (int)$data['tahun_terbit'] : null, (int)$data['stok']]);
            set_flash('success', 'Buku berhasil ditambahkan.');
            redirect('buku/');
        } catch (PDOException $e) {
            $error = (int)($e->errorInfo[1] ?? 0) === 1062 ? 'ID buku sudah digunakan.' : 'Data buku gagal disimpan.';
        }
    }
}
$mode = 'tambah';
require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 page-title mb-3">Tambah Buku</h1>
<div class="card shadow-sm"><div class="card-body">
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php require __DIR__ . '/_form.php'; ?>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-secondary" href="index.php">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$title = 'Catat Peminjaman';
$anggota = $pdo->query('SELECT id_anggota, nama FROM anggota ORDER BY nama')->fetchAll();
$buku = $pdo->query('SELECT id_buku, judul, stok FROM buku WHERE stok > 0 ORDER BY judul')->fetchAll();
$error = '';
$pilihAnggota = '';
$pilihBuku = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pilihAnggota = post_string('id_anggota');
    $pilihBuku = post_string('id_buku');
    if ($pilihAnggota === '' || $pilihBuku === '') {
        $error = 'Pilih anggota dan buku terlebih dahulu.';
    } else {
        try {
            $pdo->beginTransaction();
            $lock = $pdo->prepare('SELECT stok FROM buku WHERE id_buku = ? FOR UPDATE');
            $lock->execute([$pilihBuku]);
            $stok = $lock->fetchColumn();
            if ($stok === false) throw new RuntimeException('Buku tidak ditemukan.');
            if ((int)$stok < 1) throw new RuntimeException('Stok buku habis.');

            $cekAnggota = $pdo->prepare('SELECT COUNT(*) FROM anggota WHERE id_anggota = ?');
            $cekAnggota->execute([$pilihAnggota]);
            if ((int)$cekAnggota->fetchColumn() === 0) throw new RuntimeException('Anggota tidak ditemukan.');

            $insert = $pdo->prepare("INSERT INTO peminjaman (id_anggota, id_buku, tgl_pinjam, status) VALUES (?, ?, CURDATE(), 'dipinjam')");
            $insert->execute([$pilihAnggota, $pilihBuku]);
            $update = $pdo->prepare('UPDATE buku SET stok = stok - 1 WHERE id_buku = ?');
            $update->execute([$pilihBuku]);
            $pdo->commit();
            set_flash('success', 'Peminjaman berhasil dicatat dan stok buku diperbarui.');
            redirect('peminjaman/');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = $e instanceof RuntimeException ? $e->getMessage() : 'Peminjaman gagal. Periksa data anggota dan buku.';
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 page-title mb-3">Catat Peminjaman</h1>
<div class="card shadow-sm"><div class="card-body">
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (!$anggota || !$buku): ?><div class="alert alert-warning">Pastikan data anggota tersedia dan ada buku dengan stok lebih dari nol.</div><?php endif; ?>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="mb-3"><label class="form-label">Anggota</label>
        <select class="form-select" name="id_anggota" required>
            <option value="">-- Pilih Anggota --</option>
            <?php foreach ($anggota as $a): ?><option value="<?= e($a['id_anggota']) ?>" <?= $pilihAnggota === $a['id_anggota'] ? 'selected' : '' ?>><?= e($a['id_anggota'] . ' - ' . $a['nama']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3"><label class="form-label">Buku</label>
        <select class="form-select" name="id_buku" required>
            <option value="">-- Pilih Buku --</option>
            <?php foreach ($buku as $b): ?><option value="<?= e($b['id_buku']) ?>" <?= $pilihBuku === $b['id_buku'] ? 'selected' : '' ?>><?= e($b['judul'] . ' (stok: ' . $b['stok'] . ')') ?></option><?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-primary" <?= (!$anggota || !$buku) ? 'disabled' : '' ?>>Simpan Peminjaman</button>
    <a class="btn btn-secondary" href="index.php">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

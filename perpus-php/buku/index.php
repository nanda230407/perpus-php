<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$title = 'Data Buku';
$q = trim((string)($_GET['q'] ?? ''));
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM buku WHERE judul LIKE :q OR pengarang LIKE :q ORDER BY id_buku');
    $stmt->execute(['q' => "%{$q}%"]);
} else {
    $stmt = $pdo->query('SELECT * FROM buku ORDER BY id_buku');
}
$buku = $stmt->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div><h1 class="h3 page-title mb-1">Data Buku</h1><p class="text-muted mb-0">Kelola koleksi buku perpustakaan.</p></div>
    <a class="btn btn-primary" href="tambah.php">+ Tambah Buku</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form class="row g-2 mb-3" method="get">
            <div class="col-md-9"><input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau pengarang..."></div>
            <div class="col-md-3 d-grid"><button class="btn btn-outline-primary">Cari</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light"><tr><th>ID</th><th>Judul</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (!$buku): ?><tr><td colspan="7" class="text-center text-muted py-4">Data buku tidak ditemukan.</td></tr><?php endif; ?>
                <?php foreach ($buku as $row): ?>
                    <tr>
                        <td><?= e($row['id_buku']) ?></td><td><?= e($row['judul']) ?></td>
                        <td><?= e($row['pengarang']) ?></td><td><?= e($row['penerbit']) ?></td>
                        <td><?= e((string)$row['tahun_terbit']) ?></td><td><span class="badge text-bg-info"><?= (int)$row['stok'] ?></span></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-warning" href="edit.php?id=<?= urlencode($row['id_buku']) ?>">Edit</a>
                            <form class="d-inline" method="post" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= e($row['id_buku']) ?>">
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

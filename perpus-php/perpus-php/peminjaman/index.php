<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$title = 'Data Peminjaman';
$status = (string)($_GET['status'] ?? '');
$sql = "SELECT p.id_pinjam, a.nama, b.judul, p.tgl_pinjam, p.tgl_kembali, p.status,
        CASE WHEN p.status = 'dipinjam' THEN GREATEST(DATEDIFF(CURDATE(), p.tgl_pinjam) - 7, 0) ELSE 0 END AS hari_terlambat
        FROM peminjaman p
        INNER JOIN anggota a ON a.id_anggota = p.id_anggota
        INNER JOIN buku b ON b.id_buku = p.id_buku";
if (in_array($status, ['dipinjam', 'kembali'], true)) {
    $stmt = $pdo->prepare($sql . ' WHERE p.status = ? ORDER BY p.tgl_pinjam DESC, p.id_pinjam DESC');
    $stmt->execute([$status]);
} else {
    $stmt = $pdo->query($sql . ' ORDER BY p.tgl_pinjam DESC, p.id_pinjam DESC');
}
$rows = $stmt->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div><h1 class="h3 page-title mb-1">Data Peminjaman</h1><p class="text-muted mb-0">Transaksi peminjaman dan pengembalian buku.</p></div>
    <a class="btn btn-primary" href="tambah.php">+ Catat Peminjaman</a>
</div>
<div class="card shadow-sm"><div class="card-body">
    <form method="get" class="row g-2 mb-3">
        <div class="col-md-9">
            <select class="form-select" name="status">
                <option value="">Semua Status</option>
                <option value="dipinjam" <?= $status === 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                <option value="kembali" <?= $status === 'kembali' ? 'selected' : '' ?>>Kembali</option>
            </select>
        </div>
        <div class="col-md-3 d-grid"><button class="btn btn-outline-primary">Filter</button></div>
    </form>
    <div class="table-responsive"><table class="table table-hover">
        <thead class="table-light"><tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Terlambat</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?><tr><td colspan="8" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif; ?>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= (int)$row['id_pinjam'] ?></td><td><?= e($row['nama']) ?></td><td><?= e($row['judul']) ?></td>
            <td><?= e($row['tgl_pinjam']) ?></td><td><?= e($row['tgl_kembali'] ?? '-') ?></td>
            <td><span class="badge text-bg-<?= $row['status'] === 'kembali' ? 'success' : 'warning' ?>"><?= e($row['status']) ?></span></td>
            <td><?= (int)$row['hari_terlambat'] ?> hari</td>
            <td class="text-nowrap">
                <?php if ($row['status'] === 'dipinjam'): ?>
                <form class="d-inline" method="post" action="kembalikan.php" onsubmit="return confirm('Proses pengembalian buku?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$row['id_pinjam'] ?>">
                    <button class="btn btn-sm btn-success">Kembalikan</button>
                </form>
                <?php endif; ?>
                <form class="d-inline" method="post" action="hapus.php" onsubmit="return confirm('Hapus transaksi ini?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$row['id_pinjam'] ?>">
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <div class="form-text">Keterlambatan dihitung setelah 7 hari sejak tanggal peminjaman.</div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('peminjaman/');
verify_csrf();
$id = (int)post_string('id');

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT id_buku, status FROM peminjaman WHERE id_pinjam = ? FOR UPDATE');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) throw new RuntimeException('Transaksi tidak ditemukan.');
    if ($row['status'] === 'dipinjam') {
        $restore = $pdo->prepare('UPDATE buku SET stok = stok + 1 WHERE id_buku = ?');
        $restore->execute([$row['id_buku']]);
    }
    $del = $pdo->prepare('DELETE FROM peminjaman WHERE id_pinjam = ?');
    $del->execute([$id]);
    $pdo->commit();
    set_flash('success', 'Transaksi berhasil dihapus.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('danger', $e instanceof RuntimeException ? $e->getMessage() : 'Transaksi gagal dihapus.');
}
redirect('peminjaman/');

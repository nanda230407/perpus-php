<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('peminjaman/');
verify_csrf();
$id = (int)post_string('id');

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id_buku, status FROM peminjaman WHERE id_pinjam = ? FOR UPDATE");
    $stmt->execute([$id]);
    $pinjam = $stmt->fetch();
    if (!$pinjam) throw new RuntimeException('Transaksi tidak ditemukan.');
    if ($pinjam['status'] !== 'dipinjam') throw new RuntimeException('Transaksi sudah dikembalikan.');

    $update = $pdo->prepare("UPDATE peminjaman SET status = 'kembali', tgl_kembali = CURDATE() WHERE id_pinjam = ?");
    $update->execute([$id]);
    $stok = $pdo->prepare('UPDATE buku SET stok = stok + 1 WHERE id_buku = ?');
    $stok->execute([$pinjam['id_buku']]);
    $pdo->commit();
    set_flash('success', 'Buku berhasil dikembalikan dan stok diperbarui.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('danger', $e instanceof RuntimeException ? $e->getMessage() : 'Pengembalian gagal diproses.');
}
redirect('peminjaman/');

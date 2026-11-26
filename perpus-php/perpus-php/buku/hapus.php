<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('buku/');
verify_csrf();
$id = post_string('id');
try {
    $stmt = $pdo->prepare('DELETE FROM buku WHERE id_buku = ?');
    $stmt->execute([$id]);
    set_flash($stmt->rowCount() ? 'success' : 'warning', $stmt->rowCount() ? 'Buku berhasil dihapus.' : 'Buku tidak ditemukan.');
} catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1451) {
        set_flash('danger', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.');
    } else {
        set_flash('danger', 'Buku gagal dihapus karena terjadi kesalahan database.');
    }
}
redirect('buku/');

<div class="mb-3">
    <label class="form-label">ID Buku</label>
    <input class="form-control" name="id_buku" maxlength="4" pattern="B[0-9]{3}" required
           value="<?= e($data['id_buku'] ?? '') ?>" <?= $mode === 'edit' ? 'readonly' : '' ?> placeholder="Contoh: B008">
    <div class="form-text">Gunakan format B diikuti tiga angka.</div>
</div>
<div class="mb-3">
    <label class="form-label">Judul Buku</label>
    <input class="form-control" name="judul" maxlength="100" required value="<?= e($data['judul'] ?? '') ?>">
</div>
<div class="mb-3">
    <label class="form-label">Pengarang</label>
    <input class="form-control" name="pengarang" maxlength="50" required value="<?= e($data['pengarang'] ?? '') ?>">
</div>
<div class="mb-3">
    <label class="form-label">Penerbit</label>
    <input class="form-control" name="penerbit" maxlength="50" value="<?= e($data['penerbit'] ?? '') ?>">
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tahun Terbit</label>
        <input class="form-control" type="number" name="tahun_terbit" min="1000" max="<?= date('Y') ?>" value="<?= e((string)($data['tahun_terbit'] ?? date('Y'))) ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input class="form-control" type="number" name="stok" min="0" required value="<?= e((string)($data['stok'] ?? 0)) ?>">
    </div>
</div>

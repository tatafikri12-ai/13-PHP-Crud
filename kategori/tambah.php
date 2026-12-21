<?php
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql  = "INSERT INTO kategori_obat (nama_kategori, keterangan) VALUES (:nama, :ket)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $_POST['nama_kategori'],
        ':ket'  => $_POST['keterangan']
    ]);

    header("Location: index.php");
    exit;
}

ob_start();
$title       = "Tambah Kategori Obat";
$active_menu = "kategori";
?>

<div class="header-section">
    <h2><?= $title ?></h2>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>
<form method="POST">
    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" required placeholder="Contoh: Obat Bebas Terbatas">
    </div>
    <div class="form-group">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3" placeholder="Deskripsi singkat kategori..."></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
</form>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>

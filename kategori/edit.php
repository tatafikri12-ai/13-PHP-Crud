<?php
require '../config/koneksi.php';
$id   = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM kategori_obat WHERE id_kategori = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    die("Data kategori tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql    = "UPDATE kategori_obat SET nama_kategori = :nama, keterangan = :ket WHERE id_kategori = :id";
    $update = $pdo->prepare($sql);
    $update->execute([
        ':nama' => $_POST['nama_kategori'],
        ':ket'  => $_POST['keterangan'],
        ':id'   => $id
    ]);

    header("Location: index.php");
    exit;
}
$title       = "Edit Kategori Obat";
$active_menu = "kategori";
ob_start();

?>
    <div class="header-section">
        <h2>Edit Kategori Obat</h2>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
    <form method="POST">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($data['nama_kategori']) ?>" required>
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($data['keterangan']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Kategori</button>
    </form>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>

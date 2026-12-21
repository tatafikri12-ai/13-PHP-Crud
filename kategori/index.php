<?php
require '../config/koneksi.php';
$stmt = $pdo->query("SELECT * FROM kategori_obat ORDER BY id_kategori DESC");
$kategoriList = $stmt->fetchAll();

ob_start();
$title       = "Data Kategori Obat";
$active_menu = "kategori";
?>
<div class="header-section">
    <h2>Daftar Kategori Obat</h2>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] == 'relasi'): ?>
    <div class="alert">Kategori tidak dapat dihapus karena masih digunakan pada tabel data obat!</div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="30%">Nama Kategori</th>
            <th>Keterangan</th>
            <th width="18%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1;
        foreach ($kategoriList as $row) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><strong><?= htmlspecialchars($row['nama_kategori']) ?></strong></td>
                <td><?= htmlspecialchars($row['keterangan']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id_kategori'] ?>" class="btn btn-warning">Edit</a>
                    <a href="hapus.php?id=<?= $row['id_kategori'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>

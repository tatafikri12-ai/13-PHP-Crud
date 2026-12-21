<?php
require '../config/koneksi.php';

$sql = "SELECT obat.*, kategori_obat.nama_kategori
        FROM obat
        INNER JOIN kategori_obat ON obat.id_kategori = kategori_obat.id_kategori
        ORDER BY obat.id_obat DESC";
$obatList = $pdo->query($sql)->fetchAll();

// Pengaturan Template
$title       = "Data Obat";
$active_menu = "obat";

ob_start();
?>

<div class="header-section">
    <h2>Daftar Persediaan Obat</h2>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Obat</a>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Obat</th>
            <th>Nama Obat</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th width="18%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($obatList as $row) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kode_obat']) ?></td>
            <td><strong><?= htmlspecialchars($row['nama_obat']) ?></strong></td>
            <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= $row['stok'] ?> pcs</td>
            <td>
                <a href="edit.php?id=<?= $row['id_obat'] ?>" class="btn btn-warning">Edit</a>
                <a href="hapus.php?id=<?= $row['id_obat'] ?>" class="btn btn-danger" onclick="return confirm('Hapus data obat ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>

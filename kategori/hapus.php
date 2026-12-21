<?php
require '../config/koneksi.php';

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM kategori_obat WHERE id_kategori = :id");
    $stmt->execute([':id' => $id]);
    header("Location: index.php");
} catch (PDOException $e) {
    // Error code 23000: Integrity constraint violation (Foreign Key masih terpakai)
    header("Location: index.php?error=relasi");
}
exit;
?>

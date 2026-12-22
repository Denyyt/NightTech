<?php
include 'koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM laptops WHERE id=$id"));
if (!$row) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Laptop - NightTech</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="dark-blue">
  <div class="wrap">
    <div class="panel">
      <h2>Edit Laptop Gaming</h2>
      <form action="proses_crud.php" method="POST" enctype="multipart/form-data" class="form-grid">
        <input type="hidden" name="aksi" value="update">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row['gambar']); ?>">

        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>
        <select name="tier">
          <?php foreach (['S','A+','A','B+','B','C'] as $t): ?>
            <option value="<?= $t; ?>" <?= $row['tier']===$t?'selected':''; ?>>Tier <?= $t; ?></option>
          <?php endforeach; ?>
        </select>
        <select name="kondisi">
          <?php foreach (['Baru','Bekas'] as $k): ?>
            <option value="<?= $k; ?>" <?= $row['kondisi']===$k?'selected':''; ?>><?= $k; ?></option>
          <?php endforeach; ?>
        </select>
        <input type="text" name="badge" value="<?= htmlspecialchars($row['badge']); ?>">
        <input type="text" name="spesifikasi" value="<?= htmlspecialchars($row['spesifikasi']); ?>" required>
        <input type="number" name="harga" value="<?= $row['harga']; ?>" required>
        <input type="text" name="toko_utama" value="<?= htmlspecialchars($row['toko_utama']); ?>" required>
        <input type="number" name="harga_toko_utama" value="<?= $row['harga_toko_utama']; ?>" required>
        <input type="text" name="toko_lain" value="<?= htmlspecialchars($row['toko_lain']); ?>">
        <input type="number" name="harga_toko_lain" value="<?= $row['harga_toko_lain']; ?>">
        <input type="number" name="stok" value="<?= $row['stok']; ?>" required>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

        <div class="actions">
          <button type="submit" class="btn-blue">Simpan</button>
          <a href="index.php" class="btn-ghost">Batal</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
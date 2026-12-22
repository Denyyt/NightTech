<?php
include 'koneksi.php';

$kondisi = $_GET['kondisi'] ?? 'Semua';
$range = $_GET['range'] ?? 'Semua';
$tier = $_GET['tier'] ?? 'Semua';
$sort = $_GET['sort'] ?? 'normal';
$compareIds = array_map('intval', $_GET['compare'] ?? []);

$where = [];
if ($kondisi === 'Baru' || $kondisi === 'Bekas') $where[] = "kondisi='$kondisi'";
if ($kondisi === 'Habis') $where[] = "stok=0";
if ($tier !== 'Semua') {
    $tEsc = mysqli_real_escape_string($conn, $tier);
    $where[] = "tier='$tEsc'";
}
if ($range === '10-15') $where[] = "harga BETWEEN 10000000 AND 15000000";
if ($range === '15-20') $where[] = "harga BETWEEN 15000001 AND 20000000";
if ($range === '20-30') $where[] = "harga BETWEEN 20000001 AND 30000000";
if ($range === '30-50') $where[] = "harga > 30000000";

$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$order = match ($sort) {
    'murah' => 'ORDER BY harga ASC',
    'mahal' => 'ORDER BY harga DESC',
    default => 'ORDER BY id DESC'
};

$rows = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM laptops $sqlWhere $order"), MYSQLI_ASSOC);
$totalTersedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM laptops WHERE stok > 0"))['c'];
$totalHabis = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM laptops WHERE stok = 0"))['c'];

$compareRows = [];
if ($compareIds) {
    $in = implode(',', array_slice($compareIds, 0, 3));
    $compareRows = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM laptops WHERE id IN ($in)"), MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rekomendasi & Tier List Laptop Gaming - NightTech</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="dark-blue">
  <header class="topbar">
    <div class="wrap topbar-inner">
      <div class="brand">NightTech <span>Katalog Laptop Gaming</span></div>
      <nav>
        <a href="index.php">Katalog</a>
        <a href="#budget">Budget</a>
        <a href="#tambah">Tambah Data</a>
      </nav>
    </div>
  </header>

  <main class="wrap">
    <section class="hero">
      <p class="eyebrow">Rekomendasi & Tier List Laptop Gaming</p>
      <h1>NightTech — Katalog Laptop Toko Terpercaya</h1>
      <p class="sub">Stok terakhir dicek: <?= date('d F Y'); ?></p>
      <div class="hero-cta">
        <a href="#katalog" class="btn-blue">Lihat Semua Laptop</a>
        <a href="#tambah" class="btn-ghost">+ Input Laptop</a>
      </div>
    </section>

    <section id="budget" class="panel">
      <h2>Budget kamu berapa?</h2>
      <div class="budget-grid">
        <a class="budget-card" href="?range=10-15#katalog"><strong>10–15 Juta</strong><span>Entry Gaming</span></a>
        <a class="budget-card" href="?range=15-20#katalog"><strong>15–20 Juta</strong><span>Mid Gaming</span></a>
        <a class="budget-card" href="?range=20-30#katalog"><strong>20–30 Juta</strong><span>High Gaming</span></a>
        <a class="budget-card" href="?range=30-50#katalog"><strong>30+ Juta</strong><span>Flagship</span></a>
      </div>
    </section>

    <form method="GET" action="#katalog" class="filter-bar">
      <select name="kondisi">
        <?php foreach (['Semua','Baru','Bekas','Habis'] as $k): ?>
          <option value="<?= $k; ?>" <?= $kondisi===$k?'selected':''; ?>>Kondisi: <?= $k; ?></option>
        <?php endforeach; ?>
      </select>
      <select name="range">
        <option value="Semua" <?= $range==='Semua'?'selected':''; ?>>Semua Harga</option>
        <option value="10-15" <?= $range==='10-15'?'selected':''; ?>>Rp 10–15 Juta</option>
        <option value="15-20" <?= $range==='15-20'?'selected':''; ?>>Rp 15–20 Juta</option>
        <option value="20-30" <?= $range==='20-30'?'selected':''; ?>>Rp 20–30 Juta</option>
        <option value="30-50" <?= $range==='30-50'?'selected':''; ?>>Rp 30+ Juta</option>
      </select>
      <select name="tier">
        <?php foreach (['Semua','S','A+','A','B+','B','C'] as $t): ?>
          <option value="<?= $t; ?>" <?= $tier===$t?'selected':''; ?>>Tier: <?= $t; ?></option>
        <?php endforeach; ?>
      </select>
      <select name="sort">
        <option value="normal" <?= $sort==='normal'?'selected':''; ?>>Urutkan: Normal</option>
        <option value="murah" <?= $sort==='murah'?'selected':''; ?>>Termurah</option>
        <option value="mahal" <?= $sort==='mahal'?'selected':''; ?>>Termahal</option>
      </select>
      <button type="submit" class="btn-blue">Terapkan</button>
      <span class="stats"><?= $totalTersedia; ?> tersedia, <?= $totalHabis; ?> habis</span>
    </form>

    <?php if ($compareRows): ?>
    <section class="panel compare-box">
      <h2>Perbandingan Laptop (<?= count($compareRows); ?>)</h2>
      <div class="compare-grid">
        <?php foreach ($compareRows as $c): ?>
          <div class="compare-card">
            <strong><?= htmlspecialchars($c['nama']); ?></strong>
            <div>Tier <?= htmlspecialchars($c['tier']); ?> • <?= htmlspecialchars($c['kondisi']); ?></div>
            <div class="price">Rp <?= number_format($c['harga'], 0, ',', '.'); ?></div>
            <small><?= htmlspecialchars($c['spesifikasi']); ?></small>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <section id="katalog" class="grid-cards">
      <?php foreach ($rows as $r):
        $imgFile = basename($r['gambar'] ?: 'default-laptop.png');
        $imgSrc = file_exists(__DIR__ . '/images/' . $imgFile) ? 'images/' . $imgFile : 'images/default-laptop.png';
        $specs = array_map('trim', explode(',', $r['spesifikasi']));
        $stok = (int) $r['stok'];
        $isHabis = $stok <= 0;
      ?>
      <article class="card <?= $isHabis ? 'card-habis' : ''; ?>">
        <div class="thumb-box">
          <img src="<?= htmlspecialchars($imgSrc); ?>" alt="<?= htmlspecialchars($r['nama']); ?>">
          <span class="pill tier thumb-tier">Tier <?= htmlspecialchars($r['tier']); ?></span>
          <span class="pill thumb-cond"><?= strtoupper(htmlspecialchars($r['kondisi'])); ?></span>
          <span class="pill accent thumb-badge"><?= htmlspecialchars($r['badge']); ?></span>
          <?php if ($isHabis): ?>
            <span class="stok-overlay">HABIS</span>
          <?php endif; ?>
        </div>

        <h3><?= htmlspecialchars($r['nama']); ?></h3>
        <div class="stok-row">
          <span class="stok-badge <?= $isHabis ? 'habis' : 'ada'; ?>">
            <?= $isHabis ? 'Stok Habis (0 unit)' : 'Sisa Stok: ' . $stok . ' unit'; ?>
          </span>
        </div>

        <ul class="spec-list">
          <?php foreach ($specs as $sp): ?>
            <li><?= htmlspecialchars($sp); ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="price">Rp <?= number_format($r['harga'], 0, ',', '.'); ?></div>
        <ul class="stores">
          <li><?= htmlspecialchars($r['toko_utama']); ?> — <strong>Rp <?= number_format($r['harga_toko_utama'], 0, ',', '.'); ?></strong></li>
          <?php if ($r['toko_lain']): ?>
            <li><?= htmlspecialchars($r['toko_lain']); ?> — Rp <?= number_format($r['harga_toko_lain'], 0, ',', '.'); ?></li>
          <?php endif; ?>
        </ul>

        <div class="card-footer">
          <a class="link-compare" href="?compare[]=<?= $r['id']; ?>#katalog">+ Bandingin</a>
          <div class="crud-links">
            <a href="edit.php?id=<?= $r['id']; ?>">Edit</a>
            <a href="proses_crud.php?aksi=hapus&id=<?= $r['id']; ?>" onclick="return confirm('Hapus laptop ini?')">Hapus</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </section>

    <section id="tambah" class="panel">
      <h2>Tambah Laptop Gaming (CRUD)</h2>
      <form action="proses_crud.php" method="POST" enctype="multipart/form-data" class="form-grid">
        <input type="hidden" name="aksi" value="tambah">
        <input type="text" name="nama" placeholder="Nama Laptop Gaming" required>
        <select name="tier">
          <option value="S">Tier S</option><option value="A+">Tier A+</option>
          <option value="A">Tier A</option><option value="B+">Tier B+</option>
        </select>
        <select name="kondisi"><option value="Baru">Baru</option><option value="Bekas">Bekas</option></select>
        <input type="text" name="badge" placeholder="Badge (cth: PILIHAN NIGHTTECH)">
        <input type="text" name="spesifikasi" placeholder="CPU, GPU, RAM, SSD" required>
        <input type="number" name="harga" placeholder="Harga Utama (Rp)" required>
        <input type="text" name="toko_utama" placeholder="Toko Utama" value="NightTech Official" required>
        <input type="number" name="harga_toko_utama" placeholder="Harga Toko Utama" required>
        <input type="text" name="toko_lain" placeholder="Toko Pembanding">
        <input type="number" name="harga_toko_lain" placeholder="Harga Pembanding" value="0">
        <input type="number" name="stok" placeholder="Stok" value="1" required>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
        <button type="submit" class="btn-blue">Simpan Laptop</button>
      </form>
    </section>
  </main>

  <footer class="footer wrap">NightTech • Katalog & Tier List Laptop Gaming (PHP + MySQL)</footer>
</body>
</html>
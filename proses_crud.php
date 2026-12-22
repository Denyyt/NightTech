<?php
include 'koneksi.php';
$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

function uploadGambar($defaultName = 'default-laptop.png') {
    if (empty($_FILES['gambar']['name'])) return $defaultName;

    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) return $defaultName;

    $dir = __DIR__ . '/images/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $namaFile = time() . '_' . rand(100, 999) . '.' . $ext;
    return move_uploaded_file($_FILES['gambar']['tmp_name'], $dir . $namaFile)
        ? $namaFile
        : $defaultName;
}

if ($aksi === 'tambah') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $tier = mysqli_real_escape_string($conn, $_POST['tier']);
    $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $badge = mysqli_real_escape_string($conn, $_POST['badge']);
    $spesifikasi = mysqli_real_escape_string($conn, $_POST['spesifikasi']);
    $harga = (int) $_POST['harga'];
    $toko_utama = mysqli_real_escape_string($conn, $_POST['toko_utama']);
    $harga_utama = (int) $_POST['harga_toko_utama'];
    $toko_lain = mysqli_real_escape_string($conn, $_POST['toko_lain']);
    $harga_lain = (int) $_POST['harga_toko_lain'];
    $stok = (int) $_POST['stok'];
    $gambar = mysqli_real_escape_string($conn, uploadGambar('default-laptop.png'));

    mysqli_query($conn, "INSERT INTO laptops
        (nama, tier, kondisi, badge, spesifikasi, harga, toko_utama, harga_toko_utama, toko_lain, harga_toko_lain, stok, gambar)
        VALUES ('$nama','$tier','$kondisi','$badge','$spesifikasi',$harga,'$toko_utama',$harga_utama,'$toko_lain',$harga_lain,$stok,'$gambar')");
}

if ($aksi === 'update') {
    $id = (int) $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $tier = mysqli_real_escape_string($conn, $_POST['tier']);
    $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $badge = mysqli_real_escape_string($conn, $_POST['badge']);
    $spesifikasi = mysqli_real_escape_string($conn, $_POST['spesifikasi']);
    $harga = (int) $_POST['harga'];
    $toko_utama = mysqli_real_escape_string($conn, $_POST['toko_utama']);
    $harga_utama = (int) $_POST['harga_toko_utama'];
    $toko_lain = mysqli_real_escape_string($conn, $_POST['toko_lain']);
    $harga_lain = (int) $_POST['harga_toko_lain'];
    $stok = (int) $_POST['stok'];
    $gambarLama = $_POST['gambar_lama'] ?: 'default-laptop.png';
    $gambar = mysqli_real_escape_string($conn, uploadGambar($gambarLama));

    mysqli_query($conn, "UPDATE laptops SET
        nama='$nama', tier='$tier', kondisi='$kondisi', badge='$badge',
        spesifikasi='$spesifikasi', harga=$harga, toko_utama='$toko_utama',
        harga_toko_utama=$harga_utama, toko_lain='$toko_lain',
        harga_toko_lain=$harga_lain, stok=$stok, gambar='$gambar' WHERE id=$id");
}

if ($aksi === 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($conn, "DELETE FROM laptops WHERE id=$id");
}

header("Location: index.php");
exit;
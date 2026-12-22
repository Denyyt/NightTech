<?php
$conn = mysqli_connect("localhost", "root", "", "db_nighttech");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
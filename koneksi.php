<?php
$conn = mysqli_connect("localhost", "root", "", "db_escokelat");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
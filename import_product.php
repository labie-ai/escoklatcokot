<?php
// Simple import script: copy an image from foto/ to uploads/ and insert a product row.
include 'koneksi.php';

$sourceFile = 'foto/mix.JPG';
$destDir = 'uploads';
$destFile = $destDir . '/' . basename($sourceFile);

if(!file_exists($sourceFile)){
    echo "Sumber gambar tidak ditemukan: $sourceFile";
    exit;
}

if(!is_dir($destDir)) mkdir($destDir, 0777, true);

if(!file_exists($destFile)){
    if(!copy($sourceFile, $destFile)){
        echo "Gagal menyalin file ke $destFile";
        exit;
    }
}

$nama = 'Mix Special';
$harga = 25000;
$deskripsi = 'Menu mix spesial, porsi besar.';
$gambar = basename($destFile);

// cek apakah produk dengan nama sama sudah ada
$nama_safe = mysqli_real_escape_string($conn, $nama);
$cek = mysqli_query($conn, "SELECT id FROM produk WHERE nama = '$nama_safe' LIMIT 1");
if(mysqli_num_rows($cek) > 0){
    echo "Produk sudah ada di database (tidak menambahkan duplikat).<br>Gambar tersedia di: $destFile";
    exit;
}

$des_safe = mysqli_real_escape_string($conn, $deskripsi);
$sql = "INSERT INTO produk (nama, harga, deskripsi, gambar) VALUES ('{$nama_safe}', {$harga}, '{$des_safe}', '{$gambar}')";
if(mysqli_query($conn, $sql)){
    echo "Produk berhasil ditambahkan. Gambar: $destFile";
} else {
    echo "Gagal menambahkan produk: " . mysqli_error($conn);
}
?>

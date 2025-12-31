<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
include 'header.php';

/* =========================
   LOGIKA PRODUK
========================= */
if(isset($_POST['tambah_produk'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = $_POST['harga'];
    $desc  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $foto  = $_FILES['gambar']['name'];

    move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/".$foto);
    mysqli_query($conn, "INSERT INTO produk (nama, harga, deskripsi, gambar)
                         VALUES ('$nama','$harga','$desc','$foto')");
    header("Location: admin.php?page=produk");
}

if(isset($_POST['edit_produk'])) {
    $id    = $_POST['id'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = $_POST['harga'];
    $desc  = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    if(!empty($_FILES['gambar']['name'])) {
        $foto = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/".$foto);
        mysqli_query($conn, "UPDATE produk SET
            nama='$nama', harga='$harga', deskripsi='$desc', gambar='$foto'
            WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE produk SET
            nama='$nama', harga='$harga', deskripsi='$desc'
            WHERE id=$id");
    }
    header("Location: admin.php?page=produk");
}

if(isset($_GET['hapus_produk'])) {
    mysqli_query($conn, "DELETE FROM produk WHERE id=".$_GET['hapus_produk']);
    header("Location: admin.php?page=produk");
}

/* =========================
   LOGIKA TESTIMONI
========================= */
if(isset($_POST['tambah_testi'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_testi']);
    $kom  = mysqli_real_escape_string($conn, $_POST['komentar']);
    $rate = $_POST['rating'];

    mysqli_query($conn, "INSERT INTO testimoni (nama, komentar, rating)
                         VALUES ('$nama','$kom','$rate')");
    header("Location: admin.php?page=testimoni");
}

if(isset($_POST['edit_testi'])) {
    $id   = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_testi']);
    $kom  = mysqli_real_escape_string($conn, $_POST['komentar']);
    $rate = $_POST['rating'];

    mysqli_query($conn, "UPDATE testimoni SET
        nama='$nama', komentar='$kom', rating='$rate'
        WHERE id=$id");
    header("Location: admin.php?page=testimoni");
}

if(isset($_GET['hapus_testi'])) {
    mysqli_query($conn, "DELETE FROM testimoni WHERE id=".$_GET['hapus_testi']);
    header("Location: admin.php?page=testimoni");
}

$page = $_GET['page'] ?? 'produk';
?>

<style>
.sidebar {
    min-height: 100vh;
    background: #2c1b18;
    color: #fff;
}
.sidebar a {
    color: #e0d2c4;
    padding: 14px 20px;
    display: block;
    text-decoration: none;
}
.sidebar a.active,
.sidebar a:hover {
    background: #4e342e;
    color: #fff;
}
.content {
    padding: 30px;
    background: #fdf5e6;
    min-height: 100vh;
}
</style>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar px-0">
    <h5 class="text-center mt-3">OWNER PANEL</h5>
    <hr>
    <a href="?page=produk" class="<?= $page=='produk'?'active':'' ?>">Kelola Produk</a>
    <a href="?page=testimoni" class="<?= $page=='testimoni'?'active':'' ?>">Kelola Testimoni</a>
    <a href="logout.php" class="text-danger">Logout</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 content">

<?php if($page=='produk'): ?>

<h3>📦 Kelola Produk</h3>

<?php if(isset($_GET['edit_produk'])):
$ep = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id=".$_GET['edit_produk']));
?>
<form method="POST" enctype="multipart/form-data" class="row g-3 mb-4">
    <input type="hidden" name="id" value="<?= $ep['id'] ?>">
    <div class="col-md-3"><input name="nama" value="<?= htmlspecialchars($ep['nama']) ?>" class="form-control"></div>
    <div class="col-md-2"><input name="harga" value="<?= htmlspecialchars($ep['harga']) ?>" class="form-control"></div>
    <div class="col-md-3"><textarea name="deskripsi" class="form-control" rows="2"><?= htmlspecialchars($ep['deskripsi']) ?></textarea></div>
    <div class="col-md-2">
        <input type="file" id="gambar_edit" name="gambar" class="form-control">
        <?php $previewFile = 'uploads/' . $ep['gambar'];
              $previewSrc = (!empty($ep['gambar']) && file_exists($previewFile)) ? 'uploads/' . rawurlencode($ep['gambar']) : 'https://via.placeholder.com/80x80?text=No+Image'; ?>
        <img id="preview_edit" src="<?= $previewSrc ?>" alt="Preview" class="mt-2" style="width:80px;height:80px;object-fit:cover;border:1px solid #ddd;border-radius:6px;">
    </div>
    <div class="col-md-2"><button name="edit_produk" class="btn btn-warning w-100">Update</button></div>
</form>
<?php else: ?>
<form method="POST" enctype="multipart/form-data" class="row g-3 mb-4">
    <div class="col-md-3"><input name="nama" class="form-control" placeholder="Nama"></div>
    <div class="col-md-2"><input name="harga" class="form-control" placeholder="Harga"></div>
    <div class="col-md-3"><textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi"></textarea></div>
    <div class="col-md-2">
        <input type="file" id="gambar_add" name="gambar" class="form-control">
        <img id="preview_add" src="" alt="Preview" class="mt-2" style="width:80px;height:80px;object-fit:cover;border:1px solid #ddd;border-radius:6px;display:none;">
    </div>
    <div class="col-md-2"><button name="tambah_produk" class="btn btn-primary w-100">Simpan</button></div>
</form>
<?php endif; ?>

<table class="table table-bordered bg-white">
<tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Deskripsi</th><th>Aksi</th></tr>
<?php
$q = mysqli_query($conn,"SELECT * FROM produk");
while($r=mysqli_fetch_assoc($q)):
?>
<tr>
<?php
    $imgFile = 'uploads/' . $r['gambar'];
    $imgSrc = (!empty($r['gambar']) && file_exists($imgFile)) ? 'uploads/' . rawurlencode($r['gambar']) : 'https://via.placeholder.com/60x60?text=No+Image';
?>
<td><img src="<?= $imgSrc ?>" width="60" style="object-fit:cover;border-radius:6px;"></td>
<td><?= htmlspecialchars($r['nama']) ?></td>
<td>Rp <?= number_format($r['harga']) ?></td>
<td><?= htmlspecialchars($r['deskripsi']) ?></td>
<td>
<a href="?page=produk&edit_produk=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?page=produk&hapus_produk=<?= $r['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php elseif($page=='testimoni'): ?>

<h3>⭐ Kelola Testimoni</h3>

<?php if(isset($_GET['edit_testi'])):
$et = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM testimoni WHERE id=".$_GET['edit_testi']));
?>
<form method="POST" class="row g-3 mb-4">
    <input type="hidden" name="id" value="<?= $et['id'] ?>">
    <div class="col-md-3"><input name="nama_testi" value="<?= $et['nama'] ?>" class="form-control"></div>
    <div class="col-md-2">
        <select name="rating" class="form-select">
            <?php for($i=1;$i<=5;$i++): ?>
            <option value="<?= $i ?>" <?= $et['rating']==$i?'selected':'' ?>><?= $i ?> ⭐</option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-md-5"><input name="komentar" value="<?= $et['komentar'] ?>" class="form-control"></div>
    <div class="col-md-2"><button name="edit_testi" class="btn btn-warning w-100">Update</button></div>
</form>
<?php else: ?>
<form method="POST" class="row g-3 mb-4">
    <div class="col-md-3"><input name="nama_testi" class="form-control" placeholder="Nama"></div>
    <div class="col-md-2">
        <select name="rating" class="form-select">
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
        </select>
    </div>
    <div class="col-md-5"><input name="komentar" class="form-control" placeholder="Komentar"></div>
    <div class="col-md-2"><button name="tambah_testi" class="btn btn-success w-100">Tambah</button></div>
</form>
<?php endif; ?>

<table class="table table-bordered bg-white">
<tr><th>Nama</th><th>Rating</th><th>Komentar</th><th>Aksi</th></tr>
<?php
$q = mysqli_query($conn,"SELECT * FROM testimoni");
while($t=mysqli_fetch_assoc($q)):
?>
<tr>
<td><?= $t['nama'] ?></td>
<td><?= str_repeat("⭐",$t['rating']) ?></td>
<td><?= $t['komentar'] ?></td>
<td>
<a href="?page=testimoni&edit_testi=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?page=testimoni&hapus_testi=<?= $t['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php endif; ?>

</div>
</div>
</div>

<?php include 'footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function(){
    function setupPreview(inputId, imgId){
        const inp = document.getElementById(inputId);
        const img = document.getElementById(imgId);
        if(!inp) return;
        inp.addEventListener('change', function(){
            const f = inp.files[0];
            if(!f){ if(img) img.style.display='none'; return; }
            const reader = new FileReader();
            reader.onload = function(e){ if(img){ img.src = e.target.result; img.style.display='block'; } }
            reader.readAsDataURL(f);
        });
    }
    setupPreview('gambar_edit','preview_edit');
    setupPreview('gambar_add','preview_add');
});
</script>

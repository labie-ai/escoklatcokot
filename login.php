<?php
session_start();
include 'koneksi.php';

// Cek jika sudah login, langsung lempar ke halaman admin
if(isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit;
}

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    // Saran: Gunakan mysqli_real_escape_string untuk keamanan dasar
    $email = mysqli_real_escape_string($conn, $email);
    $pass = mysqli_real_escape_string($conn, $pass);

    $res = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' AND password='$pass'");
    
    if(mysqli_num_rows($res) > 0) {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else { 
        $error = "Email atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Es Cokelat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #4e342e; display: flex; align-items: center; height: 100vh; }
        .card-login { max-width: 400px; width: 100%; margin: auto; border-radius: 15px; }
        .btn-cokelat { background-color: #3e2723; color: white; }
        .btn-cokelat:hover { background-color: #2c1b18; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="card card-login shadow-lg">
        <div class="card-body p-5">
            <h3 class="text-center fw-bold mb-4">🔐 LOGIN ADMIN</h3>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger py-2 small text-center"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="masukkan email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="masukkan password" required>
                </div>
                <button type="submit" name="login" class="btn btn-cokelat w-100 py-2 fw-bold">MASUK</button>
                <div class="text-center mt-3">
                    <a href="index.php" class="text-muted small text-decoration-none">← Kembali ke Toko</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
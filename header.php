<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Es Cokelat Lumer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts: Poppins for entire site -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --cokelat: #4e342e; }
        /* Use Poppins for body, headings, and UI */
        body { background-color: #fffaf0; font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; scroll-behavior: smooth; }
        h1,h2,h3,h4,h5,h6, .navbar-brand { font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif; font-weight: 600; }
        .btn, .form-control { font-family: 'Poppins', system-ui, sans-serif; }
        .navbar { background-color: var(--cokelat) !important; }
        .hero { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('foto/banner.jpeg'); height: 60vh; background-size: cover; background-position: center; color: white; display: flex; align-items: center; justify-content: center; text-align: center; }
        .btn-cokelat { background: var(--cokelat); color: white; border-radius: 20px; font-weight: 600; letter-spacing: 0.2px; }
        .btn-cokelat:hover { background: #3e2723; color: white; }
        .cart-float { position: fixed; top: 15px; right: 80px; z-index: 1050; }
        footer { background: #2c1b18; color: white; padding: 40px 0; }
        /* Slight heading spacing and contrast */
        h1.display-3 { letter-spacing: -1px; }
        h2.fw-bold { letter-spacing: -0.3px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">escoklatcokot</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- MENU -->
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#testimoni">Testimoni</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>


                <!-- KERANJANG -->
                <li class="nav-item ms-lg-3">
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#cartModal">
                        <i class="fas fa-shopping-cart"></i>
                        Keranjang (<span id="cart-count">0</span>)
                    </button>
                </li>

                <!-- LOGIN ADMIN -->
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-outline-light btn-sm mt-2 mt-lg-0" href="login.php">
                        Login Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

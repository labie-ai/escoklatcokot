<?php include 'koneksi.php'; include 'header.php'; ?>

<section id="beranda" class="hero">
    <div class="container">
        <h1 class="display-3 fw-bold">ES COKLAT COKOT</h1>
        <p class="lead">di cokot makin top</p>
        <a href="#produk" class="btn btn-warning btn-lg px-5 fw-bold">CEK MENU</a>
    </div>
</section>

<section id="tentang" class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Tentang Kami</h2>
        <p class="mx-auto" style="max-width: 800px;">Es Coklat Cokot berdiri sejak 2022, berawal dari tren es coklat celup roti yang viral saat pandemi. Dimulai dari ruko kecil di sekitar Warkop Soeroto, antusiasme warga Kudus membuat kami terus berkembang. Kini, Es Coklat Cokot hadir di tempat yang lebih luas dan nyaman sebagai spot nongkrong favorit anak muda Kudus.</p>
    </div>
</section>

<section id="produk" class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Katalog Produk</h2>
        
        <div class="row g-4">
            <?php
            $q = mysqli_query($conn, "SELECT * FROM produk");
            while($row = mysqli_fetch_assoc($q)): ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                    <?php
                        $imgFile = 'uploads/' . $row['gambar'];
                        $imgSrc = (!empty($row['gambar']) && file_exists($imgFile)) ? 'uploads/' . rawurlencode($row['gambar']) : 'https://via.placeholder.com/250x250?text=No+Image';
                    ?>
                    <img src="<?= $imgSrc ?>" class="card-img-top" style="height: 250px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="fw-bold"><?= $row['nama'] ?></h5>
                        <p class="small text-muted"><?= $row['deskripsi'] ?></p>
                        <h4 class="text-primary fw-bold">Rp <?= number_format($row['harga']) ?></h4>
                        <button onclick="addToCart('<?= addslashes($row['nama']) ?>', <?= $row['harga'] ?>, 'uploads/<?= rawurlencode(addslashes($row['gambar'])) ?>')" class="btn btn-cokelat w-100 mt-2">Pilih Menu Ini</button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section id="testimoni" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Testimoni Pelanggan</h2>
        <div class="row g-4">
            <?php
            $q_testi = mysqli_query($conn, "SELECT * FROM testimoni");
            while($t = mysqli_fetch_assoc($q_testi)): ?>
            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm rounded-3">
                    <div class="text-warning mb-2">
                        <?php for($i=0; $i<$t['rating']; $i++) echo "★"; ?>
                    </div>
                    <p class="fst-italic">"<?= $t['komentar'] ?>"</p>
                    <h6 class="fw-bold text-end">- <?= $t['nama'] ?></h6>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section id="kontak" class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-6" id="form-pesan">
                <h3 class="fw-bold mb-4">Pesan via WhatsApp</h3>
                <div class="card p-4 shadow-sm border-0 bg-light text-dark">
                    <label class="fw-bold small mb-1">Nama Lengkap</label>
                    <input type="text" id="nama_pembeli" class="form-control mb-3" placeholder="Contoh: Budi Santoso">
                    
                    <label class="fw-bold small mb-1">Pesan / Detail Pesanan</label>
                    <textarea id="keranjang_teks" class="form-control mb-3" rows="5" placeholder="Tuliskan pesanan Anda secara manual di sini...&#10;Contoh:&#10;Pesan Es Cokelat Ori 2, Roti Bakar 1. Antar ke alamat..."></textarea>
                    
                    <button onclick="kirimWhatsApp()" class="btn btn-success btn-lg w-100 fw-bold">
                        <i class="fab fa-whatsapp me-2"></i>Kirim Sekarang
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <h3 class="fw-bold mb-4">Lokasi Outlet</h3>
                <div class="ratio ratio-16x9 rounded shadow-sm overflow-hidden border">
                    <iframe title="Lokasi Outlet" src="https://www.google.com/maps?q=Jl.%20Cokelat%20No.%20123%20Kota%20Manis&output=embed" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Fungsi jika pelanggan klik tombol di katalog, otomatis membantu mengisi textarea (opsional)
    function pilihProduk(nama) {
        const areaPesan = document.getElementById('keranjang_teks');
        const isiSekarang = areaPesan.value;
        
        // Jika box masih kosong, langsung isi. Jika sudah ada isinya, tambah di bawahnya.
        if(isiSekarang.trim() === ""){
            areaPesan.value = "Halo Admin, saya mau pesan:\n- " + nama;
        } else {
            areaPesan.value = isiSekarang + "\n- " + nama;
        }
        
        // Scroll otomatis ke form pesan agar pelanggan tahu pesanan sudah masuk
        document.getElementById('form-pesan').scrollIntoView({ behavior: 'smooth' });
    }

    function kirimWhatsApp() {
        const nama = document.getElementById('nama_pembeli').value;
        const pesan = document.getElementById('keranjang_teks').value;
        
        if(!nama || !pesan) {
            return alert("Silakan masukkan Nama dan Detail Pesanan Anda!");
        }

        // Ambil nomor WA dari database kontak atau ganti manual di sini
        const phone = "6285713400715"; 
        
        // Encode URI agar spasi dan enter terbaca di WhatsApp
        const waText = window.encodeURIComponent(`*PESANAN BARU*\n\n*Nama:* ${nama}\n*Detail:* \n${pesan}`);
        
        window.open(`https://wa.me/${phone}?text=${waText}`, '_blank');
    }

    // --- Cart functionality (localStorage) ---
    function getCart() {
        try { return JSON.parse(localStorage.getItem('escokelat_cart') || '[]'); } catch(e) { return []; }
    }

    function saveCart(cart) { localStorage.setItem('escokelat_cart', JSON.stringify(cart)); updateCartCount(); }

    function updateCartCount() {
        const cart = getCart();
        const count = cart.reduce((s,i)=>s+ (i.qty||1), 0);
        document.getElementById('cart-count').textContent = count;
    }

    function addToCart(name, price, img) {
        const cart = getCart();
        const idx = cart.findIndex(i=>i.name===name);
        if(idx > -1) {
            cart[idx].qty = (cart[idx].qty||1) + 1;
        } else {
            cart.push({ name: name, price: Number(price), qty: 1, img: img });
        }
        saveCart(cart);

        // show the cart modal so user can checkout
        const cartModalEl = document.getElementById('cartModal');
        if(cartModalEl) {
            const modal = new bootstrap.Modal(cartModalEl);
            modal.show();
            renderCart();
        }
    }

    function renderCart() {
        const cart = getCart();
        const body = document.getElementById('cart-body');
        const totalEl = document.getElementById('cart-total');
        if(!body) return;
        body.innerHTML = '';
        if(cart.length === 0) {
            body.innerHTML = '<p class="text-center">Keranjang kosong.</p>';
            totalEl.textContent = 'Rp 0';
            return;
        }
        let total = 0;
        cart.forEach((it, i) => {
            const row = document.createElement('div');
            row.className = 'd-flex align-items-center justify-content-between mb-2';
            const left = document.createElement('div');
            left.className = 'd-flex align-items-center';
            const thumb = document.createElement('img');
            thumb.src = it.img || 'uploads/default.png';
            thumb.style.width = '60px';
            thumb.style.height = '60px';
            thumb.style.objectFit = 'cover';
            thumb.style.marginRight = '12px';
            left.appendChild(thumb);
            const meta = document.createElement('div');
            meta.innerHTML = `<strong>${it.name}</strong><div class="small text-muted">Rp ${Number(it.price).toLocaleString()} x ${it.qty}</div>`;
            left.appendChild(meta);
            const right = document.createElement('div');
            right.innerHTML = `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="btn btn-outline-secondary" onclick="changeQty(${i}, -1)">-</button>
                    <button class="btn btn-outline-secondary" disabled>${it.qty}</button>
                    <button class="btn btn-outline-secondary" onclick="changeQty(${i}, 1)">+</button>
                </div>
                <button class="btn btn-sm btn-link text-danger" onclick="removeItem(${i})">Hapus</button>
            `;
            row.appendChild(left);
            row.appendChild(right);
            body.appendChild(row);
            total += it.price * it.qty;
        });
        totalEl.textContent = 'Rp ' + total.toLocaleString();
    }

    function changeQty(index, delta) {
        const cart = getCart();
        if(!cart[index]) return;
        cart[index].qty = Math.max(0, (cart[index].qty||1) + delta);
        if(cart[index].qty === 0) cart.splice(index,1);
        saveCart(cart);
        renderCart();
    }

    function removeItem(index) { const cart = getCart(); if(cart[index]) cart.splice(index,1); saveCart(cart); renderCart(); }

    function checkoutToWhatsApp() {
        const cart = getCart();
        const namaEl = document.getElementById('nama_pembeli');
        const teksEl = document.getElementById('keranjang_teks');
        const nama = namaEl.value.trim();
        const pesanManual = teksEl.value.trim();

        // require name
        if(!nama) {
            alert('Silakan isi Nama Pembeli sebelum checkout.');
            namaEl.focus();
            return;
        }

        // require either manual pesan or cart items
        if(pesanManual === '' && cart.length === 0) {
            alert('Detail pesan kosong. Silakan tambahkan produk atau isi detail pesanan.');
            teksEl.focus();
            return;
        }

        // if textarea kosong but cart has items, auto-fill textarea from cart
        let finalDetail = pesanManual;
        if(pesanManual === '' && cart.length > 0) {
            let total = 0;
            const lines = cart.map((it, idx) => {
                const subtotal = it.price * it.qty;
                total += subtotal;
                return `${idx+1}. ${it.name} - ${it.qty} x Rp ${Number(it.price).toLocaleString()} = Rp ${subtotal.toLocaleString()}`;
            }).join('\n');
            finalDetail = `${lines}\n\nTotal: Rp ${total.toLocaleString()}`;
            // do NOT write this into the custom textarea; use it only for WhatsApp message
        }

        // final WA message
        const message = `*PESANAN BARU*\n\n*Nama:* ${nama}\n\n*Detail Pesanan:*\n${finalDetail}`;
        const phone = '6285713400715';
        const waText = window.encodeURIComponent(message);
        window.open(`https://wa.me/${phone}?text=${waText}`, '_blank');

        // clear cart after opening and update UI
        localStorage.removeItem('escokelat_cart');
        updateCartCount();
        renderCart();
    }

    // Separate checkout function for the Cart modal (uses its own form inputs)
    function checkoutCartWhatsApp() {
        const cart = getCart();
        const namaEl = document.getElementById('cart_nama');
        const phoneEl = document.getElementById('cart_phone');
        const notesEl = document.getElementById('cart_notes');
        const nama = namaEl ? namaEl.value.trim() : '';
        const phone = phoneEl ? phoneEl.value.trim() : '';
        const notes = notesEl ? notesEl.value.trim() : '';

        if(!nama) {
            alert('Silakan isi Nama pada form pemesanan di Keranjang.');
            if(namaEl) namaEl.focus();
            return;
        }
        if(!phone) {
            alert('Silakan isi Nomor WhatsApp pada form pemesanan di Keranjang.');
            if(phoneEl) phoneEl.focus();
            return;
        }

        if(cart.length === 0) {
            alert('Keranjang kosong. Tambahkan produk terlebih dulu.');
            return;
        }

        let total = 0;
        const lines = cart.map((it, idx) => {
            const subtotal = it.price * it.qty;
            total += subtotal;
            return `${idx+1}. ${it.name} - ${it.qty} x Rp ${Number(it.price).toLocaleString()} = Rp ${subtotal.toLocaleString()}`;
        }).join('\n');

        let finalDetail = `${lines}\n\nTotal: Rp ${total.toLocaleString()}`;
        if(notes) finalDetail += `\n\nCatatan: ${notes}`;

        // include customer's phone number in the message but always open chat to the store owner's WhatsApp
        const ownerPhone = '6285713400715';

        // normalize and prepare customer display number
        const rawCustomer = phone || '';
        const digitsOnly = rawCustomer.replace(/[^0-9+]/g, '');
        let customerDisplay = rawCustomer;
        if(digitsOnly) {
            if(digitsOnly.startsWith('0')) customerDisplay = '+62' + digitsOnly.slice(1);
            else if(digitsOnly.startsWith('+')) customerDisplay = digitsOnly;
            else customerDisplay = '+' + digitsOnly;
        }

        const messageWithCustomer = `*PESANAN BARU*\n\n*Nama:* ${nama}\n*Nomor Pelanggan:* ${customerDisplay}\n\n*Detail Pesanan:*\n${finalDetail}`;
        const waText = window.encodeURIComponent(messageWithCustomer);
        window.open(`https://wa.me/${ownerPhone}?text=${waText}`, '_blank');

        // close modal if open
        const cartModalEl = document.getElementById('cartModal');
        if(cartModalEl) {
            const modal = bootstrap.Modal.getInstance(cartModalEl) || new bootstrap.Modal(cartModalEl);
            modal.hide();
        }

        // clear cart and UI
        localStorage.removeItem('escokelat_cart');
        updateCartCount();
        renderCart();
    }

    // initialize count on load
    document.addEventListener('DOMContentLoaded', function(){ updateCartCount(); });

    // Clear cart helpers used by footer modal
    function clearCartConfirm(){
        if(confirm('Kosongkan seluruh keranjang?')) clearCart();
    }

    function clearCart(){
        localStorage.removeItem('escokelat_cart');
        updateCartCount();
        renderCart();
    }
</script>

<?php include 'footer.php'; ?>
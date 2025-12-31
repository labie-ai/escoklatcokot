<footer>
    <div class="container text-center">
        <h4 class="fw-bold mb-3">escoklatcokot</h4>
        <p>Jl. Kyai Noorbadri Syahid, Pejaten, Langgardalem, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah</p>

        <div class="fs-3 mb-3">

            <!-- Instagram -->
            <?php
                $igLink = 'https://www.instagram.com/escoklatcokot.kudus?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==';
                $igImg  = 'foto/instagram-removebg-preview.png';

                $igSrc = file_exists($igImg)
                    ? $igImg
                    : 'https://via.placeholder.com/96x96?text=IG';
            ?>
            <a href="<?= $igLink ?>" target="_blank" rel="noopener noreferrer"
               class="mx-2 text-decoration-none" aria-label="Instagram">
                <img src="<?= $igSrc ?>" alt="Instagram"
                     style="width:96px;height:96px;object-fit:contain;vertical-align:middle;cursor:pointer;">
            </a>

            <!-- WhatsApp -->
            <?php
                $waLink = 'https://wa.me/6285713400715'; // ganti nomor WA
                $waImg  = 'foto/whatsapp-removebg-preview.png';

                $waSrc = file_exists($waImg)
                    ? $waImg
                    : 'https://via.placeholder.com/96x96?text=WA';
            ?>
            <a href="<?= $waLink ?>" target="_blank" rel="noopener noreferrer"
               class="mx-2 text-decoration-none" aria-label="WhatsApp">
                <img src="<?= $waSrc ?>" alt="WhatsApp"
                     style="width:96px;height:96px;object-fit:contain;vertical-align:middle;cursor:pointer;">
            </a>

            <!-- GoFood -->
            <?php
                $gofoodLink = 'https://gofood.co.id/kudus/restaurant/es-coklat-cokot-kudus-kota-kudus-3312f0bb-1dee-4705-9b95-476117dae4c2?bonsai_code=FoFWdQQ';
                $gofoodImg  = 'foto/gofood-removebg-preview.png';

                $gofoodSrc = file_exists($gofoodImg)
                    ? $gofoodImg
                    : 'https://via.placeholder.com/96x96?text=GoFood';
            ?>
            <a href="<?= $gofoodLink ?>" target="_blank" rel="noopener noreferrer"
               class="mx-2 text-decoration-none" aria-label="GoFood">
                <img src="<?= $gofoodSrc ?>" alt="GoFood"
                     style="width:96px;height:96px;object-fit:contain;vertical-align:middle;cursor:pointer;">
            </a>

            <!-- GrabFood -->
            <?php
                $grabLink = 'https://r.grab.com/g/6-20251229_125917_0f2a76baf499419394e2ff949bbc4c34_MEXMPS-6-C3WANBMERJ6ZJ2';
                $grabImg  = 'foto/grab-removebg-preview.png';

                $grabSrc = file_exists($grabImg)
                    ? $grabImg
                    : 'https://via.placeholder.com/96x96?text=Grab';
            ?>
            <a href="<?= $grabLink ?>" target="_blank" rel="noopener noreferrer"
               class="mx-2 text-decoration-none" aria-label="GrabFood">
                <img src="<?= $grabSrc ?>" alt="GrabFood"
                     style="width:96px;height:96px;object-fit:contain;vertical-align:middle;cursor:pointer;">
            </a>

        </div>

        <hr class="bg-secondary">
        <p class="small text-secondary mb-0">© <?= date('Y') ?> escoklatcokot. All Rights Reserved.</p>
    </div>
</footer>



<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cartModalLabel">Keranjang Belanja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="cart-body"></div>

                <hr>
                <h6 class="fw-bold">Form Pemesanan (Keranjang)</h6>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="small fw-bold">Nama</label>
                        <input type="text" id="cart_nama" class="form-control" placeholder="Nama penerima">
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold">Nomor WhatsApp</label>
                        <input type="text" id="cart_phone" class="form-control" placeholder="628xxxxxxxxxxx">
                    </div>
                    <div class="col-12 mt-2">
                        <label class="small fw-bold">Catatan / Alamat / Jam</label>
                        <textarea id="cart_notes" class="form-control" rows="2" placeholder="Alamat pengantaran, jam, permintaan khusus..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div>
                    <strong>Total: </strong> <span id="cart-total">Rp 0</span>
                </div>
                <div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Lanjut Belanja</button>
                    <button type="button" class="btn btn-outline-danger me-2" onclick="clearCartConfirm()">Kosongkan Keranjang</button>
                    <button type="button" class="btn btn-success" onclick="checkoutCartWhatsApp()">Checkout via WhatsApp</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
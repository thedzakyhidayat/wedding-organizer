<?php
include 'config/koneksi.php';

// Memulai session untuk menyimpan pilihan bahasa
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek jika ada request ganti bahasa lewat URL (?lang=...)
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Default bahasa jika belum memilih adalah Indonesia ('id')
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'id';

// Array Kamus Bahasa (ID & EN)
$translation = [
    'id' => [
        'html_lang' => 'id',
        'nav_home' => 'Home',
        'nav_about' => 'Tentang Kami',
        'nav_services' => 'Layanan & Paket',
        'nav_contact' => 'Kontak',
        'nav_admin' => 'Mlebet Admin',
        'hero_title' => 'Selamat datang di Prambanan Heritage,<br>dukungan profesional untuk hari BESAR Anda.',
        'hero_desc' => 'Impian memiliki momen sekali seumur hidup, namun bingung harus mulai dari mana? Selamat, perjalanan pernikahan bebas stres Anda dimulai di sini.',
        'hero_btn' => 'Tentang Kami',
        'marquee' => '✨ Prambanan Heritage - Spesialis Pernikahan Jawa &bull; Perencana Pernikahan Profesional &bull; Melayani Siraman, Midodareni, & Resepsi &bull; Memberikan Sentuhan Budaya di Hari Bahagia Anda &bull;',
        'about_sub' => 'Mengenal Prambanan Heritage WO',
        'about_title' => 'Saka Arsa Membangun Mahligai Sakral',
        'about_desc' => 'Berdiri sejak Januari 2020 di jantung kota budaya Yogyakarta, Prambanan Heritage Wedding Organizer lahir dari ketulusan dan kecintaan mendalam terhadap keagungan nilai adat istiadat leluhur Jawa.',
        'catalog_title' => 'Katalog Paket Heritage',
        'facility' => 'Fasilitas:',
        'contact_title' => 'Hubungi Prambanan Heritage',
        'contact_info' => '📍 Informasi Kontak',
        'address' => 'Alamat:',
        'consult_title' => 'Konsultasi Gratis',
        'consult_desc' => 'Hubungi tim kami via WhatsApp untuk penawaran detail.',
        'consult_btn' => 'Hubungi via WhatsApp'
    ],
    'en' => [
        'html_lang' => 'en',
        'nav_home' => 'Home',
        'nav_about' => 'About Us',
        'nav_services' => 'Services & Packages',
        'nav_contact' => 'Contact',
        'nav_admin' => 'Admin Login',
        'hero_title' => 'Welcome to Prambanan Heritage,<br>the professional support for your BIG day.',
        'hero_desc' => 'Dream of having a moment of your lifetime, but have no clue where to start? Congratulations, your stress-free wedding journey starts here.',
        'hero_btn' => 'About Us',
        'marquee' => '✨ Prambanan Heritage - Javanese Wedding Specialist &bull; Professional Wedding Planner &bull; Serving Siraman, Midodareni, & Reception &bull; Cultural Touch for Your Special Day &bull;',
        'about_sub' => 'Getting to Know Prambanan Heritage WO',
        'about_title' => 'Saka Arsa Building a Sacred Marriage',
        'about_desc' => 'Established since January 2020 in the heart of cultural city Yogyakarta, Prambanan Heritage Wedding Organizer was born out of sincerity and deep appreciation toward the majesty of Javanese ancestral traditions.',
        'catalog_title' => 'Heritage Package Catalogue',
        'facility' => 'Facilities:',
        'contact_title' => 'Contact Prambanan Heritage',
        'contact_info' => '📍 Contact Information',
        'address' => 'Address:',
        'consult_title' => 'Free Consultation',
        'consult_desc' => 'Contact our team via WhatsApp for detailed offers.',
        'consult_btn' => 'Contact via WhatsApp'
    ]
];

// Singkatan teks bahasa aktif
$txt = $translation[$lang];
?>
<!DOCTYPE html>
<html lang="<?= $txt['html_lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prambanan Heritage Wedding Organizer - Sugeng Rawuh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Playfair Display', 'Georgia', serif; color: #333; }
        .navbar-jawa { background-color: #ffffff !important; border-bottom: 3px solid #D4AF37; }
        .text-sogan { color: #5C3A21 !important; }
        .text-emas { color: #D4AF37 !important; }
        
        .hero-section {
            background: linear-gradient(rgba(253, 251, 247, 0.7), rgba(253, 251, 247, 0.85)), url('Konsep tradisional dengan dekorasi outdoor.jpeg') no-repeat center center;
            background-size: cover;
            color: #333;
            padding: 100px 0;
            border-bottom: 5px solid #D4AF37;
        }
        
        .hero-title {
            font-size: 3.2rem;
            color: #5C3A21;
            line-height: 1.3;
            font-weight: 500;
        }

        .hero-line {
            width: 60px;
            height: 1px;
            background-color: #888;
            display: inline-block;
            margin-right: 15px;
            vertical-align: middle;
        }

        .hero-desc {
            font-size: 1.15rem;
            color: #555;
            line-height: 1.7;
            max-width: 600px;
            display: inline-block;
            vertical-align: top;
        }
        
        .btn-sogan { background-color: #5C3A21 !important; border-color: #5C3A21 !important; color: #fff !important; font-weight: bold; }
        .btn-sogan:hover { background-color: #422917 !important; color: #D4AF37 !important; }
        
        .footer-jawa { background-color: #5C3A21; color: white; border-top: 3px solid #D4AF37; }

        .marquee-container { background-color: #5C3A21; color: #fff; padding: 15px 0; overflow: hidden; white-space: nowrap; border-top: 3px solid #D4AF37; border-bottom: 3px solid #D4AF37; }
        .marquee-text { display: inline-block; padding-left: 100%; animation: marquee 40s linear infinite; }
        @keyframes marquee { 0% { transform: translate(0, 0); } 100% { transform: translate(-100%, 0); } }

        @media (min-width: 992px) { .row-cols-lg-5 > * { flex: 0 0 auto; width: 20%; } }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-jawa shadow-sm sticky-top">
  <div class="container py-2">
    <a class="navbar-brand fw-bold text-sogan fs-3" href="#">Prambanan <span class="text-emas">Heritage WO</span></a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <div class="navbar-nav ms-auto align-items-center">
          <a class="nav-link text-sogan fw-bold me-3" href="#home"><?= $txt['nav_home']; ?></a>
          <a class="nav-link text-sogan fw-bold me-3" href="#about"><?= $txt['nav_about']; ?></a>
          <a class="nav-link text-sogan fw-bold me-3" href="#services"><?= $txt['nav_services']; ?></a>
          <a class="nav-link text-sogan fw-bold me-3" href="#contact"><?= $txt['nav_contact']; ?></a>
          
          <!-- Dropdown Bahasa -->
          <div class="nav-item dropdown me-3">
            <a class="nav-link dropdown-toggle fw-bold text-sogan" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?= $lang == 'id' ? 'ID' : 'EN'; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
              <li><a class="dropdown-menu-item dropdown-item" href="?lang=id">🇮🇩 Indonesia</a></li>
              <li><a class="dropdown-menu-item dropdown-item" href="?lang=en">🇬🇧 English</a></li>
            </ul>
          </div>

          <a class="nav-link btn btn-sogan text-white px-3" href="login.php"><?= $txt['nav_admin']; ?></a>
      </div>
    </div>
  </div>
</nav>

<section id="home" class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-1">
                <h1 class="hero-title mb-4">
                    <?= $txt['hero_title']; ?>
                </h1>
                
                <div class="d-flex align-items-start mt-4 mb-5">
                    <div class="hero-line mt-3"></div>
                    <div class="hero-desc">
                        <?= $txt['hero_desc']; ?>
                    </div>
                </div>

                <a href="#about" class="btn btn-lg btn-sogan px-4 py-2 shadow-sm" style="border-radius: 50px;">
                    <?= $txt['hero_btn']; ?>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="marquee-container">
    <div class="marquee-text">
        <span><?= $txt['marquee']; ?></span>
    </div>
</div>

<section id="about" class="container my-5 py-5">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4">
            <img src="Konsep tradisional dengan dekorasi outdoor.jpeg" alt="Javanese Heritage Wedding" class="img-fluid rounded shadow-sm border">
        </div>
        <div class="col-md-6 p-4">
            <span class="text-uppercase fw-bold text-emas small tracking-wide" style="letter-spacing: 1.5px;"><?= $txt['about_sub']; ?></span>
            <h2 class="fw-bold text-sogan mt-1 mb-3"><?= $txt['about_title']; ?></h2>
            <p class="text-muted mb-3" style="font-size: 0.95rem; text-align: justify; line-height: 1.7;"><?= $txt['about_desc']; ?></p>
        </div>
    </div>
</section>

<section id="services" class="py-5 border-top border-bottom" style="background-color: #FAF6F0 !important;">
    <div class="container-fluid px-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-sogan"><?= $txt['catalog_title']; ?></h2>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-2 justify-content-center">
            <?php
            $query_paket = mysqli_query($koneksi, "SELECT * FROM paket_wedding ORDER BY harga ASC");
            while($p = mysqli_fetch_assoc($query_paket)) { ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 p-1" style="border-top: 4px solid #D4AF37 !important; border-radius: 8px;">
                        <div class="card-body p-2">
                            <h5 class="fw-bold text-sogan mb-1" style="font-size: 0.95rem;"><?= $p['nama_paket']; ?></h5>
                            <h4 class="text-success my-2 fw-bold" style="font-size: 1.1rem;">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></h4>
                            <p class="text-muted mb-2" style="font-size: 0.75rem; text-align: justify;"><?= $p['deskripsi']; ?></p>
                            <hr class="my-2">
                            <strong class="d-block text-sogan mb-1" style="font-size: 0.75rem;"><?= $txt['facility']; ?></strong>
                            <p class="text-secondary mb-0" style="font-size: 0.73rem;"><?= $p['fasilitas']; ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<section id="contact" class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-sogan"><?= $txt['contact_title']; ?></h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="card h-100 p-4 border-0 shadow-sm" style="border: 1px solid #eee;">
                    <h4 class="fw-bold mb-4" style="color: #5C3A21;"><?= $txt['contact_info']; ?></h4>
                    <p><strong><?= $txt['address']; ?></strong><br><span class="text-muted">Rukan Malioboro Blok C No. 012, Yogyakarta.</span></p>
                    <p><strong>WhatsApp:</strong><br><span class="text-muted">+62 857-1042-2330</span></p>
                    <p><strong>Email:</strong><br><span class="text-muted">welcome@prambananheritage.com</span></p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card h-100 p-4 border-0 shadow-sm text-center d-flex flex-column justify-content-center">
                    <h4 class="fw-bold mb-3" style="color: #5C3A21;"><?= $txt['consult_title']; ?></h4>
                    <p class="text-muted"><?= $txt['consult_desc']; ?></p>
                    <a href="https://wa.me/6285710422330" class="btn btn-lg text-white mt-3" style="background-color: #5C3A21; border-radius: 50px;"><?= $txt['consult_btn']; ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer-jawa text-center py-4">
    <div class="container">
        <h5 class="fw-bold text-emas">Prambanan Heritage Wedding Organizer</h5>
        <p class="small opacity-75">Rukan Malioboro Blok C No. 012, Yogyakarta, Indonesia.</p>
        <p class="small opacity-75">&copy; 2026 PT Prambanan Heritage Nusantara. All Rights Reserved.</p>
    </div>
</footer>

<!-- Tambahkan Bootstrap JS (Penting untuk Dropdown Bahasa) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
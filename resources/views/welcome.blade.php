<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Muhammadiyah 07 Jakarta</title>

    <!-- Bootstrap & Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        /* ===============================
           PALET WARNA MUHAMMADIYAH
        =============================== */
        :root {
            --primary-color: #006A4E;   /* Hijau Muhammadiyah */
            --secondary-color: #009B77; /* Hijau pendamping */
            --accent-color: #4CAF50;    /* Hijau muda */
            --bg-soft: #F5F7F6;
            --text-dark: #333333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-dark);
        }

        /* ===============================
           NAVBAR
        =============================== */
        .navbar {
            transition: 0.3s;
            padding: 20px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            color: white !important;
        }

        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            margin-left: 20px;
        }

        .nav-link:hover {
            color: #ffffff !important;
        }

        /* ===============================
           HERO SECTION
        =============================== */
        .hero-section {
            background:
                linear-gradient(
                    rgba(0, 106, 78, 0.85),
                    rgba(0, 106, 78, 0.85)
                ),
                url('https://images.unsplash.com/photo-1541339907198-e0875662f976?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 90vh;
            display: flex;
            align-items: center;
            color: white;
        }

        /* ===============================
           FLOATING INFO CARDS
        =============================== */
        .floating-container {
            margin-top: -100px;
            position: relative;
            z-index: 10;
        }

        .info-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            border: none;
            transition: transform 0.3s;
        }

        .info-card:hover {
            transform: translateY(-10px);
        }

        .icon-box {
            font-size: 40px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        /* ===============================
           SECTION TITLE
        =============================== */
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: var(--primary-color);
            padding-top: 40px;
            position: relative;
        }

        .section-title h2 {
            font-size: 32px;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
            display: block;
            margin: 10px auto 0;
            border-radius: 10px;
        }

        /* ===============================
           FOOTER
        =============================== */
        footer {
            background-color: var(--primary-color);
        }

        .footer-section h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 20px;
            position: relative;
            padding-bottom: 10px;
            display: inline-block;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 2px;
            background-color: var(--accent-color);
        }
    </style>
</head>

<body>

<!-- ===============================
     NAVBAR
=============================== -->
<nav class="navbar navbar-expand-lg position-absolute w-100 z-3">
    <div class="container">
        <a class="navbar-brand" href="#">SMK MUHAMMADIYAH 07</a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="#galeri">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#program">Program</a>
                </li>
                <li class="nav-item ms-3">
                    <a href="{{ route('login') }}"
                       class="btn px-4 py-2 rounded-pill fw-bold"
                       style="background-color: var(--secondary-color); color: white;">
                        Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===============================
     HERO
=============================== -->
<section class="hero-section">
    <div class="container">
        <span class="text-uppercase fw-bold text-light opacity-75">Sekolah Vokasi</span>
        <h1 class="display-4 fw-bold mt-3">SMK MUHAMMADIYAH 07 JAKARTA</h1>
        <p class="lead text-white-50 mt-4">
            Mewujudkan Generasi Unggul, Beriman, Berilmu, dan Berakhlak Mulia
        </p>
    </div>
</section>

<!-- ===============================
     INFO CARDS
=============================== -->
<section class="floating-container mb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card h-100">
                    <div class="icon-box"><i class="fas fa-eye"></i></div>
                    <h4 class="fw-bold text-success">Visi Islami</h4>
                    <p class="text-muted small">
                        Menjadi sekolah unggul yang menghasilkan lulusan beriman dan berakhlak mulia.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card h-100">
                    <div class="icon-box"><i class="fas fa-cogs"></i></div>
                    <h4 class="fw-bold text-success">Skill Vokasi</h4>
                    <p class="text-muted small">
                        Membekali siswa dengan keterampilan sesuai kebutuhan industri modern.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card h-100">
                    <div class="icon-box"><i class="fas fa-handshake"></i></div>
                    <h4 class="fw-bold text-success">Siap Kerja</h4>
                    <p class="text-muted small">
                        Kerjasama industri untuk mencetak lulusan siap kerja dan berdaya saing.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================
     FOOTER
=============================== -->
<footer class="text-white py-5 text-center">
    <div class="container">
        <p class="mb-0">
            © 2025 SMK Muhammadiyah 07 Jakarta · Berkemajuan
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

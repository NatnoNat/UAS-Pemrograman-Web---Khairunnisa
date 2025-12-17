    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Profil Sekolah | SMK Muhammadiyah 07 Jakarta</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

        <style>
            /* Variabel Warna */
            :root {
                --primary-color: #006A4E; /* Biru tua khas Al-Muhajirin */
                --secondary-color: #F2C94C; /* Kuning/Warning untuk aksen */
                --bg-light-primary: #F4FBF7; /* Latar belakang ringan */
            }

            body { 
                font-family: 'Poppins', sans-serif; 
                background-color: white; 
                overflow-x: hidden;
            }
            
            /* === 1. Navbar Styling (Solid) === */
            .navbar { 
                background-color: var(--primary-color) !important; 
                padding: 15px 0; 
                box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            }
            .navbar-brand { font-weight: 700; font-size: 24px; color: white !important; }
            .nav-link { color: rgba(255,255,255,0.8) !important; font-weight: 500; margin-left: 20px; }
            .nav-link:hover { color: white !important; }
            .btn-login-style { background-color: white !important; border-color: white !important; color: var(--primary-color) !important; }

            /* === 2. Section Title Styling === */
            .section-title {
                text-align: center;
                margin-bottom: 50px; /* Jarak lebih luas */
                position: relative;
                color: var(--primary-color);
            }
            .section-title h2 { font-size: 36px; margin-bottom: 10px; font-weight: 700; }
            .section-title::after {
                content: '';
                position: absolute;
                bottom: -10px;
                left: 50%;
                transform: translateX(-50%);
                width: 80px;
                height: 4px; /* Garis lebih tebal */
                background-color: var(--secondary-color);
            }
            
            /* === 3. Card Visi Misi/Keunggulan Styling === */
            .white-card {
                background: white; /* Mengubah background menjadi putih solid */
                border: 1px solid #dee2e6; /* Menambahkan border tipis */
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.05);
                height: 100%;
                transition: box-shadow 0.3s, transform 0.3s;
            }
            .white-card:hover {
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                transform: translateY(-5px);
            }
            .icon-small { font-size: 24px; margin-right: 15px; } /* Ikon lebih besar */
            .program-title { color: var(--primary-color); font-weight: 700; font-size: 22px; margin-bottom: 15px; }


            /* === 4. Program Keahlian Specific Styling (Perbaikan Utama) === */
            .program-keahlian-card {
                background-color: white;
                border-radius: 12px; /* Lebih rounded */
                overflow: hidden;
                box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s;
                height: 100%;
            }
            .program-keahlian-card:hover {
                transform: translateY(-5px);
            }
            .program-image { 
                height: 280px; 
                overflow: hidden; 
            }
            .program-image img { 
                width: 100%; 
                height: 100%; 
                object-fit: cover; 
                transition: transform 0.4s;
            }
            .program-keahlian-card:hover .program-image img {
                transform: scale(1.05);
            }
            .program-content { 
                padding: 25px; 
            }
            .program-content h4 {
                color: var(--primary-color);
                font-weight: 700;
                font-size: 26px; /* Judul lebih besar */
                margin-bottom: 5px;
            }
            .program-content .small-desc {
                font-size: 14px;
                color: #6c757d;
                margin-bottom: 15px;
                font-weight: 500;
            }
            .program-content ul {
                list-style-type: none;
                padding-left: 0;
                margin-top: 20px;
            }
            .program-content ul li {
                margin-bottom: 10px;
                padding-left: 25px; 
                position: relative; 
            }
            .program-content ul li::before {
                content: '\f058'; /* Icon check circle */
                font-family: 'Font Awesome 5 Free';
                font-weight: 900;
                position: absolute;
                left: 0;
                color: var(--secondary-color);
                font-size: 16px;
                top: 2px;
            }
    /* Styling Galeri Kegiatan */
            .galeri-card {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                overflow: hidden;
                height: 100%;
                text-align: center;
            }
            .galeri-img-container {
                width: 100%;
                height: 250px; 
                overflow: hidden;
                border-radius: 10px 10px 0 0;
            }
            .galeri-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover; 
                transition: transform 0.5s ease;
            }
            .galeri-card:hover img {
                transform: scale(1.05);
            }
            .galeri-content {
                padding: 20px;
            }
            .galeri-content h4 {
                color: var(--primary-color);
                font-weight: 600;
                margin-bottom: 0;
            }
            /* === 5. Footer Styling (Dirapikan) === */
            .footer-section h3 {
                color: white;
                margin-bottom: 20px;
                font-size: 22px;
                position: relative;
                padding-bottom: 10px;
                display: inline-block;
            }
            .footer-section h3::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0; /* Rata kiri */
                width: 50px;
                height: 3px;
                background-color: var(--secondary-color);
            }
            .footer-section p {
                text-align: left; /* Rata kiri */
            }
            .footer-section a {
                transition: color 0.3s;
            }
            .footer-section a:hover {
                color: var(--secondary-color) !important;
            }

            /* Override warna primary Bootstrap jadi hijau Muhammadiyah */
            .text-primary {
                color: var(--primary-color) !important;
            }

            .navbar-brand {
                max-width: 75%;
                white-space: nowrap;
            }

            .navbar-brand span {
                font-size: 18px;
                line-height: 1.2;
            }

            /* Responsif HP */
            @media (max-width: 768px) {
                .navbar-brand span {
                    font-size: 14px;
                    white-space: normal;
                }
            }


        </style>
    </head>
    <body>

        <nav class="navbar navbar-expand-lg sticky-top" style="background-color: var(--primary-color);">
            <div class="container">
               <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                    <span class="fw-bold text-uppercase">
                        SMK MUHAMMADIYAH 07 JAKARTA SELATAN
                    </span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="/">Beranda</a> 
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#profil-sekolah">Profil Sekolah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#program-keahlian">Program Keahlian</a>
                        </li>
                        <li class="nav-item ms-3">

                        
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <section id="profil-sekolah" class="py-5 bg-white">
            <div class="container">
                <div class="section-title">
                    <h2 class="text-uppercase">PROFIL SEKOLAH</h2>
                </div>
                
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 text-center">
                        <p class="lead text-muted mx-auto">
                        SMK Muhammadiyah 7 Jakarta adalah sekolah menengah kejuruan yang mendidik dan menyiapkan peserta didiknya agar siap untuk bekerja setelah lulus, melanjutkan pendidikan dan berwirausaha. Untuk mencapai tujuan tersebut, kami membekali peserta didik dengan berbagai macam keterampilan dan kemampuan mulai dari soft skill sampai dengan hard skill, dengan pendidikan karakter Islam yang lebih diutamakan.
                        </p>
                    
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="visi-misi" class="py-5" style="background-color: var(--primary-color);">
            <div class="container">
                <div class="section-title">
                    <h2 class="text-white">VISI MISI</h2>
                </div>
                <div class="row g-4 text-dark">
                    <div class="col-md-6">
                        <div class="white-card">
                            <h4 class="program-title"><i class="fas fa-eye icon-small" style="color: var(--secondary-color);"></i> VISI</h4>
                            <p class="text-secondary">Terwujudnya Sekolah yang Menghasilkan Lulusan yang Santun, Mahir, Kompeten, Mandiri, Amanah, Juara dan Unggul Berlandaskan Iman dan Takwa</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="white-card">
                            <h4 class="program-title"><i class="fas fa-list-ul icon-small" style="color: var(--secondary-color);"></i> MISI</h4>
                            <ul class="list-unstyled text-secondary">
                                <li><i class="fas fa-check-circle me-2 text-success"></i> Meningkatkan kesadaran warga sekolah untuk berbudaya santun, berkarakter Islami dan menjalankan nilai-nilai Muhammadiyah dengan kegiatan pembiasan yang dilakukan Sekolah.</li>
                                <li><i class="fas fa-check-circle me-2 text-success"></i> Meningkatkan kualitas peserta didik agar mahir teknologi dan menguasai bahasa asing dengan memperbanyak kegiatan praktik dan menghadirkan narasumber dari luar yang kompeten.</li>
                                <li><i class="fas fa-check-circle me-2 text-success"></i> Membekali peserta didik dengan keterampilan yang kompeten sesuai dengan kebutuhan dunia kerja dan tuntutan zaman dengan memperbanyak kerjasama dengan berbagai pihak.</li>
                                <li><i class="fas fa-check-circle me-2 text-success"></i> Membekali peserta didik dengan kemampuan wirausaha agar menjadi pribadi mandiri.</li>
                                <li><i class="fas fa-check-circle me-2 text-success"></i> Memperkokoh keimanan dan ketakwaan serta akhlak peserta didik agar menjadi pribadi amanah dengan kegiatan pembiasan yang dilakukan Sekolah berdasarkan nilai-nilai Islam dan Muhammadiyah.</li>
                                <li><i class="fas fa-check-circle me-2 text-success"></i> Menumbuhkan mental, semangat juara dan prestasi peserta didik dalam bidang akademik maupun non akademik dengan memfasilitasi peserta didik pada kegiatan ektrakurikuler dan lomba baik internal maupun ekternal.</li>
                                <li><i class="fas fa-check-circle me-2 text-success"></i> Menyelenggarakan pendidikan dan pelayanan unggul berupa pelayanan yang efektif, efisien dan berkualitas.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="keunggulan" class="py-5 bg-light">
            <div class="container">
                <div class="section-title">
                    <h2>KEUNGGULAN SMK MUHAMMADIYAH 07 JAKARTA</h2>
                </div>
                <div class="row g-4 text-center">
                    <div class="col-md-4">
                        <div class="white-card">
                            <div class="text-center mb-3">
                                <i class="fas fa-laptop-code text-warning" style="font-size: 40px;"></i>
                            </div>
                            <h5 class="fw-bold text-primary">Fasilitas Modern</h5>
                            <p class="text-muted small">Dilengkapi laboratorium komputer, jaringan, dan multimedia yang menunjang pembelajaran berbasis teknologi.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="white-card">
                            <div class="text-center mb-3">
                                <i class="fas fa-handshake text-warning" style="font-size: 40px;"></i>
                            </div>
                            <h5 class="fw-bold text-primary">Kerjasama Industri</h5>
                            <p class="text-muted small">Bermitra dengan berbagai perusahaan IT dan kreatif untuk program magang dan rekrutmen siswa.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="white-card">
                            <div class="text-center mb-3">
                                <i class="fas fa-user-graduate text-warning" style="font-size: 40px;"></i>
                            </div>
                            <h5 class="fw-bold text-primary">Lulusan Kompeten</h5>
                            <p class="text-muted small">Mempersiapkan siswa menjadi tenaga profesional yang siap kerja, kuliah, maupun berwirausaha.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="program-keahlian" class="py-5" style="background-color: var(--bg-light-primary);">
            <div class="container">
                <div class="section-title">
                    <h2 class="text-uppercase">PROGRAM KEAHLIAN / JURUSAN</h2>
                </div>
                <div class="row g-4 justify-content-center">
                
                    <div class="col-lg-6">
                        <div class="program-keahlian-card">
                            <div class="program-image">
                                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Teknik Jaringan Komputer dan Telekomunikasi">
                            </div>
                            <div class="program-content">
                                <h4>TKJ</h4>
                                <p class="small-desc">Teknik Komputer Jaringan</p>
                                <ul>
                                    <li>Membangun dan mengelola infrastruktur jaringan komputer.</li>
                                    <li>Konfigurasi sistem server dan keamanan jaringan.</li>
                                    <li>Menerapkan teknologi telekomunikasi terbaru.</li>
                                    <li>Peluang Karir: Network Engineer, IT Support, Administrator Server.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

            
                    <div class="col-lg-6">
                        <div class="program-keahlian-card">
                            <div class="program-image">
                                <img src="https://i.pinimg.com/736x/63/8b/21/638b21373b54ffe02878acc4cea6a041.jpg" alt="Desain Komunikasi Visual">
                            </div>
                            <div class="program-content">
                                <h4>AK</h4>
                                <p class="small-desc">Akuntasi</p>
                                <ul>
                                    <li>Dasar Akuntasi</li>
                                    <li>Akuntasi dan Keuangan</li>
                                    <li>Bank dan Lembaga Keuangan</li>
                                    <li>Etika Profesi dan K3LH</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="program-keahlian-card">
                            <div class="program-image">
                                <img src="https://i.pinimg.com/736x/2c/95/22/2c95229a7793fbdbfcd106ea9cba0f3e.jpg" alt="Desain Komunikasi Visual">
                            </div>
                            <div class="program-content">
                                <h4>MP</h4>
                                <p class="small-desc">Manajemen Perkantoran</p>
                                <ul>
                                    <li>Dasar Perkantoran</li>
                                    <li>Ekonomi dan Bisnis</li>
                                    <li>Teknologi Perkantoran</li>
                                    <li>Pengelolaan Kearsipan</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    <section id="galeri" class="py-5 bg-light">
            <div class="container">
                <div class="section-title">
                    <h2 style="color: var(--primary-color);">GALERI KEGIATAN</h2>
                </div>
                
                <div class="row justify-content-center g-4">
                    
                    <div class="col-lg-5 col-md-6">
                        <div class="galeri-card">
                            <div class="galeri-img-container">
                                <img src="https://smkm7jaksel.sch.id/images/1200/11646119/IMG_1218.JPG" alt="Kegiatan Futsal">
                            </div>
                            <div class="galeri-content">
                                <h4>Kegiatan Malam Bina</h4>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-5 col-md-6">
                        <div class="galeri-card">
                            <div class="galeri-img-container">
                                <img src="https://smkm7jaksel.sch.id/images/1200/11645993/IMG_7721.JPG" alt="Kegiatan PASKIBRA">
                            </div>
                            <div class="galeri-content">
                                <h4>Kegiatan Camping Bersama</h4>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <footer class="text-white py-5 text-center" id="kontak" style="background-color: var(--primary-color) !important;">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4 text-md-start footer-section">
                        <h3>Kontak Kami</h3>
                        <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Tebet Timur Raya No. 565 Kecamatan Tebet Jakarta Selatan 12820</p>
                        <p><i class="fas fa-phone me-2"></i> (021) 8351275</p>
                        <p><i class="fas fa-envelope me-2"></i> smkmuh7tebet@gmail.com</p>
                    </div>
                    
                

                    
                    </div>
                </div>
                <hr class="mt-4 mb-3">
    
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
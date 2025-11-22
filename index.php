<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>CaRent Karawang</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.1/aos.css">
    <link rel="icon" href="./assets/img/tab.png" type="image/png">
</head>
<style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
    }

    .navbar {
        padding: 10px 20px;
        /* Padding untuk navbar */
        font-family: 'Poppins', sans-serif;
    }

    .nav-link {
        color: #ffffff;
        /* Warna teks */
        transition: color 0.3s, transform 0.3s;
        /* Transisi halus untuk warna dan transformasi */
        text-decoration: none;
        /* Menghilangkan garis bawah */
    }

    .nav-link:hover {
        color: #ffcb47;
        /* Warna teks saat hover - diubah menjadi oren */
        transform: translateY(-3px);
        /* Menggerakkan teks ke atas */
    }

    .dropdown-item {
        color: #343a40;
        /* Warna teks dropdown */
        transition: color 0.3s;
        /* Transisi halus untuk warna */
    }

    .dropdown-item:hover {
        background-color: transparent;
        /* Menghilangkan latar belakang saat hover */
        color: #ffcb47;
        /* Warna teks dropdown saat hover */
        transform: translateY(-2px);
        /* Menggerakkan teks dropdown ke atas */
    }

    .dropdown-menu {
        display: none;
        /* Sembunyikan dropdown secara default */
    }

    .hover-shadow {
        transition: transform 0.2s;
    }

    .hover-shadow:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .animated {
        opacity: 0;
        animation: fadeIn 1s forwards;
        /* Animation for fade in effect */
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(-20px);
            /* Slide in effect */
        }

        100% {
            opacity: 1;
            transform: translateY(0);
            /* Final position */
        }
    }

    .animated-button {
        transition: transform 0.2s, box-shadow 0.2s, background-color 0.2s;
        /* Smooth transition for hover effect */
    }

    .animated-button:hover {
        transform: scale(1.05);
        /* Scale effect on hover */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        /* Shadow effect on hover */
        background-color: rgba(255, 255, 255, 0.8);
        /* Slightly change background color on hover */
    }

    .custom-card {
        border-radius: 15px;
        /* Apply rounded corners to all corners */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        /* Shadow effect */
    }

    .card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
        /* Bayangan lebih besar saat di-hover */
    }

    .hero-caption {
        font-family: 'Poppins', sans-serif;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 203, 71, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    .navbar-toggler {
        border: 1px solid #ffcb47;
    }

    .navbar-toggler:focus {
        outline: none;
        box-shadow: none;
    }

    @media (max-width: 768px) {
        /* Hero Section */
        .hero-caption {
            font-size: 1.2rem !important;
        }
        
        .hero-caption h5.display-4 {
            font-size: 2rem !important;
        }
        
        .hero-caption .lead {
            font-size: 1rem !important;
        }
        
        .hero-caption .btn-group .btn {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }

        /* Section Headers */
        section h2 {
            font-size: 1.8rem !important;
        }

        /* Cards */
        .card {
            margin-bottom: 1rem;
        }
        
        .card-title {
            font-size: 1.2rem !important;
        }
        
        .card-text {
            font-size: 0.9rem;
        }

        /* Services Section */
        #services .card-body {
            padding: 1rem;
        }
        
        #services .fas {
            font-size: 1.5rem !important;
        }

        /* Requirements Section */
        #requirements h4 {
            font-size: 1.3rem;
        }
        
        #requirements ul li {
            font-size: 0.9rem;
        }

        /* Terms Section */
        #terms .btn-link {
            font-size: 1rem;
        }

        /* Footer */
        footer {
            font-size: 0.9rem;
        }
        
        footer h5 {
            font-size: 1.2rem;
        }
        
        .social-links .btn {
            width: 35px;
            height: 35px;
        }
    }

    @media (max-width: 576px) {
        /* Hero Section */
        .hero-caption {
            font-size: 1rem !important;
        }
        
        .hero-caption h5.display-4 {
            font-size: 1.5rem !important;
        }
        
        /* Section Spacing */
        section {
            padding: 2rem 0 !important;
        }
        
        .container {
            padding: 0 15px;
        }
        
        /* Button Sizing */
        .btn-lg {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>
<body>
    
    <!-- Navbar -->
    <head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    </head>
    <nav class="navbar navbar-expand-lg fixed-top" style="background-color: #212529;" data-aos="fade-down">
        <a class="navbar-brand" href="backend/login.php" style="color: #FFFFFF; font-weight: 600">
            <img src="./assets/img/tab.png" alt="Logo" style="height: 30px; margin-right: 10px;">
            CaRent
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#home">Beranda</a> <!-- Menu Beranda ditambahkan -->
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user/tentang_kami.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user/list_kendaraan.php">List Armada</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user/contact.php">Contact</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section" style="position: relative; text-align: left; color: white;" data-aos="fade-up">
        <img src="./assets/img/hero1.jpg" class="d-block w-100" alt="Gambar 1" style="margin-top: 50px;">
        <div class="hero-caption" style="position: absolute; top: 50%; left: 10%; transform: translateY(-50%);">
            
            <div class="container" data-aos="fade-up" data-aos-delay="100" style="font-size: 2rem;">
                <h5 class="display-4 font-weight-bold animated fadeIn" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Sewa Mobil</h5>
                <p style="font-weight: 600; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);"><span class="typed" data-typed-items="Murah?, Berkualitas?, Terpercaya?"></span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
                <p class="lead font-weight-bold animated fadeIn" style="font-family: 'Roboto', sans-serif; color: #ffcb47; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);">Hanya Di CaRent Karawang</p>
            </div>

            <div class="btn-group mt-3">
                <a href="./user/list_kendaraan.php" class="btn btn-light btn-lg mr-2 rounded-pill animated-button" style="border: 2px solid #ffcb47; background-color: #ffcb47; color: white;">Pricelist</a>
                <a href="#requirements" class="btn btn-secondary btn-lg rounded-pill animated-button" style="border: 2px solid #ffcb47; background-color: #ffcb47; color: white;">Persyaratan</a>
            </div>
        </div>
    </div>
 
    <!-- Why Choose Us Section -->
    <section id="why-choose-us" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4" style="color: black; font-weight: 600;" data-aos="fade-up">Mengapa Harus di CaRent Karawang?</h2>
            <div class="row">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); overflow: hidden;">
                        <div class="card-body text-center">
                            <i class="fas fa-car fa-3x mb-3" style="color: #ffcb47;"></i>
                            <h5 class="card-title">Kendaraan Berkualitas</h5>
                            <p class="card-text text-muted">Kami menawarkan berbagai macam kendaraan yang dirawat dengan baik untuk menjamin kenyamanan dan keamanan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); overflow: hidden;">
                        <div class="card-body text-center">
                            <i class="fas fa-dollar-sign fa-3x mb-3" style="color: #ffcb47;"></i>
                            <h5 class="card-title">Harga terjangkau</h5>
                            <p class="card-text text-muted">Harga sewa kami kompetitif, memberi Anda nilai terbaik untuk uang Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); overflow: hidden;">
                        <div class="card-body text-center">
                            <i class="fas fa-thumbs-up fa-3x mb-3" style="color: #ffcb47;"></i>
                            <h5 class="card-title">Layanan Pelanggan yang Sangat Baik</h5>
                            <p class="card-text text-muted">Tim kami berdedikasi untuk memberi Anda layanan dan dukungan terbaik sepanjang pengalaman sewa Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); overflow: hidden;">
                        <div class="card-body text-center">
                            <i class="fas fa-star fa-3x mb-3" style="color: #ffcb47;"></i>
                            <h5 class="card-title">Reputasi Terpercaya</h5>
                            <p class="card-text text-muted">Kami memiliki reputasi yang solid dan banyak pelanggan puas yang kembali menggunakan layanan kami.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rekomendasi Kendaraan -->
   <section id="cars" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4" style="color: black;">Rekomendasi Kendaraan</h2>
            <div class="row">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card mb-4" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); overflow: hidden;">
                       <img src="<?php echo 'https://awsimages.detik.net.id/community/media/visual/2022/03/22/toyota-fortuner.png?w=600&q=90'; ?>" class="card-img-top" alt="Toyota Fortuner" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                        <div class="card-body">
                            <h5 class="card-title">Toyota Fortuner</h5>
                            <p class="card-text" style="margin-top: 50px;">
                                <i class="fas fa-money-bill-wave" style="color: #ffcb47; margin-right: 10px;"></i> : Rp 500.000/hari
                            </p> <!-- Deskripsi mobil -->
                            <p class="card-text"><i class="fas fa-users" style="color: #ffcb47; margin-right: 10px;"></i> : 7 Seats</p> <!-- Jumlah kursi -->
                            <p class="card-text"><i class="fas fa-gas-pump" style="color: #ffcb47; margin-right: 10px;"></i> : Solar</p> <!-- Jenis bahan bakar -->
                            <p class="card-text"><i class="fas fa-cogs" style="color: #ffcb47; margin-right: 10px;"></i> : Automatic & Manual</p> <!-- Manual atau otomatis -->
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card mb-4" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); overflow: hidden;">
                    <img src="<?php echo 'https://kreditkerenbanget.com/imagecache/original/f225H1722320691708XAZGh.webp'; ?>" class="card-img-top" alt="Mitshubishi Pajero" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                        <div class="card-body">
                            <h5 class="card-title">Mitshubishi Pajero</h5>
                            <p class="card-text" style="margin-top: 50px;">
                                <i class="fas fa-money-bill-wave" style="color: #ffcb47; margin-right: 10px;"></i> : Rp 700.000/hari
                            </p> <!-- Deskripsi mobil -->
                            <p class="card-text"><i class="fas fa-users" style="color: #ffcb47; margin-right: 10px;"></i> : 12 Seats</p> <!-- Jumlah kursi -->
                            <p class="card-text"><i class="fas fa-gas-pump" style="color: #ffcb47; margin-right: 10px;"></i> : Solar</p> <!-- Jenis bahan bakar -->
                            <p class="card-text"><i class="fas fa-cogs" style="color: #ffcb47; margin-right: 10px;"></i> : Automatic & Manual</p> <!-- Manual atau otomatis -->
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card mb-4" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); overflow: hidden;">
                    <img src="<?php echo 'https://toyotamobile.id/wp-content/uploads/2023/01/New-Innova-Attitude-Black.webp'; ?>" class="card-img-top" alt="Toyota Innova Reborn" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                        <div class="card-body">
                            <h5 class="card-title">Toyota Innova Reborn</h5>
                            <p class="card-text" style="margin-top: 50px;">
                                <i class="fas fa-money-bill-wave" style="color: #ffcb47; margin-right: 10px;"></i> : Rp 600.000/hari
                            </p> <!-- Deskripsi mobil -->
                            <p class="card-text"><i class="fas fa-users" style="color: #ffcb47; margin-right: 10px;"></i> : 7 Seats</p> <!-- Jumlah kursi -->
                            <p class="card-text"><i class="fas fa-gas-pump" style="color: #ffcb47; margin-right: 10px;"></i> : Solar</p> <!-- Jenis bahan bakar -->
                            <p class="card-text"><i class="fas fa-cogs" style="color: #ffcb47; margin-right: 10px;"></i> : Automatic & Manual</p> <!-- Manual atau otomatis -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="./user/list_kendaraan.php" class="btn btn-light btn-lg mr-2 rounded-pill animated-button" style="border: 2px solid #ffcb47; background-color: #ffcb47; color: black;">Lihat Semua Armada</a>
            </div>
        </div>
    </section>

    <!-- Layanan Kami-->
    <section id="services" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4" style="color: black; font-size: 2.5rem; font-weight: 600;">Layanan Kami</h2>
            <div class="row">
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);">
                        <div class="card-body d-flex align-items-start">
                            <i class="fas fa-car fa-2x" style="color: #ffcb47; margin-right: 15px; align-self: flex-start;"></i>
                            <div>
                                <h5 class="card-title" style="margin-bottom: 0;">Short Term Rental</h5>
                                <p class="card-text text-muted" style="margin-top: 10px;">Opsi persewaan fleksibel untuk jangka waktu pendek untuk memenuhi kebutuhan mendesak Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);">
                        <div class="card-body d-flex align-items-start">
                            <i class="fas fa-calendar-alt fa-2x" style="color: #ffcb47; margin-right: 15px; align-self: flex-start;"></i>
                            <div>
                                <h5 class="card-title" style="margin-bottom: 0;">Long Term Rental</h5>
                                <p class="card-text text-muted" style="margin-top: 10px;">Tarif terjangkau untuk masa sewa yang diperpanjang, cocok untuk perjalanan jauh.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);">
                        <div class="card-body d-flex align-items-start">
                            <i class="fas fa-clock fa-2x" style="color: #ffcb47; margin-right: 15px; align-self: flex-start;"></i>
                            <div>
                                <h5 class="card-title" style="margin-bottom: 0;">Layanan 24 Jam</h5>
                                <p class="card-text text-muted" style="margin-top: 10px;">Siap melayani kebutuhan rental mobil Anda kapanpun selama 24 jam penuh.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="card mb-4 shadow-sm hover-shadow" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);">
                        <div class="card-body d-flex align-items-start">
                            <i class="fas fa-heart fa-2x" style="color: #ffcb47; margin-right: 15px; align-self: flex-start;"></i>
                            <div>
                                <h5 class="card-title" style="margin-bottom: 0;">Wedding Car</h5>
                                <p class="card-text text-muted" style="margin-top: 10px;">Kendaraan elegan untuk hari istimewa Anda, memastikan pengalaman yang tak terlupakan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Persyaratan Section -->
    <section id="requirements" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4" style="color: black; font-size: 3rem; font-weight: 600;">Persyaratan</h2>
            <p class="text-center" style="color: #343a40;">Silakan baca persyaratan di bawah ini sebelum melakukan pemesanan.</p>
            <div class="row">
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <h4 class="text-center mb-3">Syarat Rental Mobil (Perusahaan)</h4>
                    <div class="card mb-4 custom-card" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);">
                        <div class="card-body">
                            <h5 class="card-title">Lepas Kunci Mingguan, Bulanan, Tahunan</h5>
                            <p class="card-text" style="margin-top: 20px;">Syarat menggunakan layanan rental mobil bulanan untuk perusahaan:</p>
                            <ul>
                                <li>Softcopy Akta Perusahaan</li>
                                <li>NIB (Nomor Induk Berusaha)</li>
                                <li>NPWP Perusahaan</li>
                                <li>Domisili Perusahaan</li>
                            </ul>
                            <p class="card-text">Untuk Identitas Penyewa :</p>
                            <ul>
                                <li>KTP Penyewa</li>
                                <li>KTP penjamin dari perusahaan</li>
                                <li>SIM pengguna kendaraan</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <h4 class="text-center mb-3">Syarat Rental Mobil (Perorangan)</h4>
                    <div class="card mb-4 custom-card" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);">
                        <div class="card-body">
                            <h5 class="card-title" style="margin-bottom: 20px;">Lepas Kunci Harian</h5>
                            <p class="card-text">Syarat menggunakan layanan Rental Mobil adalah dengan melengkapi dokumen sebagai berikut:</p>
                            <ul>
                                <li>Mengisi form sewa kendaraan</li>
                                <li>Menyerahkan:</li>
                                <p>
                                    Dokumen Penyewa (fc KTP, fc SIM A & fc KK/Buku Nikah)
                                    Dokumen fc Penjamin (fc KTP)
                                </p>
                                <li>Bersedia disurvei (khusus pelanggan baru)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Section -->
    <section id="payment" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4" style="color: black; font-weight: 600;">Pembayaran</h2>
            <p class="text-center" style="color: #343a40;">Berikut adalah metode pembayaran yang kami terima:</p>
            <div class="row justify-content-center">
                <div class="col-md-3">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body text-center">
                            <i class="fas fa-credit-card" style="color: #ffcb47; font-size: 2rem;"></i>
                            <h5 class="card-title">Kartu Kredit/Debit</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body text-center">
                            <i class="fas fa-money-bill-wave" style="color: #ffcb47; font-size: 2rem;"></i>
                            <h5 class="card-title">Transfer Bank</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body text-center">
                            <i class="fas fa-wallet" style="color: #ffcb47; font-size: 2rem;"></i>
                            <h5 class="card-title">E-Wallet (Dana)</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body text-center">
                            <i class="fas fa-hand-holding-usd" style="color: #ffcb47; font-size: 2rem;"></i>
                            <h5 class="card-title">Pembayaran Tunai</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Syarat dan Ketentuan Section -->
    <section id="terms" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4" style="color: black; font-weight: 600; font-size: 3rem">Syarat dan Ketentuan</h2>
            <div class="accordion" id="termsAccordion" data-aos="fade-up">
                <div class="card" data-aos="fade-up">
                    <div class="card-header" id="headingOne" style="cursor: pointer;" onclick="$('#collapseOne').collapse('toggle');">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" style="font-weight: 600; color: black;">Lepas Kunci</button>
                        </h5>
                    </div>
                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#termsAccordion">
                        <div class="card-body text-muted">Syarat dan ketentuan</div>
                        <ul class="text-muted">
                            <li>Waktu Reservasi minimal (H-1) </li>
                            <li>Durasi paket Layanan rental mobil harian lepas kunci (self drive) yang dapat Anda pilih adalah 12 jam, Fullday (04.00 – 24.00) & 24 jam.</li>
                            <li>Harga Belum termasuk biaya antar & jemput mobil.</li>
                            <li>Anda harus mengembalikan mobil ke pool Karawang Rental Mobil sesuai dengan jam pengembalian yang sudah ditentukan. Jika waktu keterlambatan melebihi batas waktu pengembalian, Anda akan dikenakan biaya tambahan (overtime).</li>
                            <li>Jika Anda tidak bisa mengantarkan mobil tersebut ke pool Karawang Rental Mobil, Anda dapat mengajukan permintaan penjemputan mobil. Kami akan mengambil unit ke tempat yang telah disepakati, dengan tambahan biaya yang ditentukan oleh jarak dari titik penjemputan. Kami akan menginformasikan jumlah biaya tersebut sebelum Anda memutuskan menggunakan layanan penjemputan unit.</li>
                            <li>Harga yang tercantum di website ini tidak berlaku untuk periode High Season & hari raya besar.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingTwo" style="cursor: pointer;" onclick="$('#collapseTwo').collapse('toggle');">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" style="font-weight: 600; color: black;">Pembayaran</button>
                    </h5>
                </div>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#termsAccordion">
                    <div class="card-body text-muted">Kebijakan Pembayaran Sewa Mobil Harian</div>
                    <ul class="text-muted">
                        <li>Pemakaian untuk hari H berlaku sistem pembayaran Full Payment.</li>
                        <li>Pemakaian untuk hari berikutnya (next day) berlaku DP min. 50% dan pelunasan dilakukan saat hari pemakaian.</li>
                    </ul>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingThree" style="cursor: pointer;" onclick="$('#collapseThree').collapse('toggle');">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" style="font-weight: 600; color: black;">Pembatalan</button>
                    </h5>
                </div>
                <div id="collapseThree" class="collapse" aria-labelledby="headingThree data-parent=" #termsAccordion">
                    <div class="card-body text-muted">Kebijakan Pembatalan Sewa Mobil Harian</div>
                    <ul class="text-muted">
                        <li>Pemakaian untuk hari H berlaku sistem pembayaran Full Payment.</li>
                        <li>Pemakaian untuk hari berikutnya (next day) berlaku DP min. 50% dan pelunasan dilakukan saat hari pemakaian.</li>
                    </ul>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingFour" style="cursor: pointer;" onclick="$('#collapseFour').collapse('toggle');">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour" style="font-weight: 600; color: black;">Detail Harga</button>
                    </h5>
                </div>
                <div id="collapseFour" class="collapse" aria-labelledby="headingThree data-parent=" #termsAccordion">
                    <div class="card-body text-muted">Kebijakan Pembatalan Sewa Mobil Harian</div>
                    <ul class="text-muted">
                        <li>Pemakaian untuk hari H berlaku sistem pembayaran Full Payment.</li>
                        <li>Pemakaian untuk hari berikutnya (next day) berlaku DP min. 50% dan pelunasan dilakukan saat hari pemakaian.</li>
                    </ul>
                </div>
            </div>
            <!-- Tambahkan lebih banyak syarat sesuai kebutuhan -->
        </div>
        </div>
    </section>

    <!-- Google Maps Location Section -->
    <section id="location" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4" style="color: black; font-weight: 600;">Our Location</h2>
            <div class="row">
                <div class="col-md-12" data-aos="fade-up">
                    <div class="card mb-4" style="border-radius: 15px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);">
                        <div class="card-body">
                            <div class="embed-responsive" style="position: relative; height: 400px; width: 100%;">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d952.6749145597556!2d107.31798256256054!3d-6.313089349938814!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69775eb9443e45%3A0x90b4a6d3747ac1f6!2sSewa%20Mobil%20Karawang!5e0!3m2!1sid!2sid!4v1732204018162!5m2!1sid!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white" style="background-color: #212529;" data-aos="fade-up">
        <div class="container py-4">
            <div class="row">
                <!-- About Us -->
                <div class="col-12 col-lg-4 mb-4">
                    <h5 class="text-uppercase" style="color: #ffcb47;">Tentang Kami</h5>
                    <p class="mb-2">
                        Kami adalah penyedia layanan sewa kendaraan terbaik dengan berbagai pilihan mobil untuk memenuhi kebutuhan Anda.
                    </p>
                    <button class="btn btn-outline-light btn-sm rounded-pill" type="button" data-toggle="collapse" data-target="#aboutUs">
                        Selengkapnya
                    </button>
                    <div class="collapse mt-2" id="aboutUs">
                        <div class="card card-body bg-light text-dark">
                            Kami berkomitmen untuk memberikan pengalaman terbaik dalam layanan sewa kendaraan dengan harga yang kompetitif.
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-12 col-lg-4 mb-4">
                    <h5 class="text-uppercase" style="color: #ffcb47;">Hubungi Kami</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            <span>+62 123 456 789</span>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            <span>info@sewakendaraan.com</span>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <span>Jl. Contoh No. 123, Jakarta</span>
                        </li>
                    </ul>
                </div>

                <!-- Need Help -->
                <div class="col-12 col-lg-4 mb-4">
                    <h5 class="text-uppercase" style="color: #ffcb47;">Butuh Bantuan?</h5>
                    <p class="mb-3">Kami siap membantu Anda! Hubungi kami di:</p>
                    <a href="mailto:info@sewakendaraan.com" class="text-light text-decoration-none">info@sewakendaraan.com</a>
                    
                    <!-- Social Media Links -->
                    <h5 class="text-uppercase mt-4" style="color: #ffcb47;">Ikuti Kami</h5>
                    <div class="d-flex gap-2 mt-2">
                        <a href="https://facebook.com" class="btn btn-sm rounded-circle" style="background-color: #3b5998; width: 35px; height: 35px;">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                        <a href="https://twitter.com" class="btn btn-sm rounded-circle" style="background-color: #1da1f2; width: 35px; height: 35px;">
                            <i class="fab fa-twitter text-white"></i>
                        </a>
                        <a href="https://instagram.com" class="btn btn-sm rounded-circle" style="background-color: #e1306c; width: 35px; height: 35px;">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="https://wa.me/your_number" class="btn btn-sm rounded-circle" style="background-color: #25D366; width: 35px; height: 35px;">
                            <i class="fab fa-whatsapp text-white"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-0 border-light opacity-25">

        <div class="text-center p-3">
            <small>&copy; 2024 CaRent Karawang. All rights reserved.</small>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/your_number" class="btn btn-success rounded-circle shadow position-fixed" style="bottom: 20px; right: 20px; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; z-index: 1000;">
        <i class="fab fa-whatsapp fs-4"></i>
    </a>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.1/aos.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>
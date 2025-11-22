<?php session_start(); ?>  
<!DOCTYPE html> 
<html lang="en"> 
<head>     
    <meta charset="UTF-8">     
    <meta name="viewport" content="width=device-width, initial-scale=1.0">     
    <title>Contact - CaRent</title>     
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">     
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="icon" href="../assets/img/tab.png" type="image/png"> 
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .header {
            background-color: #fff;
        }
        .contact-card {
            padding: 2rem;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            height: 100%;
            transition: transform 0.3s;
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }
        .icon-box {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #FFC107;
            color: #fff;
            border-radius: 50%;
        }
        .btn-warning {
            background-color: #FFC107 !important;
            border-color: #FFC107 !important;
        }
        .btn-warning:hover {
            opacity: 0.9;
        }
        .form-control:focus {
            border-color: #FFC107;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
        }
        .maps-container {
            border-radius: 10px;
            overflow: hidden;
        }
        @media (max-width: 768px) {
            .contact-card {
                margin-bottom: 1rem;
            }
        }
    </style> 
    <!-- Tambahkan CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tambahkan FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head> 
<body>     
    <?php include '../fungsi/navbar.php'; ?>  

     <!-- Hero Section -->
     <div class="hero-section" style="position: relative; text-align: left; color: white;">
        <img src="../assets/img/hero1.jpg" class="d-block w-100" alt="Gambar 1" style="margin-top: 50px;">
        <div class="hero-caption" style="position: absolute; top: 50%; left: 10%; transform: translateY(-50%);">
            <h5 class="display-4 font-weight-bold animated fadeIn">Hubungi</h5>
            <h5 class="display-4 font-weight-bold animated fadeIn">Kami</h5>
            <p class="lead font-weight-bold animated fadeIn" style="color: #ffcb47;">CaRent Karawang</p>
        </div>
    </div>

    <!-- Header -->     
    <section class="header py-5 mt-5">         
        <div class="container">             
            <div class="row justify-content-center text-center">                 
                <div class="col-md-8">                     
                    <h2 class="fw-bold mb-4">Hubungi Kami</h2>                     
                    <p class="text-secondary">Jika Anda memiliki pertanyaan atau ingin berkolaborasi dengan Kami, silakan hubungi kami melalui kontak di bawah ini.</p>                 
                </div>             
            </div>         
        </div>     
    </section>  

    <!-- Contact Info -->     
    <section class="py-5">         
        <div class="container">             
            <div class="row g-4">                 
                <div class="col-md-4">                     
                    <div class="contact-card">                         
                        <div class="icon-box mb-3">                             
                            <i data-feather="map-pin"></i>                         
                        </div>                         
                        <h5 class="fw-bold mb-2">Alamat</h5>                         
                        <p class="text-secondary mb-0">Jl. Wirasaba no. 7, perempatan lampu merah Jl. Johar Tim. No.002, RT.001, Karawang, Jawa Barat 41314</p>                     
                    </div>                 
                </div>                 
                <div class="col-md-4">                     
                    <div class="contact-card">                         
                        <div class="icon-box mb-3">                             
                            <i data-feather="mail"></i>                         
                        </div>                         
                        <h5 class="fw-bold mb-2">Email</h5>                         
                        <p class="text-secondary mb-0">Rentalmobilkarawang@gmail.com</p>                     
                    </div>                 
                </div>                 
                <div class="col-md-4">                     
                    <div class="contact-card">                         
                        <div class="icon-box mb-3">                             
                            <i data-feather="phone"></i>                         
                        </div>                         
                        <h5 class="fw-bold mb-2">Telepon</h5>                         
                        <p class="text-secondary mb-0">+62 838 2342 4532</p>                     
                    </div>                 
                </div>             
            </div>         
        </div>     
    </section>  

    <!-- Maps -->                  
                <div class="col-md-6">                     
                    <div class="card border-0 shadow-sm h-100">                         
                        <div class="card-body p-4">                             
                            <h4 class="fw-bold mb-4">Lokasi Kami</h4>                             
                            <div class="maps-container">                                 
                                <iframe                                     
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d952.6749145597556!2d107.31798256256054!3d-6.313089349938814!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69775eb9443e45%3A0x90b4a6d3747ac1f6!2sSewa%20Mobil%20Karawang!5e0!3m2!1sid!2sid!4v1732204018162!5m2!1sid!2sid"                                      width="100%"                                      height="400"                                      style="border:0;"                                      allowfullscreen=""                                      loading="lazy">                                 </iframe>                             
                            </div>                         
                        </div>                     
                    </div>                 
                </div>             
            </div>         
        </div>     
    </section>
    
    <!-- Footer -->
    <footer class="text-white" style="position: relative; bottom: 0; width: 100%; background-color: #212529;" data-aos="fade-up">
        <div class="container p-4">
            <div class="row">
                <div class="col-lg-4 col-md-12 mb-4 text-left" data-aos="fade-up">
                    <h5 class="text-uppercase" style="color: #ffcb47; margin-bottom: 1rem;">Tentang Kami</h5>
                    <p>
                        Kami adalah penyedia layanan sewa kendaraan terbaik dengan berbagai pilihan mobil untuk memenuhi kebutuhan Anda.
                    </p>
                    <button class="btn btn-outline-light rounded-pill" data-toggle="collapse" data-target="#aboutUs" aria-expanded="false" aria-controls="aboutUs">
                        Selengkapnya
                    </button>
                    <div class="collapse" id="aboutUs">
                        <div class="card card-body bg-light text-dark mt-2">
                            Kami berkomitmen untuk memberikan pengalaman terbaik dalam layanan sewa kendaraan dengan harga yang kompetitif.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 text-left" data-aos="fade-up">
                    <h5 class="text-uppercase" style="color: #ffcb47; margin-bottom: 1rem;">Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li style="display: flex; align-items: center;">
                            <i class="fas fa-phone" style="margin-right: 8px;"></i> +62 123 456 789
                        </li>
                        <li style="display: flex; align-items: center;">
                            <i class="fas fa-envelope" style="margin-right: 8px;"></i> info@sewakendaraan.com
                        </li>
                        <li style="display: flex; align-items: center;">
                            <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i> Jl. Contoh No. 123, Jakarta
                        </li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 text-left" data-aos="fade-up">
                    <h5 class="text-uppercase" style="color: #ffcb47; margin-bottom: 1rem;">Butuh Bantuan?</h5>
                    <p class="mb-0">Kami siap membantu Anda! Hubungi kami di <a href="mailto:info@sewakendaraan.com" class="text-light">info@sewakendaraan.com</a></p>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 text-left" data-aos="fade-up">
                    <h5 class="text-uppercase" style="color: #ffcb47; margin-bottom: 1rem;">Ikuti Kami</h5>
                    <ul class="list-unstyled d-flex social-links">
                        <li class="me-3">
                            <a href="https://facebook.com" class="btn rounded-circle" style="background-color: #3b5998; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; transition: transform 0.2s;">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
                        <li class="me-3">
                            <a href="https://twitter.com" class="btn rounded-circle" style="background-color: #1da1f2; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; transition: transform 0.2s;">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </li>
                        <li class="me-3">
                            <a href="https://instagram.com" class="btn rounded-circle" style="background-color: #e1306c; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; transition: transform 0.2s;">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/your_number" class="btn rounded-circle" style="background-color: #25D366; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; transition: transform 0.2s;">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <hr class="my-2" style="border-color: white; width: 80%; margin: 0 auto;">

        <div class="text-center p-3">
            <p class="mb-0">&copy; 2024 CaRent Karawang. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- Perbaikan urutan loading script Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/script.js"></script> 
    <script>
        feather.replace();
        
        // Event listener untuk navbar toggler
        document.addEventListener('DOMContentLoaded', function() {
            const navbarToggler = document.querySelector('.navbar-toggler');
            const navbarCollapse = document.querySelector('.navbar-collapse');
            
            navbarToggler.addEventListener('click', function() {
                navbarCollapse.classList.toggle('show');
            });
        });
    </script>
</body> 
</html>

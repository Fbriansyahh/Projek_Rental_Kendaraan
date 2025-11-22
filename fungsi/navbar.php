<head>
    <meta charset="UTF-8">
    <title> </title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        background-color: #212529 !important;
        padding: 10px 20px;
        font-family: 'Poppins', sans-serif;
    }

    .navbar-dark .navbar-nav .nav-link {
        color: #ffffff !important;
        transition: color 0.3s;
    }

    .navbar-dark .navbar-nav .nav-link:hover {
        color: #ffcb47 !important;
    }

    .navbar-dark .navbar-toggler {
        border-color: #ffcb47 !important;
    }

    .navbar-dark .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 203, 71, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    .navbar-dark .navbar-toggler:hover {
        background-color: rgba(255, 203, 71, 0.1) !important;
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
</style>
<body>
    
    <!-- Navbar -->
    <head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    </head>
    <nav class="navbar navbar-expand-lg fixed-top" style="background-color: #212529; width: 100%; padding-left: 0; padding-right: 0;" data-aos="fade-down">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#" style="color: #FFFFFF; font-weight: 600">
                <img src="../assets/img/tab.png" alt="Logo" style="height: 30px; margin-right: 10px;">
                CaRent
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../user/tentang_kami.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../user/list_kendaraan.php">List Armada</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../user/contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Pastikan script Bootstrap dimuat dengan benar -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
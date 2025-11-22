<?php
// Move database connection and queries here
include '../fungsi/db.php';

$database = new Database();
$pdo = $database->getPdo();
$vehicle = false;

try {
    $stmt = $pdo->query("SELECT * FROM kendaraan");
    $kendaraan = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_GET['id'])) {   
        $stmt = $pdo->prepare("SELECT * FROM kendaraan WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $vehicle = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$vehicle) {
            echo "<p>Kendaraan tidak ditemukan.</p>";
            exit;
        }
    }
} catch (PDOException $e) {
    die("Error database: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>List Kendaraan - CaRent</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" href="../assets/img/tab.png" type="image/png">
</head>

<body>

    <!-- Navbar -->
    <?php include '../fungsi/navbar.php'; ?>

    <!-- Hero Section -->
    <div class="hero-section" style="position: relative; text-align: left; color: white;">
    <img src="../assets/img/hero1.jpg" class="d-block w-100" alt="Gambar 1" style="margin-top: 50px;">
    <div class="hero-caption" style="position: absolute; top: 50%; left: 10%; transform: translateY(-50%);">
        <h5 class="display-4 font-weight-bold animated fadeIn" style="text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.6);">List</h5>
        <h5 class="display-4 font-weight-bold animated fadeIn" style="text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.6);">Kendaraan</h5>
        <p class="lead font-weight-bold animated fadeIn" style="color: #ffcb47; text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.6);">CaRent Karawang</p>
    </div>
</div>


    <?php if (!$vehicle): ?>
        <!-- List Kendaraan -->
        <div class="container" style="margin-top: 100px;">
            <h2 class="text-center mb-4" style="color: black; font-weight: 600;">List Kendaraan Kami</h2>
            <div class="row" style="margin-top: 30px;">
                <?php foreach ($kendaraan as $row): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
                        <img src="<?php echo !empty($row['foto']) ? '../uploads/' . $row['foto'] : '../assets/img/default.jpg'; ?>" class="card-img-top" alt="<?php echo $row['merk']; ?>" style="border-radius: 15px 15px 0 0;">

                            <div class="card-body">
                                <h5 class="card-title"><?php echo $row['merk'] . ' ' . $row['nama']; ?></h5>
                                <p class="card-text" style="margin-top:30px;">
                                    <i class="fas fa-money-bill-wave" style="color: #ffcb47"></i> Price : <?php echo $row['harga']; ?>
                                </p>
                                <p class="card-text"><i class="fas fa-cogs" style="color: #ffcb47"></i> : <?php echo $row['transmisi']; ?></p>
                                <p class="card-text"><i class="fas fa-users" style="color: #ffcb47"></i> : Seats <?php echo $row['jumlah_kursi']; ?></p>
                                <p class="card-text"><i class="fas fa-gas-pump" style="color: #ffcb47"></i> : <?php echo $row['bahan_bakar']; ?></p>
                                <p class="card-text"><i class="fas fa-car" style="color: #ffcb47"></i> : Stok <?php echo $row['stok']; ?></p>
                                <div class="text-center" style="margin-top: 60px;">
                                    <a href="./booking_form.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"
                                       style="border-radius: 20px; background-color: #ffcb47; color: black; border: 2px solid #ffcb47; transition: background-color 0.3s, transform 0.3s;"
                                       onmouseover="this.style.backgroundColor='#e0a800'; this.style.transform='scale(1.05)';"
                                       onmouseout="this.style.backgroundColor='#ffcb47'; this.style.transform='scale(1)';">
                                        Booking
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Form Booking -->
        <div class="container" style="margin-top: 100px;">
            <h2 class="text-center mb-4" style="color: black; font-weight: 600;">Form Booking Kendaraan</h2>
            <form action="process_booking.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Anda memilih kendaraan:</label>
                    <p><strong><?php echo $vehicle['merk'] . ' ' . $vehicle['nama']; ?></strong></p>
                    <p>Harga: Rp<?php echo number_format($vehicle['harga'], 2); ?></p>
                    <input type="hidden" name="vehicle_id" value="<?php echo $vehicle_id; ?>">
                </div>
                <div class="form-group">
                    <label for="name">Nama Anda:</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="domisili">Domisili:</label>
                    <input type="text" name="domisili" id="domisili" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_sewa">Tanggal Sewa:</label>
                    <input type="date" name="tanggal_sewa" id="tanggal_sewa" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_pengembalian">Tanggal Pengembalian:</label>
                    <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="nomor_hp">Nomor HP:</label>
                    <input type="text" name="nomor_hp" id="nomor_hp" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="bukti_pembayaran">Unggah Bukti Pembayaran:</label>
                    <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Booking Sekarang</button>
            </form>
        </div>
    <?php endif; ?>

    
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

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <a href="https://wa.me/your_number" class="btn btn-success rounded-circle shadow" style="position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; transition: transform 0.2s; z-index: 1000;" data-toggle="tooltip" data-placement="left" title="Chat with us!">
        <i class="fab fa-whatsapp" style="font-size: 35px;"></i>
    </a>
</body>
</html>

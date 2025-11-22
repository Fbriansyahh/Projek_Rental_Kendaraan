<?php
// Class Kendaraan
include '../fungsi/db.php';

$database = new Database();
$pdo = $database->getPdo();

class Kendaraan {
    protected $merk;
    protected $nama;
    protected $harga;
    protected $transmisi;
    protected $jumlah_kursi;
    protected $bahan_bakar;
    protected $stok;

    public function __construct($merk, $nama, $harga, $transmisi, $jumlah_kursi, $bahan_bakar, $stok) {
        $this->merk = $merk;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->transmisi = $transmisi;
        $this->jumlah_kursi = $jumlah_kursi;
        $this->bahan_bakar = $bahan_bakar;
        $this->stok = $stok;
    }

    public function saveToDatabase($pdo, $foto = null) {
        try {
            $query = "INSERT INTO kendaraan (nama, merk, harga, transmisi, 
                     jumlah_kursi, bahan_bakar, foto, stok) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                $this->nama,
                $this->merk,
                $this->harga,
                $this->transmisi,
                $this->jumlah_kursi,
                $this->bahan_bakar,
                $foto,
                $this->stok
            ]);
            
            return true;
        } catch (PDOException $e) {
            error_log("Error saving kendaraan: " . $e->getMessage());
            return false;
        }
    }
}

// Proses tambah kendaraan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $pdo = $database->getPdo();
    
    try {
        $pdo->beginTransaction();
        
        // Inisialisasi variabel foto_filename
        $foto_filename = null;
        
        // Proses upload file jika ada
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            // Validasi tipe file
            if (in_array(strtolower($filetype), $allowed)) {
                // Buat nama file unik
                $foto_filename = time() . '_' . $filename;
                
                // Pindahkan file
                if (move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $foto_filename)) {
                    // File berhasil diupload
                } else {
                    throw new Exception("Gagal mengupload file");
                }
            } else {
                throw new Exception("Tipe file tidak diizinkan");
            }
        }

        $kendaraan = new Kendaraan(
            $_POST['merk'],
            $_POST['nama'],
            $_POST['harga'],
            $_POST['transmisi'],
            $_POST['jumlah_kursi'],
            $_POST['bahan_bakar'],
            $_POST['stok']
        );

        if ($kendaraan->saveToDatabase($pdo, $foto_filename)) {
            $pdo->commit();
            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Kendaraan berhasil ditambahkan!',
                    icon: 'success'
                }).then((result) => {
                    window.location.href = 'manajemen_kendaraan.php';
                });
            </script>";
        } else {
            throw new Exception("Gagal menyimpan data kendaraan");
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>
            Swal.fire({
                title: 'Error!',
                text: 'Error: " . addslashes($e->getMessage()) . "',
                icon: 'error'
            });
        </script>";
    }
}

// Query untuk menampilkan daftar kendaraan
try {
    $sql = "SELECT * FROM kendaraan";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: Gagal mengambil data kendaraan. " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kendaraan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="icon" href="../assets/img/tab.png" type="image/png">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #2ecc71;
            --text-light: #ecf0f1;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Modern Sidebar Styling */
        .sidebar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--text-light);
            min-height: 100vh;
            padding: 20px;
            position: fixed;
            width: 280px;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar .profile-section {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .profile-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid var(--accent-color);
            padding: 3px;
            transition: transform 0.3s ease;
        }

        .sidebar .profile-image:hover {
            transform: scale(1.05);
        }

        /* Modern Navigation Links */
        .list-group-item {
            background: transparent;
            border: none;
            border-radius: 10px !important;
            margin-bottom: 5px;
            color: var(--text-light) !important;
            transition: all 0.3s ease;
        }

        .list-group-item:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            transform: translateX(10px);
            color: var(--accent-color) !important;
        }

        .list-group-item i {
            margin-right: 12px;
            width: 20px;
        }

        /* Main Content Area */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            background-color: #f8f9fa;
        }

        /* Modern Form Styling */
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .form-group label {
            font-weight: 500;
            color: var(--secondary-color);
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e1e1e1;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-success {
            background-color: var(--success-color);
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        /* Custom File Input */
        .custom-file-input {
            cursor: pointer;
        }

        .custom-file-label {
            border-radius: 8px;
            padding: 12px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }

        /* Add these new styles to your existing CSS */
        .content-wrapper {
            padding: 20px;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e3e3e3;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
        }

        .breadcrumb-item a {
            color: var(--accent-color);
        }

        .modern-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--secondary-color);
            font-weight: 500;
        }

        .form-group label i {
            margin-right: 8px;
            color: var(--accent-color);
        }

        .form-control {
            height: auto;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border: 2px solid #eee;
            padding: 0 15px;
        }

        .custom-select {
            height: auto;
            padding: 12px 15px;
        }

        .custom-file-label {
            padding: 12px 15px;
            height: auto;
        }

        .custom-file-label::after {
            height: auto;
            padding: 12px 15px;
        }

        .form-actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            text-align: right;
        }

        .form-actions .btn {
            margin-left: 10px;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-actions .btn i {
            margin-right: 8px;
        }

        .btn-success {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            border: none;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        .btn-secondary {
            background: #95a5a6;
            border: none;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        /* Hover effects for inputs */
        .form-control:hover {
            border-color: #ddd;
        }

        /* Custom animation for form submission */
        @keyframes submitPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .btn-success:active {
            animation: submitPulse 0.3s ease;
        }
    </style>
</head>
<body>

 <!-- Main Content -->
 <div class="container-fluid" style="margin-top: 0;">
        <div class="row">
            <!-- Sidebar -->
                <div class="sidebar">
                    <div class="profile-section">
                        <img src="../assets/img/tab.png" alt="Profile" class="profile-image">
                        <h5 class="mt-3 mb-2">Admin Dashboard</h5>
                        <p class="text-muted small">Sistem Manajemen Rental</p>
                    </div>
                    <div class="list-group">
                        <a href="dashboard.php" class="list-group-item list-group-item-action animated-button" style="background-color: transparent; border: none; color: white;">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="tambah_kendaraan.php" class="list-group-item list-group-item-action animated-button" style="background-color: transparent; border: none; color: white;">
                            <i class="fas fa-plus"></i> Tambah Kendaraan
                        </a>
                        <a href="manajemen_kendaraan.php" class="list-group-item list-group-item-action animated-button" style="background-color: transparent; border: none; color: white;">
                            <i class="fas fa-car"></i> Daftar Kendaraan
                        </a>
                        <a href="manajemen_booking.php" class="list-group-item list-group-item-action animated-button" style="background-color: transparent; border: none; color: white;">
                            <i class="fas fa-book"></i> Daftar Booking
                        </a>
                        <a href="manajemen_pelanggan.php" class="list-group-item list-group-item-action animated-button" style="background-color: transparent; border: none; color: white;">
                            <i class="fas fa-users"></i> Daftar Pelanggan
                        </a>
                        <a href="manajemen_pembayaran.php" class="list-group-item list-group-item-action animated-button" style="background-color: transparent; border: none; color: white;">
                            <i class="fas fa-money-bill"></i> Daftar Pembayaran
                        </a>
                        <a href="../backend/logout.php" class="list-group-item list-group-item-action animated-button" style="background-color: transparent; border: none; color: white;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>

                <div class="col-md-9 main-content">
                    <div class="content-wrapper">
                        <div class="page-header">
                            <h1 class="page-title">Tambah Kendaraan</h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Tambah Kendaraan</li>
                                </ol>
                            </nav>
                        </div>

                        <div class="form-container">
                            <form method="POST" enctype="multipart/form-data" class="modern-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="merk"><i class="fas fa-trademark"></i> Merk Kendaraan</label>
                                            <input type="text" name="merk" class="form-control" placeholder="Contoh: Toyota" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nama"><i class="fas fa-car"></i> Nama Kendaraan</label>
                                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Avanza" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="harga"><i class="fas fa-tag"></i> Harga Sewa</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" name="harga" class="form-control" placeholder="Contoh: 300000" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">/hari</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="transmisi"><i class="fas fa-cog"></i> Jenis Transmisi</label>
                                            <select name="transmisi" class="form-control custom-select" required>
                                                <option value="" disabled selected>Pilih Jenis Transmisi</option>
                                                <option value="Manual">Manual</option>
                                                <option value="Automatic">Automatic</option>
                                                <option value="Automatic & Manual">Automatic & Manual</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="jumlah_kursi"><i class="fas fa-chair"></i> Jumlah Kursi</label>
                                            <input type="number" name="jumlah_kursi" class="form-control" placeholder="Contoh: 7" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="bahan_bakar"><i class="fas fa-gas-pump"></i> Jenis Bahan Bakar</label>
                                            <input type="text" name="bahan_bakar" class="form-control" placeholder="Contoh: Bensin" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="stok"><i class="fas fa-warehouse"></i> Jumlah Stok</label>
                                            <input type="number" name="stok" class="form-control" placeholder="Contoh: 5" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="foto"><i class="fas fa-image"></i> Foto Kendaraan</label>
                                            <div class="custom-file">
                                                <input type="file" name="foto" class="custom-file-input" id="customFile">
                                                <label class="custom-file-label" for="customFile">Pilih file...</label>
                                            </div>
                                            <small class="form-text text-muted">Format yang didukung: JPG, JPEG, PNG, GIF</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-plus-circle"></i> Tambah Kendaraan
                                    </button>
                                    <button type="reset" class="btn btn-secondary btn-lg">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
    // Add this JavaScript for custom file input
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = e.target.files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
    </script>
</body>
</html>
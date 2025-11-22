<?php
include '../fungsi/db.php';

$database = new Database();
$pdo = $database->getPdo();

try {
    // Query untuk mengambil data kendaraan
    $stmt = $pdo->query("SELECT * FROM kendaraan");
    $result_kendaraan = $stmt;
    
    // Proses update kendaraan
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
        $pdo->beginTransaction();
        
        try {
            $stmt = $pdo->prepare("UPDATE kendaraan SET 
                merk = ?, nama = ?, harga = ?, 
                transmisi = ?, jumlah_kursi = ?, 
                bahan_bakar = ?, stok = ?, stok_awal = ?, foto = ? 
                WHERE id = ?");
                
            $stmt->execute([
                $_POST['merk'],
                $_POST['nama'],
                $_POST['harga'],
                $_POST['transmisi'],
                $_POST['jumlah_kursi'],
                $_POST['bahan_bakar'],
                $_POST['stok'],
                $_POST['stok'], // Set stok_awal sama dengan stok
                $new_filename,
                $_POST['id']
            ]);
            
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // Proses Delete Kendaraan
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        
        try {
            $pdo->beginTransaction();
            
            // Matikan foreign key checks
            $pdo->query("SET FOREIGN_KEY_CHECKS = 0");
            
            // Hapus data dari tabel-tabel terkait
            $stmt = $pdo->prepare("DELETE FROM status_pengembalian WHERE booking_id IN (SELECT id FROM booking WHERE mobil_id = ?)");
            $stmt->execute([$id]);
            
            $stmt = $pdo->prepare("DELETE FROM booking WHERE mobil_id = ?");
            $stmt->execute([$id]);
            
            $stmt = $pdo->prepare("DELETE FROM kendaraan WHERE id = ?");
            $stmt->execute([$id]);
            
            // Aktifkan kembali foreign key checks
            $pdo->query("SET FOREIGN_KEY_CHECKS = 1");
            
            $pdo->commit();
            header("Location: manajemen_kendaraan.php?status=success");
            exit;
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            header("Location: manajemen_kendaraan.php?status=error");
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
    <title>Admin - Sewa Kendaraan</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        /* Navigation Links */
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

        /* Vehicle Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .card-text {
            color: #666;
            margin-bottom: 0.5rem;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #000;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-success {
            background-color: var(--success-color);
            border: none;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            opacity: 0.9;
        }

        /* Update Form */
        #updateForm {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 500;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e1e1e1;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .custom-file-input {
            cursor: pointer;
        }

        .custom-file-label {
            border-radius: 8px;
            padding: 0.75rem;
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

            .card-img-top {
                height: 150px;
            }
        }

        /* Animation for new elements */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            animation: fadeIn 0.5s ease-out;
        }

        /* Sweet Alert Customization */
        .swal2-popup {
            border-radius: 15px;
            padding: 2rem;
        }

        .swal2-title {
            color: var(--primary-color);
        }

        .swal2-confirm {
            background-color: var(--success-color) !important;
        }

        .swal2-cancel {
            background-color: #dc3545 !important;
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

            <div class="col-md-9 main-content" style="margin-top: 10px;">
                <div class="container" style="margin-top: 30px;">
                    <h2>Daftar Kendaraan</h2>
                    <div class="row">
                        <?php while ($row = $result_kendaraan->fetch(PDO::FETCH_ASSOC)): ?>
                            <div class="col-md-4">
                                <div class="card mb-4">
                                    <?php if (!empty($row['foto']) && file_exists("../uploads/" . $row['foto'])): ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($row['foto']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['merk'] . ' ' . $row['nama']); ?>" style="height: 200px; object-fit: cover;">
                                    <?php else: ?>
                                        <img src="../assets/img/no-image.jpg" class="card-img-top" alt="No Image Available" style="height: 200px; object-fit: cover;">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $row['merk'] . ' ' . $row['nama']; ?></h5>
                                        <p class="card-text">Harga Sewa: <?php echo $row['harga']; ?></p>
                                        <p class="card-text">Transmisi: <?php echo $row['transmisi']; ?></p>
                                        <p class="card-text">Jumlah Kursi: <?php echo $row['jumlah_kursi']; ?></p>
                                        <p class="card-text">Bahan Bakar: <?php echo $row['bahan_bakar']; ?></p>
                                        <p class="card-text">Stok Mobil: <?php echo $row['stok']; ?></p>
                                        <button class="btn btn-warning" onclick="document.getElementById('updateForm<?php echo $row['id']; ?>').style.display='block'">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="manajemen_kendaraan.php?delete=<?php echo $row['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus kendaraan ini?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Form untuk update kendaraan -->
                                <div id="updateForm<?php echo $row['id']; ?>" style="display:none; margin-top: 20px; margin-bottom: 20px;">
                                    <form method="POST" class="bg-white p-3 rounded shadow" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="merk">Merk</label>
                                            <input type="text" name="merk" class="form-control" value="<?php echo $row['merk']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nama">Nama</label>
                                            <input type="text" name="nama" class="form-control" value="<?php echo $row['nama']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="harga">Harga</label>
                                            <input type="number" name="harga" class="form-control" value="<?php echo $row['harga']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="transmisi">Transmisi</label>
                                            <select name="transmisi" class="form-control" required>
                                                <option value="manual" <?php echo ($row['transmisi'] == 'manual') ? 'selected' : ''; ?>>Manual</option>
                                                <option value="automatic" <?php echo ($row['transmisi'] == 'automatic') ? 'selected' : ''; ?>>Automatic</option>
                                                <option value="automatic & Manual" <?php echo ($row['transmisi'] == 'automatic & Manual') ? 'selected' : ''; ?>>Automatic & Manual</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="bahan_bakar">Bahan Bakar</label>
                                            <input type="text" name="bahan_bakar" class="form-control" value="<?php echo $row['bahan_bakar']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="jumlah_kursi">Jumlah Kursi</label>
                                            <input type="number" name="jumlah_kursi" class="form-control" value="<?php echo $row['jumlah_kursi']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="stok">Stok Mobil</label>
                                            <input type="number" name="stok" class="form-control" value="<?php echo $row['stok']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="gambar">Foto Kendaraan</label>
                                            <input type="file" name="gambar" class="form-control-file" accept="image/*">
                                            <?php if (!empty($row['foto'])): ?>
                                                <small class="form-text text-muted">Foto saat ini: <?php echo $row['foto']; ?></small>
                                                <img src="../uploads/<?php echo $row['foto']; ?>" alt="Current Image" style="max-width: 200px; margin-top: 10px;">
                                            <?php endif; ?>
                                        </div>
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="action" value="update">
                                        <button type="submit" class="btn btn-success" style="margin-right: 10px;">Update Kendaraan</button>
                                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('updateForm<?php echo $row['id']; ?>').style.display='none'">Batal</button>
                                    </form>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
            </div>
        </div>
    </div>

    <script>
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data kendaraan akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'manajemen_kendaraan.php?delete=' + id;
            }
        });
        return false;
    }
    </script>

    <?php 
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'success') {
            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Kendaraan berhasil dihapus',
                    icon: 'success'
                });
            </script>";
        } else if ($_GET['status'] == 'error') {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Kendaraan gagal dihapus',
                    icon: 'error'
                });
            </script>";
        }
    }
    ?>
</body>

</html>
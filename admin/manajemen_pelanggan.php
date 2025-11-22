<?php
require_once "../fungsi/db.php";

// Initialize database connection
$database = new Database();
$pdo = $database->getPdo();

try {
    // Handle Delete
    if (isset($_GET['delete'])) {
        $id = (int)$_GET['delete'];
        
        // Cek booking aktif dengan PDO
        $stmt = $pdo->prepare("SELECT id FROM booking WHERE pelanggan_id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo "<script>alert('Pelanggan tidak dapat dihapus karena memiliki booking aktif!');</script>";
        } else {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("DELETE FROM pelanggan WHERE id = ?");
                $stmt->execute([$id]);
                $pdo->commit();
                echo "<script>alert('Data berhasil dihapus!');</script>";
            } catch (PDOException $e) {
                $pdo->rollBack();
                throw $e;
            }
        }
    }

    // Query statistik
    $query_stats = "SELECT 
        COUNT(DISTINCT p.id) as total_pelanggan,
        COUNT(b.id) as total_bookings,
        SUM(CASE WHEN b.status_pengembalian = 'Sudah Dikembalikan' THEN 1 ELSE 0 END) as successful_bookings
    FROM pelanggan p
    LEFT JOIN booking b ON p.id = b.pelanggan_id";
    
    $stats = $pdo->query($query_stats)->fetch(PDO::FETCH_ASSOC);

    // Query data pelanggan
    $stmt = $pdo->query("SELECT p.*, 
        b.status_pengambilan,
        b.status_pengembalian,
        b.id as booking_id
        FROM pelanggan p
        LEFT JOIN (
            SELECT pelanggan_id, status_pengambilan, status_pengembalian, id,
                   ROW_NUMBER() OVER (PARTITION BY pelanggan_id ORDER BY id DESC) as rn
            FROM booking
        ) b ON p.id = b.pelanggan_id AND b.rn = 1");
    
    $pelanggan = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error database: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pelanggan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #343a40;
            color: white;
            min-height: 100vh;
            padding: 20px;
            position: fixed;
            width: 250px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #2b354f;
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .table img {
            border-radius: 5px;
            transition: transform 0.3s ease;
        }
        .table img:hover {
            transform: scale(2.5);
            cursor: pointer;
        }
        .btn-action {
            padding: 5px 10px;
            margin: 2px;
            border-radius: 5px;
        }
        .customer-stats {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .stat-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin: 5px;
            color: white;
        }
        .bg-gradient-primary {
            background: linear-gradient(45deg, #4e73df, #224abe);
        }
        .bg-gradient-success {
            background: linear-gradient(45deg, #1cc88a, #13855c);
        }
        .bg-gradient-info {
            background: linear-gradient(45deg, #36b9cc, #258391);
        }
        .badge {
            padding: 8px 12px;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 20px;
        }
        .bg-warning {
            background-color: #ffd86f !important;
            color: #000;
        }
        .bg-info {
            background-color: #64b5f6 !important;
            color: white;
        }
        .bg-success {
            background-color: #42b883 !important;
            color: white;
        }
        .bg-danger {
            background-color: #ff5252 !important;
            color: white;
        }
        .bg-secondary {
            background-color: #6c757d !important;
            color: white;
        }
        .animated-button {
            transition: all 0.3s ease;
        }
        .animated-button:hover {
            transform: translateX(10px);
            background-color: rgba(255, 255, 255, 0.1) !important;
        }
        /* Modern Sidebar Styling */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #2ecc71;
            --text-light: #ecf0f1;
        }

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
    </style>
</head>
<body>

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

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid">
        <!-- Statistics Cards -->
        <div class="row customer-stats">
            <div class="col-md-4">
                <div class="stat-card bg-gradient-primary">
                    <h6>Total Pelanggan</h6>
                    <h3><?php echo $stats['total_pelanggan']; ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-gradient-success">
                    <h6>Total Booking</h6>
                    <h3><?php echo $stats['total_bookings'] ?? 0; ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-gradient-info">
                    <h6>Booking Selesai</h6>
                    <h3><?php echo $stats['successful_bookings'] ?? 0; ?></h3>
                </div>
            </div>
        </div>

        <!-- Customer Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Pelanggan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pelanggan</th>
                                <th>Nomor HP</th>
                                <th>Nomor KTP</th>
                                <th>Foto KTP</th>
                                <th>Foto SIM</th>
                                <th>Foto Pelanggan</th>
                                <th>Alamat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pelanggan as $row) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nomor_hp']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nomor_ktp']); ?></td>
                                    <td>
                                        <?php if ($row['foto_ktp']) { 
                                            $ktp_path = "../user/uploads/ktp/" . $row['foto_ktp'];
                                            $web_path_ktp = "../user/uploads/ktp/" . $row['foto_ktp'];
                                        ?>
                                            <?php if (file_exists($ktp_path)): ?>
                                                <a href="#" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   data-bs-toggle="modal" 
                                                   data-bs-target="#imageModal" 
                                                   onclick="showImage('<?= $ktp_path ?>')">
                                                    <i class="fas fa-image"></i> Lihat KTP
                                                </a>
                                            <?php endif; ?>
                                        <?php } else { ?>
                                            <span class="text-muted">Tidak ada foto</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($row['foto_sim']) { 
                                            $sim_path = "../user/uploads/sim/" . $row['foto_sim'];
                                            // $web_path_sim = "../user/uploads/sim/" . $row['foto_sim'];
                                        ?>
                                            <?php if (file_exists($sim_path)): ?>
                                                <a href="#" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   data-bs-toggle="modal" 
                                                   data-bs-target="#imageModal" 
                                                   onclick="showImage('<?= $sim_path ?>')">
                                                    <i class="fas fa-image"></i> Lihat SIM
                                                </a>
                                            <?php endif; ?>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($row['foto_pelanggan']) { 
                                            $pelanggan_path = "../user/uploads/pelanggan/" . $row['foto_pelanggan'];
                                            $web_path_pelanggan = "../user/uploads/pelanggan/" . $row['foto_pelanggan'];
                                        ?>
                                            <?php if (file_exists($pelanggan_path)): ?>
                                                <a href="#" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   data-bs-toggle="modal" 
                                                   data-bs-target="#imageModal" 
                                                   onclick="showImage('<?= $pelanggan_path ?>')">
                                                    <i class="fas fa-image"></i> Lihat Foto
                                                </a>
                                            <?php endif; ?>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                    <td>
                                        <?php
                                        if (!$row['booking_id']) {
                                            echo '<span class="badge bg-secondary">Belum Pernah Booking</span>';
                                        } else {
                                            if ($row['status_pengambilan'] === 'Belum Diambil') {
                                                echo '<span class="badge bg-warning">Belum Mengambil Mobil</span>';
                                            } elseif ($row['status_pengambilan'] === 'Sudah Diambil' && $row['status_pengembalian'] === 'Belum Dikembalikan') {
                                                echo '<span class="badge bg-info">Sedang Booking</span>';
                                            } elseif ($row['status_pengembalian'] === 'Sudah Dikembalikan') {
                                                echo '<span class="badge bg-success">Selesai</span>';
                                            } elseif ($row['status_pengambilan'] === 'Dibatalkan') {
                                                echo '<span class="badge bg-danger">Dibatalkan</span>';
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Preview" 
                     style="width: 100%;
                            height: auto;
                            max-height: 85vh;
                            object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showImage(src) {
    console.log('Loading image:', src); // Debugging
    document.getElementById('modalImage').src = src;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>

</body>
</html>

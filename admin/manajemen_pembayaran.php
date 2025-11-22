<?php
include '../fungsi/db.php';

$database = new Database();
$pdo = $database->getPdo();

try {
    // Inisialisasi variabel pencarian dan pengurutan
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sort = isset($_GET['sort']) ? strtoupper($_GET['sort']) : 'ASC';

    // Query dengan PDO
    $query = "SELECT 
        p.id, p.pelanggan_id, p.metode,
        p.total_bayar, p.bukti_pembayaran,
        p.tanggal_pembayaran, p.status_pembayaran,
        pl.nama_pelanggan
    FROM pembayaran p
    JOIN pelanggan pl ON p.pelanggan_id = pl.id
    WHERE pl.nama_pelanggan LIKE :search
    ORDER BY p.tanggal_pembayaran " . $sort;

    $stmt = $pdo->prepare($query);
    $stmt->execute(['search' => '%' . $search . '%']);
    $pembayaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Handle pembayaran actions
    if (isset($_POST['update_payment'])) {
        $pdo->beginTransaction();
        try {
            $payment_id = $_POST['payment_id'];
            $new_status = $_POST['status'];
            
            // Update pembayaran table
            $stmt = $pdo->prepare("UPDATE pembayaran SET status_pembayaran = ? WHERE id = ?");
            $stmt->execute([$new_status, $payment_id]);
            
            // Map pembayaran status to booking status
            $booking_status = ($new_status === 'Lunas') ? 'Setujui' : 
                             (($new_status === 'Ditolak') ? 'Tolak' : 'Menunggu');
            
            // Update booking table
            $stmt = $pdo->prepare("UPDATE booking SET status_pembayaran = ? 
                                 WHERE pembayaran_id = ?");
            $stmt->execute([$booking_status, $payment_id]);
            
            $pdo->commit();
            echo "<script>alert('Status pembayaran berhasil diupdate!');</script>";
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

} catch (PDOException $e) {
    die("Error database: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pembayaran</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="icon" href="../assets/img/tab.png" type="image/png">
    <style>
    /* Modern Dashboard Styling */
    body {
        background-color: #f8f9fc;
        font-family: 'Nunito', sans-serif;
    }

    /* Card Styling */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        margin-bottom: 24px;
    }

    .card:hover {
        box-shadow: 0 0 30px rgba(0,0,0,0.1);
    }

    /* Table Styling */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: linear-gradient(45deg, #4e73df, #224abe);
        color: white;
        font-weight: 600;
        border: none;
        padding: 15px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table tbody tr:hover {
        background-color: #f8f9fc;
    }

    /* Status Badge Styling */
    .status-badge {
        padding: 8px 16px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* Payment Status Colors */
    .status-pending {
        background: linear-gradient(45deg, #f6c23e, #dfa408);
        color: #000;
    }

    .status-lunas {
        background: linear-gradient(45deg, #1cc88a, #169b6b);
        color: white;
    }

    .status-ditolak {
        background: linear-gradient(45deg, #e74a3b, #be2617);
        color: white;
    }

    /* Button Styling */
    .btn {
        border-radius: 8px;
        font-weight: 600;
        padding: 8px 16px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(45deg, #4e73df, #224abe);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #224abe, #4e73df);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
    }

    /* Sidebar Styling */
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

    :root {
        --primary-color: #2c3e50;
        --secondary-color: #34495e;
        --accent-color: #3498db;
        --success-color: #2ecc71;
        --text-light: #ecf0f1;
    }

    /* Update main content margin to match new sidebar width */
    .main-content {
        margin-left: 280px;
        padding: 30px;
        background-color: #f8f9fa;
    }

    .animated-button {
        transition: all 0.3s ease;
    }

    .animated-button:hover {
        transform: translateX(10px);
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    /* Search Section Styling */
    .search-section {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    .form-inline {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    /* Table Container */
    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        padding: 1rem;
        overflow-x: auto;
        width: 100%;
    }

    .table {
        margin-bottom: 0;
        width: 100%;
        table-layout: fixed;
    }

    /* Column width adjustments */
    .table th,
    .table td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Specific column widths */
    .table th:nth-child(1),
    .table td:nth-child(1) {
        width: 5%;
    }

    .table th:nth-child(2),
    .table td:nth-child(2) {
        width: 15%;
    }

    .table th:nth-child(3),
    .table td:nth-child(3) {
        width: 12%;
    }

    .table th:nth-child(4),
    .table td:nth-child(4) {
        width: 10%;
    }

    .table th:nth-child(5),
    .table td:nth-child(5) {
        width: 15%;
    }

    .table th:nth-child(6),
    .table td:nth-child(6) {
        width: 15%;
    }

    .table th:nth-child(7),
    .table td:nth-child(7) {
        width: 12%;
    }

    .table th:nth-child(8),
    .table td:nth-child(8) {
        width: 16%;
    }

    /* Modal Styling */
    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 0 30px rgba(0,0,0,0.1);
    }

    .modal-header {
        background: linear-gradient(45deg, #4e73df, #224abe);
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 15px 25px;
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

        .form-inline {
            flex-direction: column;
        }

        .form-inline > * {
            width: 100%;
        }
    }

    /* List Group Styling */
    .list-group-item {
        background-color: transparent !important;
        border: none;
        color: white !important;
        padding: 12px 20px;
        margin-bottom: 5px;
        border-radius: 5px !important;
    }

    .list-group-item i {
        margin-right: 10px;
        width: 20px;
    }

    /* Profile Section */
    .profile-section {
        text-align: center;
        margin-bottom: 2rem;
    }

    .profile-section img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin-bottom: 1rem;
    }
</style>
</head>
<body>

<div class="d-flex">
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
        <!-- Search and Sort Controls -->
        <div class="search-section">
            <form class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama pelanggan..." value="<?= htmlspecialchars($search) ?>">
                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                </div>
                <select name="sort" class="form-control">
                    <option value="DESC" <?= $sort == 'DESC' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="ASC" <?= $sort == 'ASC' ? 'selected' : '' ?>>Terlama</option>
                </select>
                <button type="submit" class="btn btn-primary" title="Filter digunakan untuk mencari data pembayaran berdasarkan nama pelanggan dan mengurutkan berdasarkan tanggal">
                    <i class="fas fa-filter"></i> Filter
                    <span class="tooltip-text">Cari dan urutkan data pembayaran</span>
                </button>
            </form>
        </div>

        <!-- Payment Table -->
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Total Bayar</th>
                        <th>Metode</th>
                        <th>Bukti Pembayaran</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pembayaran as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['metode']) ?></td>
                        <td>
                            <?php 
                            if (!empty($row['bukti_pembayaran'])) {
                                $bukti_path = "../user/uploads/bukti/" . $row['bukti_pembayaran'];
                                $web_path = "/rental_kendaraan/user/uploads/bukti/" . $row['bukti_pembayaran'];
                                ?>
                                <div class="d-flex align-items-center">
                                    <?php if (file_exists($bukti_path)): ?>
                                        <a href="#" 
                                           class="btn btn-sm btn-outline-primary"
                                           data-bs-toggle="modal" 
                                           data-bs-target="#buktiModal" 
                                           onclick="showImage('<?= $bukti_path ?>')">
                                            <i class="fas fa-image"></i> Lihat Bukti
                                        </a>
                                    <?php else: ?>
                                        <span class="text-danger">
                                            <i class="fas fa-exclamation-circle"></i> File tidak ditemukan
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php
                            } else {
                                echo '<span class="text-muted"><i class="fas fa-times-circle"></i> Belum ada bukti</span>';
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['tanggal_pembayaran']) ?></td>
                        <td>
                            <span class="status-badge status-<?= strtolower($row['status_pembayaran']) ?>">
                                <?= htmlspecialchars($row['status_pembayaran']) ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="payment_id" value="<?= $row['id'] ?>">
                                <select name="status" class="form-control form-control-sm mb-2">
                                    <option value="Pending" <?= $row['status_pembayaran'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Lunas" <?= $row['status_pembayaran'] == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                                    <option value="Ditolak" <?= $row['status_pembayaran'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                                <button type="submit" name="update_payment" class="btn btn-sm btn-primary w-100">
                                    Update Status
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="buktiModal" tabindex="-1" aria-labelledby="buktiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buktiModalLabel">Bukti Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="buktiImage" class="img-fluid" alt="Bukti Pembayaran" style="max-height: 80vh;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>   
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
<script>
function showImage(src) {
    const modalImg = document.getElementById('buktiImage');
    modalImg.src = src;
    
    // Tambahkan animasi loading jika diperlukan
    modalImg.onload = function() {
        this.style.display = 'block';
    };
    modalImg.onerror = function() {
        this.src = ''; // Clear source if error
        alert('Gagal memuat gambar');
    };
}
</script>

</html>



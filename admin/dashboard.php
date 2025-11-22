<?php
require_once('../fungsi/db.php');
$database = new Database();
$koneksi = $database->getPdo();

// Add error handling for database connection
if (!$koneksi) {
    die("
        <div class='alert alert-danger' role='alert'>
            <h4 class='alert-heading'>Database Connection Error</h4>
            <p>Could not connect to the database. Please check your database configuration.</p>
        </div>
    ");
}

// Wrap all database queries in try-catch blocks
try {
    // Statistics queries
    $stats = [];
    
    // Total bookings
    $query = "SELECT COUNT(*) as total FROM booking";
    $stmt = $koneksi->prepare($query);
    $stmt->execute();
    $stats['total_bookings'] = $stmt->fetchColumn();

    // Monthly revenue
    $query = "SELECT COALESCE(SUM(total_bayar), 0) as total 
              FROM booking 
              WHERE status_pembayaran = 'Setujui'
              AND MONTH(tanggal_sewa) = MONTH(CURRENT_DATE())
              AND YEAR(tanggal_sewa) = YEAR(CURRENT_DATE())";
    $stmt = $koneksi->prepare($query);
    $stmt->execute();
    $stats['monthly_revenue'] = $stmt->fetchColumn();

    // Active rentals
    $query = "SELECT COUNT(*) as total FROM booking 
              WHERE status_pembayaran = 'Setujui' 
              AND status_pengembalian = 'Belum Dikembalikan'";
    $stmt = $koneksi->prepare($query);
    $stmt->execute();
    $stats['active_bookings'] = $stmt->fetchColumn();

    // Completed rentals
    $query = "SELECT COUNT(*) as total FROM booking 
              WHERE status_pembayaran = 'Setujui' 
              AND status_pengembalian = 'Sudah Dikembalikan'";
    $stmt = $koneksi->prepare($query);
    $stmt->execute();
    $stats['completed_bookings'] = $stmt->fetchColumn();

    // Popular vehicles query - diperbarui sesuai struktur database
    $query = "SELECT k.merk, k.nama, COUNT(b.id) as total_bookings
              FROM kendaraan k
              LEFT JOIN booking b ON k.id = b.mobil_id
              WHERE b.status_pembayaran = 'Setujui'
              GROUP BY k.id, k.merk, k.nama
              ORDER BY total_bookings DESC
              LIMIT 5";
    $stmt = $koneksi->prepare($query);
    $stmt->execute();
    $popular_vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Recent activities query - updated to show correct timestamp
    $query = "SELECT b.nama_pelanggan as nama, 
                 b.tanggal_sewa as tanggal_sewa,
                 b.created_at,
                 b.status_pembayaran as status, 
                 'booking' as type,
                 CONCAT(k.merk, ' ', k.nama) as detail
          FROM booking b
          JOIN kendaraan k ON b.mobil_id = k.id
          ORDER BY b.created_at DESC 
          LIMIT 10";
    $stmt = $koneksi->prepare($query);
    $stmt->execute();
    $recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Chart data query
    // $query = "SELECT DATE_FORMAT(tanggal_sewa, '%Y-%m') as month, 
    //           COALESCE(SUM(total_bayar), 0) as total 
    //           FROM booking 
    //           WHERE status_pembayaran = 'Setujui'
    //           GROUP BY month 
    //           ORDER BY month DESC 
    //           LIMIT 12";
    // $stmt = $koneksi->prepare($query);
    // $stmt->execute();
    // $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // $chart_labels = [];
    // $chart_data = [];
    // foreach ($result as $row) {
    //     $chart_labels[] = date('M Y', strtotime($row['month']));
    //     $chart_data[] = (int)$row['total'];
    // }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Helper function untuk warna status
function getStatusColor($status) {
    switch($status) {
        case 'Menunggu':
            return 'warning';
        case 'Setujui':
            return 'success';
        case 'Tolak':
            return 'danger';
        case 'Sudah Dikembalikan':
            return 'success';
        case 'Belum Dikembalikan':
            return 'info';
        case 'Terlambat':
            return 'danger';
        case 'Sudah Diambil':
            return 'success';
        case 'Belum Diambil':
            return 'info';
        case 'Dibatalkan':
            return 'danger';
        default:
            return 'secondary';
    }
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

        /* Main Content Area */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            background-color: #f8f9fa;
        }

        /* Stats Cards */
        .stats-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stats-card .card-body {
            padding: 1.5rem;
        }

        .stats-value {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .stats-label {
            font-size: 1rem;
            opacity: 0.8;
        }

        /* Charts and Tables */
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.25rem;
        }

        .card-title {
            color: var(--primary-color);
            font-weight: 600;
            margin: 0;
        }

        .table {
            margin: 0;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--primary-color);
        }

        .table td {
            vertical-align: middle;
        }

        /* Badges */
        .badge {
            padding: 0.5em 0.8em;
            font-weight: 500;
            border-radius: 8px;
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

        /* Chart Container */
        .chart-container {
            position: relative;
            margin: auto;
            height: 300px;
            padding: 20px;
        }

        /* Button Styling */
        .btn-group .btn {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-group .btn.active {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
    </style>
</head>

<body>

    <!-- Main Content -->
    <div class="container-fluid">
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
        </div>
            
            <!-- Main content area -->
            <div class="main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Dashboard Overview</h2>
                    <div class="date-filter">
                        <select class="form-control">
                            <option>Today</option>
                            <option>This Week</option>
                            <option selected>This Month</option>
                            <option>This Year</option>
                        </select>
                    </div>
                </div>

                    <!-- Statistics Cards - Full Width -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div class="card stats-card bg-primary text-white">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-label">Total Booking</div>
                                        <div class="stats-value"><?= number_format($stats['total_bookings']) ?></div>
                                    </div>
                                    <i class="fas fa-calendar-check stats-icon"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card stats-card bg-success text-white">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-label">Monthly Revenue</div>
                                        <div class="stats-value">Rp <?= number_format($stats['monthly_revenue'], 0, ',', '.') ?></div>
                                    </div>
                                    <i class="fas fa-money-bill-wave stats-icon"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card stats-card bg-info text-white">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-label">Active Rentals</div>
                                        <div class="stats-value"><?= number_format($stats['active_bookings']) ?></div>
                                    </div>
                                    <i class="fas fa-car stats-icon"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card stats-card bg-warning text-white">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-label">Completed Rentals</div>
                                        <div class="stats-value"><?= number_format($stats['completed_bookings']) ?></div>
                                    </div>
                                    <i class="fas fa-check-circle stats-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tables Row - Full Width -->
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Popular Vehicles</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Kendaraan</th>
                                                    <th>Total Booking</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($popular_vehicles as $vehicle): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($vehicle['merk'] . ' ' . $vehicle['nama']) ?></td>
                                                    <td><?= number_format($vehicle['total_bookings']) ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Waktu</th>
                                                    <th>Tipe</th>
                                                    <th>Nama</th>
                                                    <th>Detail</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recent_activities as $activity): ?>
                                                <tr>
                                                    <td><?= date('d/m/Y H:i', strtotime($activity['created_at'])) ?></td>
                                                    <td>
                                                        <span class="badge bg-primary">Booking</span>
                                                    </td>
                                                    <td><?= htmlspecialchars($activity['nama']) ?></td>
                                                    <td>
                                                        <span class="text-muted">Booking <?= htmlspecialchars($activity['detail']) ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?= getStatusColor($activity['status']) ?>">
                                                            <?= htmlspecialchars($activity['status']) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Initialize the monthly bookings chart
        const ctx = document.getElementById('bookingChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'Jumlah Booking',
                    data: <?php echo json_encode($totals); ?>,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Pie Chart untuk Status Booking
        new Chart(document.getElementById('bookingStatusChart'), {
            type: 'pie',
            data: {
                labels: ['Pending', 'Active', 'Completed'],
                datasets: [{
                    data: [
                        <?= $status_data['pending'] ?>,
                        <?= $status_data['active'] ?>,
                        <?= $status_data['completed'] ?>
                    ],
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#28a745'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Bar Chart untuk Pendapatan Bulanan
        new Chart(document.getElementById('monthlyRevenueChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($revenue_months) ?>,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($revenue_data) ?>,
                    backgroundColor: '#28a745'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                }
            }
        });

        // Line Chart untuk Trend Booking
        new Chart(document.getElementById('bookingTrendChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($trend_months) ?>,
                datasets: [{
                    label: 'Jumlah Booking',
                    data: <?= json_encode($trend_data) ?>,
                    borderColor: '#17a2b8',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
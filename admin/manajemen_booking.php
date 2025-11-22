<?php
include '../fungsi/db.php';

$database = new Database();
$pdo = $database->getPdo();

try {
    // Inisialisasi variabel pencarian dan pengurutan
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sort = isset($_GET['sort']) ? strtoupper($_GET['sort']) : 'ASC';
    
    // Tentukan next sort dan sort icon
    $next_sort = ($sort === 'ASC') ? 'DESC' : 'ASC';
    $sort_icon = ($sort === 'ASC') ? '↑' : '↓';
    
    // Query dengan PDO
    $query = "SELECT b.id, b.nama_pelanggan as name, k.nama AS kendaraan, 
              p.alamat as domisili, b.tanggal_sewa, b.tanggal_pengembalian,
              b.status_pembayaran as status,
              b.status_pengembalian,
              b.status_pengambilan
              FROM booking b
              JOIN kendaraan k ON b.mobil_id = k.id
              JOIN pelanggan p ON b.pelanggan_id = p.id
              WHERE b.nama_pelanggan LIKE :search
              ORDER BY b.id " . $sort;

    $stmt = $pdo->prepare($query);
    $stmt->execute(['search' => '%' . $search . '%']);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Proses Approve/Reject/Cancel Booking
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id']) && isset($_POST['action'])) {
        $booking_id = $_POST['booking_id'];
        $action = $_POST['action'];
        
        // Mulai transaksi
        $pdo->beginTransaction();

        try {
            switch($action) {
                case 'Approve':
                    $stmt = $pdo->prepare("UPDATE booking SET status_pembayaran = 'Setujui' WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    
                    $stmt = $pdo->prepare("UPDATE pembayaran SET status_pembayaran = 'Lunas' 
                                         WHERE id = (SELECT pembayaran_id FROM booking WHERE id = ?)");
                    $stmt->execute([$booking_id]);
                    break;
                case 'Reject':
                    $stmt = $pdo->prepare("UPDATE booking SET status_pembayaran = 'Tolak' WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    
                    $stmt = $pdo->prepare("UPDATE pembayaran SET status_pembayaran = 'Ditolak' 
                                         WHERE id = (SELECT pembayaran_id FROM booking WHERE id = ?)");
                    $stmt->execute([$booking_id]);
                    break;
                case 'pickup_complete':
                    // Get the vehicle ID first
                    $stmt = $pdo->prepare("SELECT mobil_id FROM booking WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    $mobil_id = $stmt->fetchColumn();
                    
                    // Update booking status
                    $stmt = $pdo->prepare("UPDATE booking SET status_pengambilan = 'Sudah Diambil' WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    
                    // Decrease vehicle stock
                    $stmt = $pdo->prepare("UPDATE kendaraan SET stok = stok - 1 WHERE id = ?");
                    $stmt->execute([$mobil_id]);
                    break;
                case 'Cancel':
                    $stmt = $pdo->prepare("UPDATE booking SET status_pengambilan = 'Dibatalkan' WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    break;
                case 'return_complete':
                    // Get the vehicle ID first
                    $stmt = $pdo->prepare("SELECT mobil_id FROM booking WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    $mobil_id = $stmt->fetchColumn();
                    
                    // Update booking status
                    $stmt = $pdo->prepare("UPDATE booking SET status_pengembalian = 'Sudah Dikembalikan' WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    
                    // Increase vehicle stock
                    $stmt = $pdo->prepare("UPDATE kendaraan SET stok = stok + 1 WHERE id = ?");
                    $stmt->execute([$mobil_id]);
                    break;
                case 'return_late':
                    $stmt = $pdo->prepare("UPDATE booking SET status_pengembalian = 'Terlambat' WHERE id = ?");
                    $stmt->execute([$booking_id]);
                    break;
            }
            
            $pdo->commit();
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
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin - Sewa Kendaraan</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" href="../assets/img/tab.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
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

        .table tbody tr {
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
        .status-badge.payment-menunggu {
            background: linear-gradient(45deg, #f6c23e, #dfa408);
            color: #000;
        }

        .status-badge.payment-setujui {
            background: linear-gradient(45deg, #1cc88a, #169b6b);
            color: white;
        }

        .status-badge.payment-tolak {
            background: linear-gradient(45deg, #e74a3b, #be2617);
            color: white;
        }

        /* Return Status Colors */
        .status-badge.return-belum-dikembalikan {
            background: linear-gradient(45deg, #36b9cc, #258391);
            color: white;
        }

        .status-badge.return-sudah-dikembalikan {
            background: linear-gradient(45deg, #1cc88a, #169b6b);
            color: white;
        }

        .status-badge.return-terlambat {
            background: linear-gradient(45deg, #e74a3b, #be2617);
            color: white;
        }

        /* Pickup Status Colors */
        .status-badge.pickup-belum-diambil {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
        }

        .status-badge.pickup-sudah-diambil {
            background: linear-gradient(45deg, #1cc88a, #169b6b);
            color: white;
        }

        .status-badge.pickup-dibatalkan {
            background: linear-gradient(45deg, #858796, #60616f);
            color: white;
        }

        /* Button Styling */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 16px;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
        }

        .btn-info {
            background: linear-gradient(45deg, #36b9cc, #1a8a9c);
            border: none;
            color: white;
        }

        .btn-info:hover {
            background: linear-gradient(45deg, #1a8a9c, #36b9cc);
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

        .modal-body {
            padding: 25px;
        }

        /* Image Preview */
        #modalImage {
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            max-width: 100%;
            height: auto;
        }

        /* Status Options Popup */
        .status-options {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            padding: 8px 0;
            min-width: 150px;
        }

        .status-option {
            padding: 10px 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            color: #2b354f;
        }

        .status-option:hover {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .table-responsive {
                border-radius: 15px;
                overflow: hidden;
            }

            .status-badge {
                padding: 6px 12px;
                font-size: 0.7rem;
            }

            .btn-sm {
                padding: 4px 8px;
                font-size: 0.8rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .table-responsive {
            animation: fadeIn 0.5s ease;
        }

        /* Hover Effects */
        .table td {
            transition: all 0.3s ease;
        }

        .table tr:hover td {
            background-color: rgba(78,115,223,0.05);
        }

        .status-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Layout & Spacing */
        .container-fluid {
            padding: 30px;
            margin-top: 0;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px 30px;
            min-height: 100vh;
        }

        /* Card Spacing */
        .card {
            margin-bottom: 30px;
        }

        .card-body {
            padding: 25px;
        }

        /* Table Spacing */
        .table {
            margin: 0;
        }

        .table th, 
        .table td {
            padding: 15px 20px;
            vertical-align: middle;
        }

        /* Header Section */
        .page-header {
            margin-bottom: 30px;
            padding: 20px 25px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        /* Search & Sort Section */
        .action-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .input-group {
            min-width: 250px;
        }

        /* Status Badge Spacing */
        .status-badge {
            padding: 8px 16px;
            margin: 0;
            display: inline-block;
        }

        /* Button Spacing */
        .btn {
            margin: 0 3px;
        }

        .btn-sm {
            padding: 6px 12px;
        }

        /* Modal Spacing */
        .modal-header {
            padding: 15px 25px;
        }

        .modal-body {
            padding: 25px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 15px;
            }

            .main-content {
                padding: 15px;
                margin-left: 0;
            }

            .page-header {
                padding: 15px;
                margin-bottom: 20px;
            }

            .card-body {
                padding: 15px;
            }

            .table th, 
            .table td {
                padding: 12px 15px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }

            .input-group {
                width: 100%;
            }
        }

        /* Fix for table overflow */
        .table-responsive {
            margin: 0;
            padding: 0;
            border-radius: 10px;
            overflow: hidden;
        }

        /* Sidebar adjustments */
        .sidebar {
            padding: 20px;
            width: 250px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar .list-group-item {
            padding: 12px 20px;
            margin-bottom: 5px;
        }

        /* Content wrapper */
        .content-wrapper {
            padding: 30px;
        }

        /* Fix for header alignment */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title {
            margin: 0;
            padding: 0;
        }

        /* Table cell content alignment */
        .table td {
            white-space: nowrap;
        }

        /* Status cell specific spacing */
        td.status-cell {
            padding: 10px 20px;
        }

        /* Action buttons column */
        td:last-child {
            text-align: center;
            min-width: 100px;
        }

        /* Sidebar Styling */
        .sidebar {
            background-color: #343a40;
            color: white;
            min-height: 100vh;
            padding: 20px;
            position: fixed;
            width: 250px;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            width: calc(100% - 250px);
        }

        .animated-button {
            transition: all 0.3s ease;
        }

        .animated-button:hover {
            transform: translateX(10px);
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        .list-group-item {
            padding: 12px 20px;
            margin-bottom: 5px;
            border-radius: 5px !important;
        }

        .list-group-item i {
            margin-right: 10px;
            width: 20px;
        }

        /* Pastikan link sidebar berwarna putih */
        .sidebar .list-group-item {
            background-color: transparent !important;
            border: none;
            color: white !important;
        }

        /* Responsive Sidebar */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }

        /* Button Delete Styling */
        .btn-danger {
            background: linear-gradient(45deg, #e74a3b, #be2617);
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(45deg, #be2617, #e74a3b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231,74,59,0.3);
        }

        /* Modal Delete Styling */
        #deleteModal .modal-content {
            border-radius: 15px;
        }

        #deleteModal .modal-header {
            background: linear-gradient(45deg, #e74a3b, #be2617);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        #deleteModal .modal-footer {
            border-top: none;
            padding: 15px 25px;
        }

        #deleteModal .btn-secondary {
            background: linear-gradient(45deg, #858796, #60616f);
            border: none;
            transition: all 0.3s ease;
        }

        #deleteModal .btn-secondary:hover {
            background: linear-gradient(45deg, #60616f, #858796);
            transform: translateY(-2px);
        }

        /* Spacing for action buttons */
        td .btn {
            margin: 0 3px;
        }

        /* Table cell content wrapping */
        .table td.wrap-content {
            white-space: normal !important;
            max-width: 200px; /* Sesuaikan lebar maksimum yang diinginkan */
            word-wrap: break-word;
        }

        /* Khusus untuk kolom alamat */
        .table td.address-cell {
            white-space: normal !important;
            max-width: 250px;
            min-width: 200px;
            line-height: 1.4;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        /* Pastikan kolom lain tetap pada satu baris */
        .table td:not(.wrap-content):not(.address-cell) {
            white-space: nowrap;
        }

        /* Perbaikan spacing untuk baris dengan alamat panjang */
        .table tr {
            vertical-align: middle;
        }

        /* Clickable cell styling */
        td[onclick] {
            cursor: pointer;
        }

        /* Status cell hover effect */
        td[onclick]:hover {
            background-color: rgba(78,115,223,0.1);
        }

        /* Status options styling */
        .status-options {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.2);
            min-width: 150px;
            padding: 5px 0;
        }

        .status-option {
            padding: 10px 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #333;
        }

        .status-option:hover {
            background-color: #f8f9fc;
            color: #4e73df;
        }

        /* Status cell positioning */
        td.status-cell {
            position: relative;
        }

        /* Add hover indication */
        td[onclick] {
            cursor: pointer;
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

        /* Responsive Design Adjustments */
        @media (max-width: 1024px) { /* iPad */
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                width: calc(100% - 200px);
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .action-buttons {
                flex-direction: row;
                justify-content: space-between;
            }

            .input-group {
                width: 60%;
            }

            .table td, .table th {
                padding: 12px 8px;
                font-size: 14px;
            }

            .status-badge {
                padding: 6px 10px;
                font-size: 12px;
            }
        }

        @media (max-width: 768px) { /* Mobile */
            .d-flex {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                position: static;
                min-height: auto;
                padding: 15px;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 10px;
            }

            .profile-section {
                padding: 10px 0;
            }

            .profile-image {
                width: 80px;
                height: 80px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }

            .input-group {
                width: 100%;
            }

            /* Table adjustments */
            .table-responsive {
                margin: 0 -10px;
            }

            .table {
                font-size: 13px;
            }

            .table td, .table th {
                padding: 8px 5px;
            }

            /* Hide less important columns on mobile */
            .table td:nth-child(4), /* Domisili */
            .table th:nth-child(4),
            .table td:nth-child(5), /* Tgl Sewa */
            .table th:nth-child(5) {
                display: none;
            }

            .status-badge {
                padding: 4px 8px;
                font-size: 11px;
            }

            /* Modal adjustments */
            .modal-dialog {
                margin: 10px;
            }

            .modal-header {
                padding: 10px 15px;
            }

            .modal-body {
                padding: 15px;
            }

            /* Card adjustments */
            .card {
                margin-bottom: 15px;
            }

            .card-body {
                padding: 15px;
            }

            /* Button adjustments */
            .btn {
                padding: 6px 12px;
                font-size: 14px;
            }

            /* Fix status options popup */
            .status-options {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 80%;
                max-width: 300px;
            }

            .status-option {
                padding: 12px 15px;
                font-size: 16px;
            }
        }

        /* Additional iPad Pro support */
        @media (min-width: 1024px) and (max-width: 1366px) {
            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .table td, .table th {
                padding: 12px 10px;
                font-size: 15px;
            }
        }

        /* Fix for status options positioning on touch devices */
        @media (hover: none) {
            .status-options {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 90%;
                max-width: 320px;
                background: white;
                box-shadow: 0 5px 25px rgba(0,0,0,0.2);
                border-radius: 12px;
                z-index: 1050;
            }

            .status-option {
                padding: 15px;
                border-bottom: 1px solid #eee;
            }

            .status-option:last-child {
                border-bottom: none;
            }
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
        <div class="main-content w-100">
            <div class="container-fluid py-4">
                <!-- Existing content here -->
                <div class="page-header">
                    <h1 class="page-title">Daftar Booking</h1>
                    <div class="action-buttons">
                        <form class="d-flex" method="GET">
                            <div class="input-group">
                                <input type="text" 
                                       name="search" 
                                       class="form-control" 
                                       placeholder="Cari nama pelanggan..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                        <a href="?sort=<?php echo $next_sort; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>" 
                           class="btn btn-primary">
                            <i class="fas fa-sort"></i> Urutkan <?php echo $sort_icon; ?>
                        </a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer</th>
                                        <th>Kendaraan</th>
                                        <th>Domisili</th>
                                        <th>Tgl Sewa</th>
                                        <th>Tgl Kembali</th>
                                        <th>Status Pembayaran</th>
                                        <th>Status Pengembalian</th>
                                        <th>Status Pengambilan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result as $row) { ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['id']) ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['kendaraan']) ?></td>
                                            <td class="address-cell"><?= htmlspecialchars($row['domisili']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['tanggal_sewa'])) ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['tanggal_pengembalian'])) ?></td>
                                            <td class="status-cell">
                                                <span class="status-badge payment-<?= strtolower($row['status']) ?>">
                                                    <?= htmlspecialchars($row['status']) ?>
                                                </span>
                                            </td>
                                            <td <?= $row['status_pengembalian'] === 'Belum Dikembalikan' && $row['status_pengambilan'] === 'Sudah Diambil' ? 'onclick="toggleStatus(this, \'return\', ' . $row['id'] . ')"' : '' ?> class="status-cell">
                                                <span class="status-badge return-<?= str_replace(' ', '-', strtolower($row['status_pengembalian'])) ?>">
                                                    <?= htmlspecialchars($row['status_pengembalian']) ?>
                                                </span>
                                            </td>
                                            <td <?= $row['status_pengambilan'] === 'Belum Diambil' && $row['status'] === 'Setujui' ? 'onclick="toggleStatus(this, \'pickup\', ' . $row['id'] . ')"' : '' ?> class="status-cell">
                                                <span class="status-badge pickup-<?= str_replace(' ', '-', strtolower($row['status_pengambilan'])) ?>">
                                                    <?= htmlspecialchars($row['status_pengambilan']) ?>
                                                </span>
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
    </div>

    <script>
    function toggleStatus(cell, type, bookingId) {
        // Remove any existing status options
        const existingOptions = document.querySelector('.status-options');
        if (existingOptions) {
            existingOptions.remove();
        }

        // Create status options div
        const options = document.createElement('div');
        options.className = 'status-options';
        options.style.position = 'absolute';
        options.style.display = 'block';
        options.style.zIndex = '1000';
        
        // Get cell position
        const cellRect = cell.getBoundingClientRect();
        options.style.top = '100%';
        options.style.left = '0';

        // Set status options based on type
        let statusOptions = [];
        if (type === 'payment') {
            statusOptions = [
                { value: 'Approve', label: 'Setujui' },
                { value: 'Reject', label: 'Tolak' }
            ];
        } else if (type === 'return') {
            statusOptions = [
                { value: 'return_complete', label: 'Sudah Dikembalikan' },
                { value: 'return_late', label: 'Terlambat' }
            ];
        } else if (type === 'pickup') {
            statusOptions = [
                { value: 'pickup_complete', label: 'Sudah Diambil' },
                { value: 'Cancel', label: 'Dibatalkan' }
            ];
        }

        // Create form for each option
        statusOptions.forEach(option => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="booking_id" value="${bookingId}">
                <input type="hidden" name="action" value="${option.value}">
                <div class="status-option" onclick="this.closest('form').submit();">
                    ${option.label}
                </div>
            `;
            options.appendChild(form);
        });

        // Add options to cell
        cell.style.position = 'relative';
        cell.appendChild(options);

        // Close options when clicking outside
        document.addEventListener('click', function closeOptions(e) {
            if (!cell.contains(e.target)) {
                options.remove();
                document.removeEventListener('click', closeOptions);
            }
        });
    }
    </script>

    <!-- Tambahkan modal konfirmasi hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Anda yakin ingin menghapus booking untuk pelanggan <span id="customerName"></span>?</p>
                    <p class="text-danger">Peringatan: Tindakan ini akan menghapus semua data terkait pelanggan ini!</p>
                </div>
                <div class="modal-footer">
                    <form method="POST">
                        <input type="hidden" name="booking_id" id="deleteBookingId">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="delete_booking" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambahkan script untuk handling delete -->
    <script>
    function confirmDelete(bookingId, customerName) {
        document.getElementById('deleteBookingId').value = bookingId;
        document.getElementById('customerName').textContent = customerName;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Tambahkan notifikasi menggunakan SweetAlert2
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (isset($_GET['delete_success'])): ?>
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data booking dan pelanggan berhasil dihapus',
                icon: 'success',
                confirmButtonColor: '#4e73df'
            });
        <?php endif; ?>

        <?php if (isset($_GET['delete_error'])): ?>
            Swal.fire({
                title: 'Error!',
                text: 'Gagal menghapus data',
                icon: 'error',
                confirmButtonColor: '#4e73df'
            });
        <?php endif; ?>
    });
    </script>
</body>

</html>
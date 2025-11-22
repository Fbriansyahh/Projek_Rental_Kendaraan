<?php
require_once "../fungsi/db.php";

$database = new Database();
$pdo = $database->getPdo();

// Fetch available vehicles
$stmt = $pdo->query("SELECT * FROM kendaraan WHERE stok > 0");
$kendaraan = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Define upload directories with absolute paths
        $baseDir = __DIR__ . '/uploads/';  // This will point to the actual directory where the script is located
        $uploadDirs = [
            'ktp' => $baseDir . 'ktp/',
            'sim' => $baseDir . 'sim/',
            'pelanggan' => $baseDir . 'pelanggan/',
            'bukti' => $baseDir . 'bukti/'
        ];

        // Create directories if they don't exist
        foreach ($uploadDirs as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
        }

        // Handle file uploads with error checking
        $files = [
            'foto_ktp' => ['file' => $_FILES['foto_ktp'], 'dir' => $uploadDirs['ktp']],
            'foto_sim' => ['file' => $_FILES['foto_sim'], 'dir' => $uploadDirs['sim']],
            'foto_pelanggan' => ['file' => $_FILES['foto_pelanggan'], 'dir' => $uploadDirs['pelanggan']]
        ];

        $uploaded_files = [];
        foreach ($files as $type => $fileInfo) {
            if ($fileInfo['file']['error'] === UPLOAD_ERR_OK) {
                $filename = uniqid() . '_' . basename($fileInfo['file']['name']);
                $filepath = $fileInfo['dir'] . $filename;
                
                if (move_uploaded_file($fileInfo['file']['tmp_name'], $filepath)) {
                    $uploaded_files[$type] = $filename;
                } else {
                    throw new Exception("Failed to upload " . $type);
                }
            } else {
                throw new Exception("Error uploading " . $type . ": " . $fileInfo['file']['error']);
            }
        }

        // Handle bukti pembayaran
        $bukti_filename = null;
        if ($_POST['metode_pembayaran'] !== 'Cash' && isset($_FILES['bukti_pembayaran'])) {
            $bukti_file = $_FILES['bukti_pembayaran'];
            if ($bukti_file['error'] === UPLOAD_ERR_OK) {
                $bukti_filename = uniqid() . '_' . basename($bukti_file['name']);
                $bukti_filepath = $uploadDirs['bukti'] . $bukti_filename;
                
                if (!move_uploaded_file($bukti_file['tmp_name'], $bukti_filepath)) {
                    throw new Exception("Failed to upload bukti pembayaran");
                }
            }
        }

        // Insert customer data using uploaded filenames
        $stmt = $pdo->prepare("INSERT INTO pelanggan (nama_pelanggan, nomor_hp, nomor_ktp, foto_ktp, foto_sim, foto_pelanggan, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nama_pelanggan'],
            $_POST['nomor_hp'],
            $_POST['nomor_ktp'],
            $uploaded_files['foto_ktp'],
            $uploaded_files['foto_sim'],
            $uploaded_files['foto_pelanggan'],
            $_POST['alamat']
        ]);
        $pelanggan_id = $pdo->lastInsertId();

        // Insert payment data
        $stmt = $pdo->prepare("INSERT INTO pembayaran (pelanggan_id, metode, total_bayar, bukti_pembayaran, tanggal_pembayaran, status_pembayaran) VALUES (?, ?, ?, ?, NOW(), 'Menunggu')");
        $stmt->execute([
            $pelanggan_id,
            $_POST['metode_pembayaran'],
            $_POST['total_bayar'],
            $bukti_filename
        ]);
        $pembayaran_id = $pdo->lastInsertId();

        // Insert booking data
        $stmt = $pdo->prepare("INSERT INTO booking (pelanggan_id, mobil_id, nama_pelanggan, tanggal_sewa, tanggal_pengembalian, total_bayar, pembayaran_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $pelanggan_id,
            $_POST['kendaraan_id'],
            $_POST['nama_pelanggan'],
            $_POST['tanggal_sewa'],
            $_POST['tanggal_pengembalian'],
            $_POST['total_bayar'],
            $pembayaran_id
        ]);

        $pdo->commit();

        $waMessage = "Halo admin, saya ingin mengkonfirmasi booking kendaraan dengan data sebagai berikut : \n\n" . $_POST['nama_pelanggan'] . "\n" . $_POST['nomor_hp'] . "\n" . $_POST['alamat'] . "\n\n" . "Terima kasih";

        // Ganti dengan nomor WhatsApp rental mobil Anda (tanpa tanda + di depan)
        $waNumber = "+6285691788945";

        // Redirect to WhatsApp
        echo "<script>
            alert('Booking berhasil!'); 
            window.location.href='https://wa.me/" . $waNumber . "?text=" . urlencode($waMessage) . "';
        </script>";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Booking Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f6f8fd 0%, #f0f2f5 100%);
            padding: 20px;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        
        .booking-form {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            max-width: 1000px;
            margin: 30px auto;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .form-label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }
        
        .form-control {
            border: 2px solid #e0e6ed;
            border-radius: 15px;
            padding: 12px 20px;
            transition: all 0.3s ease;
            background: #f8fafc;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.1);
            background: #ffffff;
            transform: translateY(-1px);
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .preview-image:hover {
            transform: scale(1.05);
        }
        
        h2 {
            color: #1a365d;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #4a90e2, #63b3ed);
            border-radius: 2px;
        }
        
        h4 {
            color: #2d3748;
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #edf2f7;
            position: relative;
        }
        
        h4:before {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50px;
            height: 2px;
            background: #4a90e2;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            border: none;
            padding: 14px 35px;
            border-radius: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(74, 144, 226, 0.4);
            background: linear-gradient(135deg, #357abd 0%, #2980b9 100%);
        }
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .alert {
            border-radius: 15px;
            border: none;
            padding: 20px;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #e8f4fd 0%, #d1e9ff 100%);
            color: #2c5282;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%234a5568' viewBox='0 0 16 16'%3E%3Cpath d='M8 11.5l-5-5h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 20px center;
            padding-right: 50px;
        }
        
        /* Section animations */
        .mb-4 {
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s ease forwards;
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* File input styling */
        input[type="file"] {
            background: #f8fafc;
            padding: 30px;
            text-align: center;
            border: 2px dashed #cbd5e0;
            transition: all 0.3s ease;
        }
        
        input[type="file"]:hover {
            border-color: #4a90e2;
            background: #f0f7ff;
        }
        
        /* Payment details styling */
        #paymentDetails {
            transition: all 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .booking-form {
                padding: 25px;
                margin: 15px;
                border-radius: 20px;
            }
            
            .btn-primary {
                width: 100%;
                padding: 12px;
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #4a90e2;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #357abd;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-form">
            <h2 class="text-center mb-4">Form Booking Kendaraan</h2>
            
            <form method="POST" enctype="multipart/form-data">
                <!-- Data Pelanggan -->
                <div class="mb-4">
                    <h4>Data Pelanggan</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_pelanggan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="tel" name="nomor_hp" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor KTP</label>
                        <input type="text" name="nomor_ktp" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>
                </div>

                <!-- Upload Dokumen -->
                <div class="mb-4">
                    <h4>Upload Dokumen</h4>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Foto KTP</label>
                            <input type="file" name="foto_ktp" class="form-control" accept="image/*" required onchange="previewImage(this, 'ktp-preview')">
                            <img id="ktp-preview" class="preview-image">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Foto SIM</label>
                            <input type="file" name="foto_sim" class="form-control" accept="image/*" required onchange="previewImage(this, 'sim-preview')">
                            <img id="sim-preview" class="preview-image">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Foto Diri</label>
                            <input type="file" name="foto_pelanggan" class="form-control" accept="image/*" required onchange="previewImage(this, 'pelanggan-preview')">
                            <img id="pelanggan-preview" class="preview-image">
                        </div>
                    </div>
                </div>

                <!-- Data Booking -->
                <div class="mb-4">
                    <h4>Data Booking</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pilih Kendaraan</label>
                            <select name="kendaraan_id" class="form-control" required onchange="updateTotalBayar()">
                                <option value="">Pilih Kendaraan</option>
                                <?php foreach ($kendaraan as $k): ?>
                                    <option value="<?= $k['id'] ?>" data-harga="<?= $k['harga'] ?>">
                                        <?= $k['merk'] ?> <?= $k['nama'] ?> - Rp <?= number_format($k['harga'], 0, ',', '.') ?>/hari
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-control" required onchange="togglePaymentDetails()">
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="Transfer">Transfer Bank</option>
                                <option value="Dana">DANA</option>
                                <option value="Cash">Cash</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Payment Details Section -->
                    <div id="paymentDetails" class="mb-4" style="display: none;">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Informasi Pembayaran</h5>
                                
                                <div id="transferDetails" style="display: none;">
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading">Transfer Bank BCA</h6>
                                        <p class="mb-0">No. Rekening: <strong>1234567890</strong></p>
                                        <p class="mb-0">Atas Nama: <strong>RENTAL MOBIL XYZ</strong></p>
                                    </div>
                                </div>

                                <div id="danaDetails" style="display: none;">
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading">DANA</h6>
                                        <p class="mb-0">No. DANA: <strong>081234567890</strong></p>
                                        <p class="mb-0">Atas Nama: <strong>RENTAL MOBIL XYZ</strong></p>
                                    </div>
                                </div>

                                <div id="cashDetails" style="display: none;">
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading">Pembayaran Cash</h6>
                                        <p class="mb-0">Pembayaran dilakukan di tempat saat pengambilan kendaraan</p>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <h6>Langkah-langkah Pembayaran:</h6>
                                    <ol id="transferSteps" style="display: none;">
                                        <li>Transfer sesuai dengan total pembayaran ke rekening di atas</li>
                                        <li>Simpan bukti transfer</li>
                                        <li>Upload bukti transfer pada form di bawah</li>
                                        <li>Pastikan nominal transfer sesuai dengan total pembayaran</li>
                                    </ol>
                                    <ol id="danaSteps" style="display: none;">
                                        <li>Buka aplikasi DANA Anda</li>
                                        <li>Pilih "Kirim" dan masukkan nomor DANA di atas</li>
                                        <li>Masukkan nominal sesuai total pembayaran</li>
                                        <li>Screenshot bukti pembayaran</li>
                                        <li>Upload screenshot pada form di bawah</li>
                                    </ol>
                                    <ol id="cashSteps" style="display: none;">
                                        <li>Datang ke lokasi rental pada waktu yang telah ditentukan</li>
                                        <li>Bawa uang tunai sesuai dengan total pembayaran</li>
                                        <li>Lakukan pembayaran di tempat</li>
                                        <li>Pastikan mendapatkan bukti pembayaran/kwitansi</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Sewa</label>
                            <input type="date" name="tanggal_sewa" class="form-control" required onchange="updateTotalBayar()">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pengembalian</label>
                            <input type="date" name="tanggal_pengembalian" class="form-control" required onchange="updateTotalBayar()">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Bayar</label>
                        <input type="number" name="total_bayar" class="form-control" readonly>
                    </div>
                    <div class="mb-3" id="buktiPembayaranSection">
                        <label class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" onchange="previewImage(this, 'bukti-preview')">
                        <img id="bukti-preview" class="preview-image">
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Submit Booking</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function updateTotalBayar() {
            const kendaraanSelect = document.querySelector('[name="kendaraan_id"]');
            const tanggalSewa = document.querySelector('[name="tanggal_sewa"]').value;
            const tanggalKembali = document.querySelector('[name="tanggal_pengembalian"]').value;
            const totalBayarInput = document.querySelector('[name="total_bayar"]');

            if (kendaraanSelect.value && tanggalSewa && tanggalKembali) {
                const hargaPerHari = parseFloat(kendaraanSelect.options[kendaraanSelect.selectedIndex].dataset.harga);
                const sewaDate = new Date(tanggalSewa);
                const kembaliDate = new Date(tanggalKembali);
                const diffTime = Math.abs(kembaliDate - sewaDate);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                totalBayarInput.value = hargaPerHari * diffDays;
            }
        }

        function togglePaymentDetails() {
            const paymentMethod = document.querySelector('[name="metode_pembayaran"]').value;
            const paymentDetails = document.getElementById('paymentDetails');
            const transferDetails = document.getElementById('transferDetails');
            const danaDetails = document.getElementById('danaDetails');
            const cashDetails = document.getElementById('cashDetails');
            const transferSteps = document.getElementById('transferSteps');
            const danaSteps = document.getElementById('danaSteps');
            const cashSteps = document.getElementById('cashSteps');
            const buktiSection = document.getElementById('buktiPembayaranSection');
            const buktiInput = document.querySelector('[name="bukti_pembayaran"]');

            // Tampilkan/sembunyikan payment details
            if (paymentMethod) {
                paymentDetails.style.display = 'block';
                
                transferDetails.style.display = paymentMethod === 'Transfer' ? 'block' : 'none';
                danaDetails.style.display = paymentMethod === 'Dana' ? 'block' : 'none';
                cashDetails.style.display = paymentMethod === 'Cash' ? 'block' : 'none';
                transferSteps.style.display = paymentMethod === 'Transfer' ? 'block' : 'none';
                danaSteps.style.display = paymentMethod === 'Dana' ? 'block' : 'none';
                cashSteps.style.display = paymentMethod === 'Cash' ? 'block' : 'none';
            } else {
                paymentDetails.style.display = 'none';
            }
            
            // Toggle bukti pembayaran section
            if (paymentMethod === 'Cash') {
                buktiSection.style.display = 'none';
                buktiInput.removeAttribute('required');
            } else {
                buktiSection.style.display = 'block';
                buktiInput.setAttribute('required', 'required');
            }
        }
    </script>
</body>
</html>

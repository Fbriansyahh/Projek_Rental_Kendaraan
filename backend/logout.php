<?php
// logout.php

// Logika logout (misalnya menghapus sesi)
session_start();
session_unset();
session_destroy();

// Menampilkan SweetAlert setelah logout
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <script>
        // Menampilkan animasi logout menggunakan SweetAlert
        Swal.fire({
            title: 'Logout Sukses!',
            text: 'Anda telah keluar dari sistem.',
            icon: 'success',
            timer: 1500,  // Animasi berlangsung 1,5 detik
            showConfirmButton: false,
            willClose: () => {
                // Setelah animasi selesai, arahkan ke halaman form_booking.php
                window.location.href = '../index.php';
            }
        });
    </script>

</body>

</html>
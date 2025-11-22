<?php
session_start();

// Jika form login disubmit
if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Kredensial yang disimpan secara aman (biasanya disimpan di database)
    if ($email == 'admin@admin.com' && $password == 'admin') {
        // Login berhasil
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $email;
        // Set session untuk menampilkan animasi sukses
        $_SESSION['login_success'] = true;
        header('Location: ../admin/dashboard.php');
        exit();
    } else {
        // Login gagal, set session untuk menampilkan alert
        $_SESSION['login_error'] = true;
        // Redirect kembali ke halaman login
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <!-- Tambahkan link Google Fonts untuk Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Tambahkan SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Tambahkan Animate.css untuk animasi tambahan -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Tambahkan SweetAlert2 JS -->
    <link rel="icon" href="../img/tab.png" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('../assets/img/home.jpg');
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            width: 300px;
            text-align: center;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            margin-bottom: 20px;
        }

        input[type="email"],
        input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 20px;
            transition: border-color 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #007BFF;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            font-family: 'Poppins', sans-serif;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .error-message {
            color: red;
            margin-top: 10px;
            font-weight: bold;
            display: none;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .login-container {
                width: 90%;
            }

            h1 {
                font-size: 22px;
            }

            input[type="email"],
            input[type="password"],
            button {
                padding: 8px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 20px;
            }

            input[type="email"],
            input[type="password"],
            button {
                padding: 6px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <h1>Halo Admin</h1>
        <form action="./login.php" method="POST">
            <input type="email" name="email" id="email" placeholder="Email" required />
            <input type="password" name="password" id="password" placeholder="Password" required />
            <button type="submit" style="width: 50%; padding: 8px; font-size: 14px; border-radius: 20px; margin-top: 30px">Login</button>
            <?php if (isset($error_message)): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>
        </form>
    </div>
    <script>
        <?php
        // Cek apakah ada session error
        if (isset($_SESSION['login_error']) && $_SESSION['login_error'] === true) {
            // Hapus session error agar alert tidak muncul lagi setelah refresh
            unset($_SESSION['login_error']);
            echo "
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal!',
            text: 'Email atau password tidak valid',
            showConfirmButton: true,
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#d33',
            timer: 3000,
            timerProgressBar: true,
            showClass: {
                popup: 'animate_animated animate_shakeX'
            },
            hideClass: {
                popup: 'animate_animated animate_fadeOut'
            }
        });
    ";
        }
        // Cek jika login berhasil
        if (isset($_GET['success']) && $_GET['success'] === 'true' && isset($_SESSION['login_success'])) {
            unset($_SESSION['login_success']);
            echo "
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: 'Selamat datang kembali!',
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true,
                showClass: {y
                    popup: 'animate_animated animate_fadeInDown'
                },
                hideClass: {
                    popup: 'animate_animated animate_fadeOutUp'
                }
            }).then(() => {
                window.location.href = '../admin/dashboard.php';
            });
        ";
        }
        ?>
    </script>
</body>

</html>

</html>
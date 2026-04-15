<!DOCTYPE html>
<html>

<head>
    <!-- Judul halaman login -->
    <title>Login</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <!-- Container utama untuk form login -->
    <div class="login-container">

        <h2>Login</h2>

        <!-- Form untuk proses login -->
        <form action="proses_login.php" method="POST">

            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>

        </form>

        <!-- Link menuju halaman register -->
        <p class="register-link">
            Belum punya akun?
            <a href="register.php">Register</a>
        </p>

    </div>

    <!-- memanggil sweetalert -->
    <?php include '../config/alert.php'; ?>
    
</body>

</html>
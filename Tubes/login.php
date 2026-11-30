
<?php
session_start();
require_once "koneksi.php";

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {

        $error = "Email dan password wajib diisi.";

    } else {

        // Mencari akun berdasarkan email
        $query = mysqli_prepare(
            $koneksi,
            "SELECT id, nama, email, password, role
             FROM users
             WHERE email = ?"
        );

        mysqli_stmt_bind_param($query, "s", $email);
        mysqli_stmt_execute($query);

        $result = mysqli_stmt_get_result($query);
        $user = mysqli_fetch_assoc($result);

        // Memeriksa password
        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit;

        } else {

            $error = "Email atau password salah.";

        }

        mysqli_stmt_close($query);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - JM RetirePlan</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Navbar -->
    <header class="navbar">

        <div class="brand">
            <img src="assets/logo.png" alt="Logo JM RetirePlan">
            <span>JM RetirePlan</span>
        </div>

        <div class="navbar-text">
            Masuk untuk melanjutkan akses ke akun Anda
        </div>

    </header>


    <!-- Login Container -->
    <main class="container">

        <div class="login-card">

            <!-- Bagian Kiri -->
            <div class="login-banner">

                <img src="assets/logo.png" alt="Logo">

                <h1>JM RetirePlan!</h1>

            </div>


            <!-- Bagian Kanan -->
            <div class="login-form">

                <h2>Login</h2>

                <p class="subtitle">
                    Silakan masukkan akun Anda
                </p>


                <!-- Pesan Error -->
                <?php if (!empty($error)) : ?>

                    <div class="error">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>


                <!-- Form Login -->
                <form method="POST" action="">

                    <div class="input-group">

                        <span class="input-icon">👤</span>

                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            required
                        >

                    </div>


                    <div class="input-group">

                        <span class="input-icon">🔒</span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password"
                        >
                            ◉
                        </button>

                    </div>


                    <button type="submit" class="btn-login">

                        Masuk <span>➜</span>

                    </button>

                </form>

            </div>

        </div>

    </main>


    <!-- JavaScript -->
    <script>

        function togglePassword() {

            const password = document.getElementById("password");

            if (password.type === "password") {
                password.type = "text";
            } else {
                password.type = "password";
            }

        }

    </script>

</body>
</html>

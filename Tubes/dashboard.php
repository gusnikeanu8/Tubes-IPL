
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$email = $_SESSION['email'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - JM RetirePlan</title>
</head>

<body>

    <h1>Selamat Datang di JM RetirePlan</h1>

    <h2>
        Halo, <?= htmlspecialchars($nama) ?>!
    </h2>

    <p>Email: <?= htmlspecialchars($email) ?></p>

    <p>Role: <?= htmlspecialchars($role) ?></p>

    <hr>

    <h3>Login Berhasil!</h3>

    <p>
        Anda berhasil masuk ke sistem JM RetirePlan.
    </p>

    <a href="logout.php">Logout</a>

</body>
</html>

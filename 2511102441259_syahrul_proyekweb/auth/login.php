
<?php
require_once "../config/koneksi.php";

if (isset($_SESSION['user_id'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, username, password FROM users WHERE username=?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $hasil = $stmt->get_result();

    if ($user = $hasil->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: ../pages/dashboard.php");
            exit;
        }
    }

    $pesan = "Username atau password salah.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Perpustakaan</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="auth-page">
<section class="auth-card">
<h1>Login Perpustakaan</h1>
<p class="muted">Masuk untuk mengelola koleksi buku.</p>

<?php if ($pesan !== ""): ?>
<div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<form method="post">
<label for="username">Username</label>
<input id="username" type="text" name="username" maxlength="50"
       autocomplete="username" placeholder="Masukkan username" required>
<label for="password">Password</label>
<input id="password" type="password" name="password"
       autocomplete="current-password" placeholder="Masukkan password" required>
<button class="btn" type="submit">Login</button>
</form>

<p>Belum punya akun? <a href="register.php">Daftar</a></p>
</section>
</main>
</body>
</html>

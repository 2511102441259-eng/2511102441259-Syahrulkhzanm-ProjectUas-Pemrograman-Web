
<?php
require_once "../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == "" || strlen($password) < 6) {
        $pesan = "Isi username dan password minimal 6 karakter.";
    } else {
        $cek = $conn->prepare("SELECT id FROM users WHERE username=?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {
            $pesan = "Username sudah digunakan.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (username,password) VALUES (?,?)"
            );
            $stmt->bind_param("ss", $username, $hash);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $pesan = "Registrasi gagal.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register Perpustakaan</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="auth-page">
<section class="auth-card">
<h1>Daftar Akun</h1>
<p class="muted">Buat akun untuk mulai mengelola koleksi.</p>

<?php if ($pesan !== ""): ?>
<div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<form method="post">
<label for="username">Username</label>
<input id="username" type="text" name="username" maxlength="50"
       autocomplete="username" placeholder="Buat username" required>
<label for="password">Password</label>
<input id="password" type="password" name="password" minlength="6"
       autocomplete="new-password" placeholder="Minimal 6 karakter" required>
<button class="btn" type="submit">Daftar</button>
</form>

<p>Sudah punya akun? <a href="login.php">Login</a></p>
</section>
</main>
</body>
</html>

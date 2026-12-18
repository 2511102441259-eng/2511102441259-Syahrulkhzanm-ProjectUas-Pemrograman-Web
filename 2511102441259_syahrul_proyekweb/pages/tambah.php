
<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

$pesan = "";

$kategoriList = $conn->query(
    "SELECT * FROM kategori ORDER BY nama_kategori"
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $penerbit = trim($_POST["penerbit"] ?? "");
    $tahun = (int)($_POST["tahun"] ?? 0);
    $kategori_id = (int)($_POST["kategori_id"] ?? 0);

    if ($judul == "" || $penulis == "" ||
        $penerbit == "" || $tahun < 1000) {

        $pesan = "Lengkapi data dengan benar.";

    } elseif (!isset($_FILES["gambar"]) ||
              $_FILES["gambar"]["error"] !== UPLOAD_ERR_OK) {

        $pesan = "Silakan pilih gambar sampul buku.";

    } elseif ($_FILES["gambar"]["size"] > 2 * 1024 * 1024) {

        $pesan = "Ukuran gambar maksimal 2 MB.";

    } else {

        $tmp = $_FILES["gambar"]["tmp_name"];

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);

        $allowed = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($allowed[$mime])) {

            $pesan = "Format gambar harus JPG, PNG, atau WEBP.";

        } else {

            $gambar = bin2hex(random_bytes(16)) .
                      "." . $allowed[$mime];

            $uploadDir = __DIR__ . "/../assets/uploads";

            if (!is_dir($uploadDir) &&
                !mkdir($uploadDir, 0755, true) &&
                !is_dir($uploadDir)) {

                $pesan = "Folder penyimpanan gambar tidak dapat dibuat.";

            } elseif (move_uploaded_file(
                $tmp,
                $uploadDir . DIRECTORY_SEPARATOR . $gambar
            )) {

                $stmt = $conn->prepare(
                    "INSERT INTO buku
                    (judul, penulis, penerbit, tahun, gambar, kategori_id)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssisi",
                    $judul,
                    $penulis,
                    $penerbit,
                    $tahun,
                    $gambar,
                    $kategori_id
                );

                if ($stmt->execute()) {
                    header("Location: dashboard.php");
                    exit;
                }

                unlink($uploadDir . DIRECTORY_SEPARATOR . $gambar);
                $pesan = "Gagal menyimpan buku.";

            } else {
                $pesan = "Gagal mengunggah gambar.";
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
<title>Tambah Buku</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="topbar">
<div class="container nav">
<strong>Perpustakaan</strong>
<nav>
<a href="dashboard.php">Dashboard</a>
<a href="kategori.php">Kategori</a>
<a href="../auth/logout.php">Logout</a>
</nav>
</div>
</header>

<main class="container">
<section class="panel form-panel">

<h1>Tambah Buku</h1>

<?php if($pesan): ?>
<div class="alert"><?= e($pesan) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<label>Judul Buku</label>
<input type="text" name="judul" required>

<label>Penulis</label>
<input type="text" name="penulis" required>

<label>Penerbit</label>
<input type="text" name="penerbit" required>

<label>Tahun Terbit</label>
<input type="number" name="tahun" min="1000"
max="<?= date("Y")+1 ?>" required>

<label>Kategori</label>
<select name="kategori_id" required>
<option value="">Pilih kategori</option>

<?php while($k = $kategoriList->fetch_assoc()): ?>
<option value="<?= e($k["id"]) ?>">
<?= e($k["nama_kategori"]) ?>
</option>
<?php endwhile; ?>

</select>

<label>Gambar Sampul Buku</label>
<input type="file" name="gambar"
accept=".jpg,.jpeg,.png,.webp" required>

<button class="btn" type="submit">
Simpan Buku
</button>

<a class="btn secondary" href="dashboard.php">
Kembali
</a>

</form>
</section>
</main>

</body>
</html>

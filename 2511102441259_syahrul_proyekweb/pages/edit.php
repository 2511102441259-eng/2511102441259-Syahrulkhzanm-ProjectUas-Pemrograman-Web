
<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare("SELECT * FROM buku WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$buku = $stmt->get_result()->fetch_assoc();

if (!$buku) {
    die("Data buku tidak ditemukan.");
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

    $gambar = $buku["gambar"];
    $gambarBaru = null;

    if ($judul == "" || $penulis == "" ||
        $penerbit == "" || $tahun < 1000) {

        $pesan = "Lengkapi data dengan benar.";

    } else {

        if (isset($_FILES["gambar"]) &&
            $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["gambar"]["error"] !== UPLOAD_ERR_OK ||
                $_FILES["gambar"]["size"] > 2 * 1024 * 1024) {

                $pesan = "Upload gagal atau ukuran maksimal 2 MB.";

            } else {

                $mime = (new finfo(FILEINFO_MIME_TYPE))
                    ->file($_FILES["gambar"]["tmp_name"]);

                $allowed = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (!isset($allowed[$mime])) {
                    $pesan = "Format gambar tidak sesuai.";
                } else {

                    $gambarBaru = bin2hex(random_bytes(16)) .
                                  "." . $allowed[$mime];

                    $uploadDir = __DIR__ . "/../assets/uploads";

                    if (!is_dir($uploadDir) &&
                        !mkdir($uploadDir, 0755, true) &&
                        !is_dir($uploadDir)) {
                        $pesan = "Folder penyimpanan gambar tidak dapat dibuat.";
                    } elseif (move_uploaded_file(
                        $_FILES["gambar"]["tmp_name"],
                        $uploadDir . DIRECTORY_SEPARATOR . $gambarBaru
                    )) {
                        $gambar = $gambarBaru;
                    } else {
                        $pesan = "Gagal mengunggah gambar.";
                    }
                }
            }
        }

        if ($pesan === "") {

            $up = $conn->prepare(
                "UPDATE buku SET
                judul=?, penulis=?, penerbit=?,
                tahun=?, gambar=?, kategori_id=?
                WHERE id=?"
            );

            $up->bind_param(
                "sssisii",
                $judul,
                $penulis,
                $penerbit,
                $tahun,
                $gambar,
                $kategori_id,
                $id
            );

            if ($up->execute()) {

                $uploadDir = __DIR__ . "/../assets/uploads";
                if ($gambarBaru && $buku["gambar"] &&
                    is_file($uploadDir . DIRECTORY_SEPARATOR . $buku["gambar"])) {
                    unlink($uploadDir . DIRECTORY_SEPARATOR . $buku["gambar"]);
                }

                header("Location: dashboard.php");
                exit;

            } else {

                if ($gambarBaru) {
                    unlink($uploadDir . DIRECTORY_SEPARATOR . $gambarBaru);
                }

                $pesan = "Gagal memperbarui data buku.";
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
<title>Edit Buku</title>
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

<h1>Edit Buku</h1>

<?php if($pesan): ?>
<div class="alert"><?= e($pesan) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<label>Judul Buku</label>
<input type="text" name="judul"
value="<?= e($_POST["judul"] ?? $buku["judul"]) ?>" required>

<label>Penulis</label>
<input type="text" name="penulis"
value="<?= e($_POST["penulis"] ?? $buku["penulis"]) ?>" required>

<label>Penerbit</label>
<input type="text" name="penerbit"
value="<?= e($_POST["penerbit"] ?? $buku["penerbit"]) ?>" required>

<label>Tahun Terbit</label>
<input type="number" name="tahun"
value="<?= e($_POST["tahun"] ?? $buku["tahun"]) ?>"
min="1000" max="<?= date("Y")+1 ?>" required>

<label>Kategori</label>
<select name="kategori_id" required>

<?php while($k = $kategoriList->fetch_assoc()): ?>
<option value="<?= e($k["id"]) ?>"
<?= (int)$buku["kategori_id"] === (int)$k["id"]
? "selected" : "" ?>>
<?= e($k["nama_kategori"]) ?>
</option>
<?php endwhile; ?>

</select>

<label>Ganti Sampul (Opsional)</label>
<input type="file" name="gambar"
accept=".jpg,.jpeg,.png,.webp">

<button class="btn" type="submit">
Simpan Perubahan
</button>

<a class="btn secondary" href="dashboard.php">
Kembali
</a>

</form>
</section>
</main>

</body>
</html>

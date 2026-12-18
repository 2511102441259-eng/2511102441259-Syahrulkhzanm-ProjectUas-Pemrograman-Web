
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama_kategori"] ?? "");

    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO kategori (nama_kategori) VALUES (?)"
        );

        $stmt->bind_param("s", $nama);

        if ($stmt->execute()) {
            header("Location: kategori.php");
            exit;
        } else {
            $pesan = "Kategori gagal ditambahkan.";
        }
    }
}

if (isset($_GET["hapus"])) {

    $id = (int)$_GET["hapus"];

    $stmt = $conn->prepare(
        "DELETE FROM kategori WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: kategori.php");
    exit;
}

$list = $conn->query(
    "SELECT k.id, k.nama_kategori,
    COUNT(b.id) AS jumlah
    FROM kategori k
    LEFT JOIN buku b ON b.kategori_id=k.id
    GROUP BY k.id
    ORDER BY k.nama_kategori"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kategori Buku</title>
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

<h1>Kelola Kategori</h1>

<?php if($pesan): ?>
<div class="alert"><?= e($pesan) ?></div>
<?php endif; ?>

<form method="post">

<label>Nama Kategori Baru</label>

<input type="text"
name="nama_kategori"
required
maxlength="100"
placeholder="Contoh: Komputer">

<button class="btn" type="submit">
Tambah Kategori
</button>

</form>
</section>

<section class="panel">

<h2>Daftar Kategori</h2>

<div class="table-wrap">
<table>

<thead>
<tr>
<th>Nama Kategori</th>
<th>Jumlah Buku</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($r = $list->fetch_assoc()): ?>

<tr>
<td><?= e($r["nama_kategori"]) ?></td>
<td><?= e($r["jumlah"]) ?></td>

<td>
<a class="danger"
href="kategori.php?hapus=<?= e($r["id"]) ?>"
onclick="return confirm('Hapus kategori ini?')">
Hapus
</a>
</td>
</tr>

<?php endwhile; ?>

</tbody>
</table>
</div>
</section>
</main>

</body>
</html>

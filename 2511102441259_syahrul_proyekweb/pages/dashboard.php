
<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

$cari = trim($_GET["cari"] ?? "");
$kategori = (int)($_GET["kategori"] ?? 0);

$sql = "SELECT b.*, k.nama_kategori
        FROM buku b
        LEFT JOIN kategori k ON b.kategori_id = k.id
        WHERE (b.judul LIKE ? OR b.penulis LIKE ?)";

$like = "%" . $cari . "%";

if ($kategori > 0) {
    $sql .= " AND b.kategori_id = ?";
}

$sql .= " ORDER BY b.id DESC";

$stmt = $conn->prepare($sql);

if ($kategori > 0) {
    $stmt->bind_param("ssi", $like, $like, $kategori);
} else {
    $stmt->bind_param("ss", $like, $like);
}

$stmt->execute();
$buku = $stmt->get_result();

$kategoriList = $conn->query(
    "SELECT * FROM kategori ORDER BY nama_kategori"
);

$totalBuku = $conn->query(
    "SELECT COUNT(*) AS jumlah FROM buku"
)->fetch_assoc()["jumlah"];

$totalKategori = $conn->query(
    "SELECT COUNT(*) AS jumlah FROM kategori"
)->fetch_assoc()["jumlah"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Perpustakaan</title>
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

<div class="welcome">
<div>
<h1>Dashboard</h1>
<p>Selamat datang, <?= e($_SESSION["username"]) ?>.</p>
</div>
<a class="btn" href="tambah.php">+ Tambah Buku</a>
</div>

<div class="stats">
<div class="stat">
<span>Total Buku</span>
<strong><?= e($totalBuku) ?></strong>
</div>

<div class="stat">
<span>Total Kategori</span>
<strong><?= e($totalKategori) ?></strong>
</div>
</div>

<section class="panel">
<h2>Daftar Buku</h2>

<form class="search" method="get">

<input name="cari"
placeholder="Cari judul atau penulis..."
value="<?= e($cari) ?>">

<select name="kategori">
<option value="0">Semua kategori</option>

<?php while($k = $kategoriList->fetch_assoc()): ?>
<option value="<?= e($k["id"]) ?>"
<?= $kategori == (int)$k["id"] ? "selected" : "" ?>>
<?= e($k["nama_kategori"]) ?>
</option>
<?php endwhile; ?>

</select>

<button class="btn">Cari</button>
<a class="btn secondary" href="dashboard.php">Reset</a>

</form>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>Gambar</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if ($buku->num_rows === 0): ?>
<tr>
<td colspan="7">Belum ada data buku.</td>
</tr>
<?php endif; ?>

<?php while($row = $buku->fetch_assoc()): ?>

<tr>
<td>
<?php if($row["gambar"]): ?>
<img class="cover"
src="../assets/uploads/<?= e($row["gambar"]) ?>"
alt="Sampul buku">
<?php else: ?>
-
<?php endif; ?>
</td>

<td><?= e($row["judul"]) ?></td>
<td><?= e($row["penulis"]) ?></td>
<td><?= e($row["penerbit"]) ?></td>
<td><?= e($row["tahun"]) ?></td>
<td><?= e($row["nama_kategori"] ?? "-") ?></td>

<td class="actions">
<a href="edit.php?id=<?= e($row["id"]) ?>">Edit</a>

<a class="danger"
href="hapus.php?id=<?= e($row["id"]) ?>"
onclick="return confirm('Yakin ingin menghapus buku ini?')">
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

<footer>
© <?= date("Y") ?> Sistem Informasi Perpustakaan
</footer>

</body>
</html>

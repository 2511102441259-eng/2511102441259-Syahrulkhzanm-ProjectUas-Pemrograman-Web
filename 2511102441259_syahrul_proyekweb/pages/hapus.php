
<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare(
    "SELECT gambar FROM buku WHERE id=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if ($data) {

    $del = $conn->prepare(
        "DELETE FROM buku WHERE id=?"
    );

    $del->bind_param("i", $id);
    $del->execute();

    $uploadPath = __DIR__ . "/../assets/uploads/" . basename($data["gambar"] ?? "");
    if ($data["gambar"] && is_file($uploadPath)) {

        unlink($uploadPath);
    }
}

header("Location: dashboard.php");
exit;
?>

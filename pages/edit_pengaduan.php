<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

if (($_SESSION['role'] ?? '') !== 'mahasiswa') {
    exit("Akses ditolak!");
}

$id = (int) ($_GET['id'] ?? 0);
$user_id = $_SESSION['id'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$stmt = mysqli_prepare($conn,
    "SELECT * FROM pengaduan
    WHERE id = ? AND user_id = ? AND status = 'Pending'");

mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    exit("Pengaduan tidak dapat diedit!");
}

if (isset($_POST['simpan'])) {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        exit("Permintaan tidak valid!");
    }

    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);

    if ($judul === "" || $isi === "" || strlen($judul) > 150) {
        exit("Data tidak valid!");
    }

    $stmt = mysqli_prepare($conn,
        "UPDATE pengaduan SET judul = ?, isi = ?
        WHERE id = ? AND user_id = ? AND status = 'Pending'");

    mysqli_stmt_bind_param($stmt, "ssii",
        $judul, $isi, $id, $user_id);

    mysqli_stmt_execute($stmt);

    header("Location: riwayat.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Edit Pengaduan</h1>
</header>

<main>
    <section>
        <form method="POST">

            <input type="hidden" name="csrf"
                value="<?= htmlspecialchars($_SESSION['csrf']); ?>">

            <label>Judul</label><br>

            <input type="text" name="judul"
                value="<?= htmlspecialchars($data['judul']); ?>"
                maxlength="150" required>

            <br><br>

            <label>Isi Pengaduan</label><br>

            <textarea name="isi" rows="5" required><?= htmlspecialchars($data['isi']); ?></textarea>

            <br><br>

            <button name="simpan">Simpan</button>
            <a href="riwayat.php">Batal</a>

        </form>
    </section>
</main>
</body>
</html>
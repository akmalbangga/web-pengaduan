<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        exit("Permintaan tidak valid!");
    }

    $nama = trim($_POST['nama'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if (isset($_POST['tambah']) && $nama !== "") {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO kategori (nama_kategori) VALUES (?)");

            mysqli_stmt_bind_param($stmt, "s", $nama);

        } elseif (isset($_POST['edit']) && $nama !== "") {
            $stmt = mysqli_prepare($conn,
                "UPDATE kategori SET nama_kategori = ? WHERE id = ?");

            mysqli_stmt_bind_param($stmt, "si", $nama, $id);

        } elseif (isset($_POST['hapus'])) {
            $stmt = mysqli_prepare($conn,
                "DELETE FROM kategori WHERE id = ?");

            mysqli_stmt_bind_param($stmt, "i", $id);

        } else {
            exit("Data tidak valid!");
        }

        mysqli_stmt_execute($stmt);

        header("Location: kategori.php");
        exit;

    } catch (mysqli_sql_exception $e) {
        $error = "Kategori sudah ada atau masih digunakan!";
    }
}

$data = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Kategori Pengaduan</h1>
</header>

<nav>
    <a href="../index.php">Kembali</a>
</nav>

<main>
    <section>

        <h2>Tambah Kategori</h2>

        <p><?= htmlspecialchars($error); ?></p>

        <form method="POST">
            <input type="hidden" name="csrf"
                value="<?= htmlspecialchars($_SESSION['csrf']); ?>">

            <input type="text" name="nama"
                placeholder="Nama kategori" maxlength="100" required>

            <button name="tambah">Tambah</button>
        </form>

        <h2>Daftar Kategori</h2>

        <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <form method="POST">
                <input type="hidden" name="csrf"
                    value="<?= htmlspecialchars($_SESSION['csrf']); ?>">

                <input type="hidden" name="id"
                    value="<?= $row['id']; ?>">

                <input type="text" name="nama"
                    value="<?= htmlspecialchars($row['nama_kategori']); ?>"
                    maxlength="100" required>

                <button name="edit">Simpan</button>

                <button name="hapus" formnovalidate
                    onclick="return confirm('Hapus kategori?')">
                    Hapus
                </button>
            </form>

        <?php endwhile; ?>

    </section>
</main>

<footer>Sistem Pengaduan Mahasiswa</footer>

</body>
</html>
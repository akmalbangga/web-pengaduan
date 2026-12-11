<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Update status dan tanggapan
if (isset($_POST['simpan'])) {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        exit("Permintaan tidak valid!");
    }

    $id = (int) $_POST['id'];
    $status = $_POST['status'];
    $tanggapan = trim($_POST['tanggapan']);

    if (!in_array($status, ['Pending', 'Diproses', 'Selesai'], true)) {
        exit("Status tidak valid!");
    }

    $stmt = mysqli_prepare($conn,
        "UPDATE pengaduan
        SET status = ?, tanggapan = ?
        WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "ssi",
        $status, $tanggapan, $id);

    mysqli_stmt_execute($stmt);

    header("Location: kelola_pengaduan.php");
    exit;
}

// Menampilkan seluruh pengaduan
$cari = trim($_GET['cari'] ?? '');
$filter = $_GET['filter'] ?? '';
$keyword = "%" . $cari . "%";

$stmt = mysqli_prepare($conn,
    "SELECT pengaduan.*, users.nama, kategori.nama_kategori
    FROM pengaduan
    JOIN users ON pengaduan.user_id = users.id
    JOIN kategori ON pengaduan.kategori_id = kategori.id
    WHERE (pengaduan.judul LIKE ? OR users.nama LIKE ?)
    AND (? = '' OR pengaduan.status = ?)
    ORDER BY pengaduan.id DESC");

mysqli_stmt_bind_param($stmt, "ssss",
    $keyword, $keyword, $filter, $filter);

mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Kelola Pengaduan</h1>
</header>

<nav>
    <a href="../index.php">Kembali</a>
</nav>

<main>
    <section style="margin-bottom: 20px;">
    <form method="GET">

        <input type="text" name="cari"
            placeholder="Cari pengaduan..."
            value="<?= htmlspecialchars($cari); ?>">

        <select name="filter">
            <option value="">Semua Status</option>

            <?php foreach (['Pending', 'Diproses', 'Selesai'] as $s) : ?>

                <option value="<?= $s; ?>"
                    <?= $filter === $s ? 'selected' : ''; ?>>
                    <?= $s; ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button>Cari</button>
        <a href="kelola_pengaduan.php">Reset</a>

    </form>
</section>
    

    <?php while ($row = mysqli_fetch_assoc($data)) : ?>

        <section style="margin-bottom: 20px;">

            <h2><?= htmlspecialchars($row['judul']); ?></h2>

            <p>Pelapor: <?= htmlspecialchars($row['nama']); ?></p>

            <p>Kategori: <?= htmlspecialchars($row['nama_kategori']); ?></p>

            <p><?= htmlspecialchars($row['isi']); ?></p>

            <?php if (!empty($row['foto'])) : ?>

                <img src="../assets/uploads/<?= htmlspecialchars($row['foto']); ?>"
                     width="150" alt="Bukti pengaduan">

            <?php endif; ?>

            <form method="POST">

                <input type="hidden" name="csrf"
                    value="<?= htmlspecialchars($_SESSION['csrf']); ?>">

                <input type="hidden" name="id"
                    value="<?= $row['id']; ?>">

                <label>Status</label><br>

                <select name="status">

                    <?php foreach (['Pending', 'Diproses', 'Selesai'] as $status) : ?>

                        <option value="<?= $status; ?>"
                            <?= $row['status'] === $status ? 'selected' : ''; ?>>
                            <?= $status; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <br><br>

                <label>Tanggapan Admin</label><br>

                <textarea name="tanggapan" rows="4"><?= htmlspecialchars($row['tanggapan'] ?? ''); ?></textarea>

                <br><br>

                <button name="simpan">Simpan</button>

            </form>

        </section>

    <?php endwhile; ?>

</main>

<footer>Sistem Pengaduan Mahasiswa</footer>

</body>
</html>
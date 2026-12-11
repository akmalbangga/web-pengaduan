<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

if (($_SESSION['role'] ?? '') !== 'mahasiswa') {
    header("Location: ../index.php");
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$error = "";

if (isset($_POST['kirim'])) {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        exit("Permintaan tidak valid!");
    }

    $user_id = $_SESSION['id'];
    $kategori = (int) $_POST['kategori'];
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $foto = null;

    try {
        if ($judul === "" || $isi === "" || $kategori < 1) {
            throw new Exception("Lengkapi data pengaduan!");
        }

        // Upload bukti foto
        $file = $_FILES['foto'];

        if ($file['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Upload gagal!");
            }

            $ext = strtolower(pathinfo(
                $file['name'], PATHINFO_EXTENSION
            ));

            $mime = mime_content_type($file['tmp_name']);

            if (!in_array($ext, ['jpg', 'jpeg', 'png']) ||
                !in_array($mime, ['image/jpeg', 'image/png'])) {
                throw new Exception("Foto harus JPG atau PNG!");
            }

            if ($file['size'] > 2097152) {
                throw new Exception("Ukuran foto maksimal 2 MB!");
            }

            $foto = bin2hex(random_bytes(16)) . "." . $ext;

            if (!move_uploaded_file(
                $file['tmp_name'],
                __DIR__ . "/../assets/uploads/" . $foto
            )) {
                throw new Exception("Gagal menyimpan foto!");
            }
        }

        $stmt = mysqli_prepare($conn,
            "INSERT INTO pengaduan
            (user_id, kategori_id, judul, isi, foto)
            VALUES (?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "iisss",
            $user_id, $kategori, $judul, $isi, $foto);

        mysqli_stmt_execute($stmt);

        header("Location: ../index.php");
        exit;

    } catch (Exception $e) {
        if ($foto !== null && is_file(__DIR__ . "/../assets/uploads/" . $foto)) {
            unlink(__DIR__ . "/../assets/uploads/" . $foto);
        }

        $error = $e instanceof mysqli_sql_exception
            ? "Gagal menyimpan pengaduan!"
            : $e->getMessage();
    }
}

$data = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Buat Pengaduan</h1>
</header>

<nav>
    <a href="../index.php">Kembali</a>
</nav>

<main>
    <section>

        <p><?= htmlspecialchars($error); ?></p>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf"
                value="<?= htmlspecialchars($_SESSION['csrf']); ?>">

            <label>Kategori</label><br>

            <select name="kategori" required>
                <option value="">Pilih kategori</option>

                <?php while ($row = mysqli_fetch_assoc($data)) : ?>

                    <option value="<?= $row['id']; ?>">
                        <?= htmlspecialchars($row['nama_kategori']); ?>
                    </option>

                <?php endwhile; ?>
            </select>

            <br><br>

            <label>Judul Pengaduan</label><br>
            <input type="text" name="judul" maxlength="150" required>

            <br><br>

            <label>Isi Pengaduan</label><br>
            <textarea name="isi" rows="5" required></textarea>

            <br><br>

            <label>Bukti Foto (Opsional)</label><br>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png">

            <br><br>

            <button name="kirim">Kirim Pengaduan</button>

        </form>

    </section>
</main>

<footer>Sistem Pengaduan Mahasiswa</footer>

</body>
</html>
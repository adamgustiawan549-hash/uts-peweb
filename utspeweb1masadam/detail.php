
<?php
require_once "config/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Informasi tidak ditemukan.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM informasi WHERE id = ?");
$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Informasi tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Informasi | PT Digital Nusantara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #102b50;
        }

        .navbar-brand {
            font-weight: bold;
            color: white;
        }

        .detail-container {
            max-width: 850px;
            margin: 60px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .detail-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        footer {
            background: #102b50;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            PT DIGITAL NUSANTARA
        </a>

        <a href="index.php" class="btn btn-outline-light">
            Kembali ke Home
        </a>
    </div>
</nav>

<div class="container">

    <div class="detail-container">

        <span class="badge bg-primary mb-3">
            <?= htmlspecialchars($data['kategori']); ?>
        </span>

        <h2 class="fw-bold mb-3">
            <?= htmlspecialchars($data['judul']); ?>
        </h2>

        <?php if (!empty($data['gambar'])): ?>
            <img
                src="assets/images/<?= htmlspecialchars($data['gambar']); ?>"
                class="detail-image"
                alt="Gambar informasi"
            >
        <?php endif; ?>

        <h5 class="fw-bold">Ringkasan Informasi</h5>

        <p class="text-muted">
            <?= nl2br(htmlspecialchars($data['ringkasan'])); ?>
        </p>

        <hr>

        <h5 class="fw-bold">Detail Informasi</h5>

        <p style="line-height: 1.8;">
            <?= nl2br(htmlspecialchars($data['isi'])); ?>
        </p>

        <a href="index.php#informasi" class="btn btn-primary mt-3">
            Kembali ke Informasi
        </a>

    </div>

</div>

<footer>
    <p class="mb-0">
        &copy;Copyright by NPM_NAMA MAHASISWA_KELAS
    </p>
    <small>PT Digital Nusantara</small>
</footer>

</body>
</html>

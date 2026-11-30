
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/database.php";

$nama = $_SESSION["nama"] ?? "Pengguna";

// Menghitung jumlah informasi
$totalInformasi = $conn->query(
    "SELECT COUNT(*) FROM informasi"
)->fetchColumn();

// Menghitung jumlah kategori
$totalKategori = $conn->query(
    "SELECT COUNT(DISTINCT kategori) FROM informasi"
)->fetchColumn();

// Mengambil informasi terbaru
$stmt = $conn->query(
    "SELECT * FROM informasi ORDER BY id DESC LIMIT 5"
);
$informasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - PT Digital Nusantara</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f5fa;
    color: #263247;
}

.sidebar {
    position: fixed;
    width: 245px;
    height: 100vh;
    background: #14213d;
    color: white;
    padding: 28px 18px;
}

.brand {
    font-size: 21px;
    font-weight: bold;
    padding: 0 12px 35px;
}

.brand span {
    color: #65b5ff;
}

.menu-title {
    color: #91a0b8;
    font-size: 11px;
    margin: 20px 12px 12px;
    letter-spacing: 1px;
}

.menu a {
    display: block;
    color: #d5deed;
    text-decoration: none;
    padding: 14px 15px;
    margin-bottom: 7px;
    border-radius: 9px;
    font-size: 14px;
    transition: .2s;
}

.menu a:hover,
.menu a.active {
    background: #28518b;
    color: white;
}

.logout {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
}

.logout a {
    display: block;
    background: #d94848;
    color: white;
    text-decoration: none;
    text-align: center;
    padding: 13px;
    border-radius: 9px;
}

.main {
    margin-left: 245px;
    padding: 30px 38px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 15px;
}

.topbar h2 {
    font-size: 25px;
}

.topbar p {
    color: #8590a3;
    font-size: 13px;
    margin-top: 7px;
}

.profile {
    background: white;
    padding: 12px 18px;
    border-radius: 12px;
    box-shadow: 0 3px 15px #00000008;
    font-size: 14px;
}

.welcome {
    background: linear-gradient(120deg, #17447e, #3278bc);
    color: white;
    padding: 32px;
    border-radius: 16px;
    margin-bottom: 28px;
}

.welcome h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

.welcome p {
    color: #dceaff;
    line-height: 1.6;
}

.section-title {
    font-size: 19px;
    margin-bottom: 18px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}

.stat-card {
    background: white;
    padding: 23px;
    border-radius: 14px;
    box-shadow: 0 3px 15px #00000008;
    border-left: 4px solid #3683cf;
}

.stat-card .icon {
    font-size: 25px;
    margin-bottom: 13px;
}

.stat-card h3 {
    font-size: 29px;
    margin-bottom: 7px;
}

.stat-card p {
    color: #8993a5;
    font-size: 13px;
}

.content-card {
    background: white;
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 3px 15px #00000008;
    margin-bottom: 25px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 500px;
}

th, td {
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid #edf0f5;
    font-size: 13px;
}

th {
    color: #8590a3;
    background: #f8faff;
}

.category {
    background: #e8f2ff;
    color: #2868a8;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
}

.quick-menu {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.quick-menu a {
    text-decoration: none;
    color: #263247;
    background: #f7f9fc;
    padding: 19px;
    border-radius: 11px;
    transition: .2s;
    font-size: 13px;
    line-height: 1.5;
}

.quick-menu a:hover {
    background: #e7f1ff;
    transform: translateY(-3px);
}

.quick-menu strong {
    display: block;
    margin-bottom: 7px;
    font-size: 14px;
}

footer {
    text-align: center;
    color: #929bad;
    font-size: 12px;
    padding: 25px 0;
}

@media(max-width: 800px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .logout {
        position: static;
        margin-top: 20px;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .quick-menu {
        grid-template-columns: 1fr;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        DIGITAL<span> NUSANTARA.</span>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="dashboard.php" class="active">▦ &nbsp; Dashboard</a>
        <a href="index.php#tentang">◈ &nbsp; Tentang Kami</a>
        <a href="index.php#informasi">▤ &nbsp; Informasi Perusahaan</a>
    </nav>

    <div class="menu-title">PENGATURAN</div>

    <nav class="menu">
        <a href="#akun">◉ &nbsp; Akun Saya</a>
    </nav>

    <div class="logout">
        <<a href="logout.php" onclick="return confirmLogout(event)">
    Logout
</a>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Dashboard</h2>
            <p>Panel informasi dan aktivitas perusahaan</p>
        </div>

        <div class="profile">
            👤 <?php echo e($nama); ?>
        </div>
    </header>

    <section class="welcome">
        <h1>Selamat Datang, <?php echo e($nama); ?>! 👋</h1>
        <p>
            Selamat datang di halaman dashboard PT Digital Nusantara.
            Pantau informasi dan aktivitas perusahaan melalui halaman ini.
        </p>
    </section>

    <h3 class="section-title">Ringkasan Perusahaan</h3>

    <section class="stats">

        <div class="stat-card">
            <div class="icon">📊</div>
            <h3><?php echo $totalInformasi; ?></h3>
            <p>Total Informasi Perusahaan</p>
        </div>

        <div class="stat-card">
            <div class="icon">📁</div>
            <h3><?php echo $totalKategori; ?></h3>
            <p>Total Kategori Informasi</p>
        </div>

    </section>

    <section class="content-card">
        <h3 class="section-title">Informasi Terbaru</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kategori</th>
                        <th>Judul Informasi</th>
                        <th>Ringkasan</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (count($informasi) > 0): ?>
                    <?php foreach ($informasi as $index => $item): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td>
                            <span class="category">
                                <?php echo e($item["kategori"]); ?>
                            </span>
                        </td>
                        <td><?php echo e($item["judul"]); ?></td>
                        <td><?php echo e($item["ringkasan"]); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">Belum ada informasi.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="content-card" id="akun">
        <h3 class="section-title">Menu Cepat</h3>

        <div class="quick-menu">
            <a href="index.php#tentang">
                <strong>🏢 Tentang Kami</strong>
                Kenali profil perusahaan.
            </a>

            <a href="index.php#informasi">
                <strong>📢 Informasi Perusahaan</strong>
                Lihat informasi terbaru.
            </a>

            <a href="#akun">
                <strong>👤 Akun Saya</strong>
                Nama: <?php echo e($nama); ?>
            </a>
        </div>
    </section>

    <footer>
        © Copyright by Mas Adam Gustiawan_242011013_TIFRP24F 
    </footer>

</main>
<script>
function confirmLogout(event) {
    const yakin = confirm("Apakah kamu yakin ingin logout?");

    if (yakin) {
        return true;
    } else {
        event.preventDefault();
        return false;
    }
}
</script>
</body>
</html>


<?php
require_once "config/database.php";

$stmt = $conn->query("SELECT * FROM informasi ORDER BY id DESC LIMIT 6");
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
<title>PT Digital Nusantara | Company Profile</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    scroll-behavior: smooth;
}

body {
    font-family: Arial, sans-serif;
    color: #172b4d;
    background: #ffffff;
}

nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 8%;
    background: white;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 3px 15px #0000000a;
}

.logo {
    font-size: 21px;
    font-weight: bold;
    color: #153c70;
}

.logo span {
    color: #3788d8;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 27px;
}

.nav-links a {
    text-decoration: none;
    color: #526078;
    font-size: 14px;
    font-weight: 600;
}

.nav-links a:hover {
    color: #2678c8;
}

.login-btn {
    background: #1767b2;
    color: white !important;
    padding: 12px 22px;
    border-radius: 8px;
}

.hero {
    min-height: 570px;
    padding: 100px 8%;
    display: flex;
    align-items: center;
    background:
        radial-gradient(circle at 85% 30%, #3e82c5 0, transparent 30%),
        linear-gradient(120deg, #10294d, #174d83);
    color: white;
}

.hero-content {
    max-width: 720px;
}

.hero-label {
    display: inline-block;
    background: #ffffff20;
    border: 1px solid #ffffff40;
    padding: 10px 17px;
    border-radius: 30px;
    font-size: 12px;
    letter-spacing: 1px;
    margin-bottom: 25px;
}

.hero h1 {
    font-size: clamp(36px, 5vw, 58px);
    line-height: 1.15;
    margin-bottom: 23px;
}

.hero h1 span {
    color: #76c1ff;
}

.hero p {
    color: #d4e5f8;
    font-size: 16px;
    line-height: 1.8;
    max-width: 570px;
    margin-bottom: 30px;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 13px;
}

.btn-primary,
.btn-outline {
    display: inline-block;
    text-decoration: none;
    padding: 15px 24px;
    border-radius: 8px;
    font-weight: bold;
    font-size: 14px;
}

.btn-primary {
    background: #4ba3f2;
    color: white;
}

.btn-outline {
    border: 1px solid #ffffff80;
    color: white;
}

.section {
    padding: 85px 8%;
}

.section-heading {
    text-align: center;
    max-width: 650px;
    margin: 0 auto 45px;
}

.section-heading span {
    color: #2681cf;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
}

.section-heading h2 {
    font-size: 32px;
    margin: 12px 0;
}

.section-heading p {
    color: #7c8798;
    line-height: 1.7;
}

.about {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 55px;
}

.about-visual {
    min-height: 320px;
    border-radius: 18px;
    background: linear-gradient(140deg, #d7eaff, #eef5ff);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 30px;
}

.about-visual div {
    font-size: 65px;
}

.about-visual h3 {
    font-size: 22px;
    margin-top: 12px;
    color: #194879;
}

.about-text span {
    color: #2780cb;
    font-weight: bold;
    font-size: 12px;
    letter-spacing: 2px;
}

.about-text h2 {
    font-size: 32px;
    line-height: 1.3;
    margin: 14px 0;
}

.about-text p {
    color: #778397;
    line-height: 1.9;
    font-size: 14px;
}

.services {
    background: #f5f8fc;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.service-card {
    background: white;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 5px 25px #18375b0a;
    transition: .2s;
}

.service-card:hover {
    transform: translateY(-6px);
}

.service-icon {
    font-size: 32px;
    margin-bottom: 18px;
}

.service-card h3 {
    margin-bottom: 12px;
    font-size: 18px;
}

.service-card p {
    color: #8490a1;
    font-size: 13px;
    line-height: 1.8;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.info-card {
    background: white;
    border: 1px solid #e8edf4;
    border-radius: 13px;
    overflow: hidden;
    transition: .2s;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px #18375b12;
}

.info-card-body {
    padding: 23px;
}

.info-card small {
    color: #267bc5;
    font-weight: bold;
}

.info-card h3 {
    font-size: 17px;
    margin: 12px 0;
}

.info-card p {
    font-size: 13px;
    color: #7c8798;
    line-height: 1.7;
}

.info-card a {
    display: inline-block;
    color: #247bc5;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    margin-top: 17px;
}

.empty {
    text-align: center;
    color: #8490a1;
    grid-column: 1 / -1;
}

.cta {
    margin: 20px 8% 85px;
    padding: 50px 30px;
    background: linear-gradient(120deg, #143b68, #287fc0);
    color: white;
    text-align: center;
    border-radius: 17px;
}

.cta h2 {
    font-size: 29px;
    margin-bottom: 14px;
}

.cta p {
    color: #d5e8fb;
    margin-bottom: 25px;
    line-height: 1.7;
}

footer {
    background: #10243e;
    color: white;
    padding: 40px 8%;
    text-align: center;
}

footer p {
    color: #b5c4d7;
    font-size: 13px;
    margin-top: 10px;
}

@media(max-width: 800px) {
    nav {
        flex-direction: column;
        gap: 18px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .about {
        grid-template-columns: 1fr;
    }

    .service-grid,
    .info-grid {
        grid-template-columns: 1fr;
    }

    .hero {
        min-height: 470px;
        padding: 75px 7%;
    }

    .section {
        padding: 65px 7%;
    }
}
</style>
</head>

<body>

<nav>
    <div class="logo">DIGITAL<span> NUSANTARA.</span></div>

    <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="#layanan">Layanan</a>
        <a href="#informasi">Informasi</a>
        <a href="login.php" class="login-btn">Login</a>
    </div>
</nav>

<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-label">WELCOME TO DIGITAL NUSANTARA</div>

        <h1>
            Membangun Masa Depan
            <span>Melalui Inovasi Digital.</span>
        </h1>

        <p>
            PT Digital Nusantara hadir untuk memberikan informasi,
            layanan, dan solusi perusahaan yang profesional,
            terpercaya, serta berorientasi pada perkembangan teknologi.
        </p>

        <div class="hero-buttons">
            <a href="#tentang" class="btn-primary">Jelajahi Perusahaan</a>
            <a href="#informasi" class="btn-outline">Lihat Informasi</a>
        </div>
    </div>
</section>

<section class="section" id="tentang">
    <div class="about">

        <div class="about-visual">
            <div>
                <div>🏢</div>
                <h3>PT Digital Nusantara</h3>
                <p>Innovation • Integrity • Excellence</p>
            </div>
        </div>

        <div class="about-text">
            <span>TENTANG PERUSAHAAN</span>
            <h2>Mengenal Lebih Dekat PT Digital Nusantara</h2>

            <p>
                PT Digital Nusantara merupakan perusahaan yang
                berkomitmen menghadirkan informasi dan pelayanan
                berkualitas. Kami mengutamakan profesionalisme,
                inovasi, dan kepercayaan dalam setiap kegiatan perusahaan.
            </p>
        </div>

    </div>
</section>

<section class="section services" id="layanan">

    <div class="section-heading">
        <span>APA YANG KAMI LAKUKAN</span>
        <h2>Layanan Perusahaan</h2>
        <p>
            Kami menyediakan informasi dan layanan yang membantu
            pengunjung mengenal perusahaan lebih dekat.
        </p>
    </div>

    <div class="service-grid">

        <div class="service-card">
            <div class="service-icon">📊</div>
            <h3>Informasi Perusahaan</h3>
            <p>Akses informasi terbaru mengenai kegiatan dan perkembangan perusahaan.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">💼</div>
            <h3>Profil Perusahaan</h3>
            <p>Kenali visi, misi, dan profil perusahaan melalui halaman resmi kami.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">🌐</div>
            <h3>Layanan Digital</h3>
            <p>Pengelolaan informasi perusahaan melalui sistem berbasis website.</p>
        </div>

    </div>
</section>

<section class="section" id="informasi">

    <div class="section-heading">
        <span>UPDATE TERBARU</span>
        <h2>Informasi Perusahaan</h2>
        <p>
            Temukan berita dan informasi terbaru dari PT Digital Nusantara.
        </p>
    </div>

    <div class="info-grid">

        <?php if (count($informasi) > 0): ?>
            <?php foreach ($informasi as $item): ?>

                <article class="info-card">
                    <div class="info-card-body">

                        <small><?php echo e($item["kategori"]); ?></small>

                        <h3><?php echo e($item["judul"]); ?></h3>

                        <p>
                            <?php echo e($item["ringkasan"]); ?>
                        </p>

                        <a href="detail.php?id=<?php echo (int)$item["id"]; ?>">
                            Baca Selengkapnya →
                        </a>

                    </div>
                </article>

            <?php endforeach; ?>
        <?php else: ?>

            <p class="empty">Belum ada informasi tersedia.</p>

        <?php endif; ?>

    </div>
</section>

<section class="cta">
    <h2>Ingin Mengenal Perusahaan Lebih Dekat?</h2>
    <p>
        Jelajahi informasi dan berbagai aktivitas PT Digital Nusantara.
    </p>
    <a href="login.php" class="btn-primary">Masuk ke Akun</a>
</section>

<footer>
    <h3>PT DIGITAL NUSANTARA</h3>
    <p>Website Company Profile dan Informasi Perusahaan.</p>
    <p>© Copyright by Mas Adam Gustiawan_242011013_TIFRP24F</p>
</footer>

</body>
</html>

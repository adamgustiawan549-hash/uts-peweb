
<?php
session_start();
require_once "config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || $username === "" || $email === "" || $password === "" || $konfirmasi === "") {
        $error = "Semua kolom wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter!";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sama!";
    } else {
        $cek = $conn->prepare(
            "SELECT id FROM users WHERE username = ? OR email = ?"
        );
        $cek->execute([$username, $email]);

        if ($cek->fetch()) {
            $error = "Username atau email sudah digunakan!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (nama, username, email, password)
                 VALUES (?, ?, ?, ?)"
            );

            if ($stmt->execute([$nama, $username, $email, $hash])) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Registrasi gagal. Silakan coba kembali!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - PT Digital Nusantara</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
            background: linear-gradient(135deg, #071b3a, #1256a0, #2584d8);
        }

        .register-container {
            width: 100%;
            max-width: 1000px;
            min-height: 650px;
            display: flex;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }

        .register-left {
            width: 42%;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            background: linear-gradient(145deg, #09264e, #1269b5);
        }

        .logo {
            font-size: 48px;
            margin-bottom: 25px;
        }

        .register-left h1 {
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .register-left p {
            color: #d8e8fa;
            font-size: 14px;
            line-height: 1.8;
        }

        .benefits {
            margin-top: 30px;
        }

        .benefits div {
            margin-bottom: 15px;
            font-size: 14px;
            color: #e4efff;
        }

        .register-right {
            width: 58%;
            padding: 45px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-right h2 {
            color: #102b50;
            font-size: 29px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #7b8797;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #243b5a;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dce3ec;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #1674ca;
            box-shadow: 0 0 0 3px rgba(22,116,202,0.12);
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(90deg, #1269b5, #2584d8);
            transition: 0.3s;
            margin-top: 5px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(18,105,181,0.3);
        }

        .error {
            background: #fff0f0;
            color: #c62828;
            border: 1px solid #ffcaca;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #68778a;
        }

        .login-link a,
        .back-home a {
            color: #1269b5;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover,
        .back-home a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            margin-top: 22px;
            color: #a0aaba;
            font-size: 11px;
        }

        @media (max-width: 750px) {
            .register-container {
                max-width: 480px;
                flex-direction: column;
            }

            .register-left,
            .register-right {
                width: 100%;
            }

            .register-left {
                padding: 35px 30px;
            }

            .register-left h1 {
                font-size: 24px;
            }

            .register-right {
                padding: 35px 30px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-left">
        <div class="logo">🏢</div>

        <h1>Bergabung Bersama Kami!</h1>

        <p>
            Buat akun Anda dan nikmati kemudahan
            mengakses informasi perusahaan PT Digital Nusantara
            melalui satu platform.
        </p>

        <div class="benefits">
            <div>✓ Registrasi mudah dan cepat</div>
            <div>✓ Akses informasi perusahaan</div>
            <div>✓ Kelola akun secara praktis</div>
        </div>
    </div>

    <div class="register-right">

        <h2>Buat Akun Baru</h2>
        <p class="subtitle">
            Lengkapi data berikut untuk membuat akun.
        </p>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="<?= htmlspecialchars($_POST["nama"] ?? "") ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Buat username"
                    value="<?= htmlspecialchars($_POST["username"] ?? "") ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="contoh@email.com"
                    value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label for="konfirmasi">Konfirmasi Password</label>
                <input
                    type="password"
                    id="konfirmasi"
                    name="konfirmasi"
                    placeholder="Ulangi password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </div>

        <div class="back-home">
            <a href="index.php">← Kembali ke Halaman Utama</a>
        </div>

        <div class="footer">
            © Copyright by Mas Adam Gustiawan_242011013_TIFRP24F 
        </div>

    </div>

</div>

</body>
</html>

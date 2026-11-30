
<?php
session_start();
require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nama"] = $user["nama"];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password yang kamu masukkan salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT Digital Nusantara</title>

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
            padding: 25px;
            background: linear-gradient(135deg, #071b3a, #1256a0, #2584d8);
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            display: flex;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }

        .login-left {
            width: 45%;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            background: linear-gradient(145deg, #09264e, #1269b5);
        }

        .logo {
            font-size: 42px;
            margin-bottom: 25px;
        }

        .login-left h1 {
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .login-left p {
            color: #d8e8fa;
            line-height: 1.8;
            font-size: 14px;
        }

        .login-right {
            width: 55%;
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            color: #102b50;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #7b8797;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #243b5a;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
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

        .btn-login {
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
        }

        .btn-login:hover {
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
            margin-bottom: 20px;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #68778a;
        }

        .register-link a {
            color: #1269b5;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 18px;
        }

        .back-home a {
            color: #1269b5;
            font-size: 14px;
            text-decoration: none;
        }

        .back-home a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #a0aaba;
            font-size: 11px;
        }

        @media (max-width: 700px) {
            .login-container {
                max-width: 450px;
                flex-direction: column;
            }

            .login-left,
            .login-right {
                width: 100%;
            }

            .login-left {
                padding: 35px 30px;
            }

            .login-left h1 {
                font-size: 24px;
            }

            .login-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-left">
        <div class="logo">🏢</div>
        <h1>PT Digital Nusantara</h1>
        <p>
            Selamat datang kembali! Masuk ke akun Anda
            untuk mengakses informasi dan layanan perusahaan
            melalui sistem informasi PT Digital Nusantara.
        </p>
    </div>

    <div class="login-right">
        <h2>Selamat Datang!</h2>
        <p class="subtitle">Silakan login menggunakan akun Anda.</p>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                Login Sekarang
            </button>
        </form>

        <div class="register-link">
            Belum punya akun?
            <a href="register.php">Daftar Sekarang</a>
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


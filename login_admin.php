
<?php
session_start();

require_once __DIR__ . '/koneksi.php';

// Jika admin sudah login, langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("
                SELECT id, username, password
                FROM admin_users
                WHERE username = ?
                LIMIT 1
            ");

            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                header('Location: admin.php');
                exit;

            } else {
                $error = 'Username atau password salah.';
            }

        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan saat mengakses database. Periksa tabel admin_users.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - PPDB SMK PGRI 2 Ponorogo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #123d70, #287dcc);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            padding: 38px;
            box-shadow: 0 15px 45px rgba(0,0,0,.18);
        }

        .login-icon {
            width: 80px;
            height: 80px;
            border-radius: 22px;
            background: #e8f1ff;
            color: #1769c2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin: 0 auto 20px;
        }

        .login-title {
            color: #123d70;
            font-weight: 800;
        }

        .form-label {
            font-weight: 600;
            color: #34445a;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-login {
            background: #1769c2;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #10549e;
            color: white;
        }

        .back-link {
            color: #1769c2;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="text-center">

            <div class="login-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h3 class="login-title">ADMIN PPDB</h3>

            <p class="text-secondary mb-4">
                SMK PGRI 2 Ponorogo
                <br>
                Silakan login untuk mengakses dashboard.
            </p>

        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login_admin.php">

            <div class="mb-3">
                <label class="form-label">Username</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="<?= htmlspecialchars($username) ?>"
                        required
                        autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        onclick="lihatPassword()">
                        <i class="bi bi-eye" id="ikonPassword"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                LOGIN SEKARANG
            </button>

        </form>

        <div class="text-center mt-4">
            <a href="index.php" class="back-link">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Beranda
            </a>
        </div>

    </div>

    <div class="text-center text-white mt-4">
        <small>
            © 2026 PPDB SMK PGRI 2 Ponorogo
        </small>
    </div>

</div>

<script>
function lihatPassword() {
    const password = document.getElementById('password');
    const ikon = document.getElementById('ikonPassword');

    if (password.type === 'password') {
        password.type = 'text';
        ikon.classList.remove('bi-eye');
        ikon.classList.add('bi-eye-slash');
    } else {
        password.type = 'password';
        ikon.classList.remove('bi-eye-slash');
        ikon.classList.add('bi-eye');
    }
}
</script>

</body>
</html>

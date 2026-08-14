<?php
// ============================================
// FILE: index.php
// FUNGSI: Halaman login utama
// ============================================

require_once 'koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Proses login saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        // Cari user di database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Login berhasil
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            // Update last_login
            $update = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $update->execute([$user['id']]);
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <span class="logo-icon">🔐</span>
            <h1>Admin</h1>
        </div>
        <p class="subtitle">Silakan login untuk melanjutkan</p>

        <form method="POST" action="" id="loginForm">
            <div class="input-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Masukkan username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    autofocus
                    required
                >
                <span class="input-icon">👤</span>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Masukkan password"
                    required
                >
                <span class="input-icon">🔑</span>
                <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
            </div>

            <button type="submit" class="btn-login">
                <span class="btn-text">Login</span>
                <span class="btn-loader" style="display:none;">⏳</span>
            </button>
        </form>

        <?php if ($error): ?>
            <div class="error-message show">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <p>🔑 Demo Akun:</p>
            <div class="credentials">
                <span><strong>admin</strong> / admin123</span>
            </div>
        </div>

        <p class="footer-text">&copy; <?= date('Y') ?> Login System</p>
    </div>

    <script src="script.js"></script>
</body>
</html>
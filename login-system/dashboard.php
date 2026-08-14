<?php
// ============================================
// FILE: dashboard.php
// FUNGSI: Halaman setelah login berhasil
// ============================================

require_once 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>🔐 Admin</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="#" class="active">📊 Dashboard</a>
                <a href="#">👥 Users</a>
                <a href="#">📝 Posts</a>
                <a href="#">⚙️ Settings</a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php" class="btn-logout">🚪 Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="user-info">
                    <span class="user-avatar">👤</span>
                    <div>
                        <strong><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?></strong>
                        <small><?= htmlspecialchars($_SESSION['role'] ?? 'user') ?></small>
                    </div>
                </div>
                <div class="datetime">📅 <?= date('l, d F Y') ?></div>
            </header>

            <div class="content">
                <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?>! 👋</h1>
                <p class="welcome-text">Anda berhasil login ke sistem admin panel.</p>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📊</div>
                        <div>
                            <h3>Total Users</h3>
                            <p class="stat-number">1,234</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📝</div>
                        <div>
                            <h3>Total Posts</h3>
                            <p class="stat-number">567</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">💬</div>
                        <div>
                            <h3>Comments</h3>
                            <p class="stat-number">89</p>
                        </div>
                    </div>
                </div>

                <!-- Detail User -->
                <div class="user-detail-card">
                    <h3>👤 Detail User</h3>
                    <table class="user-table">
                        <tr><td><strong>Username</strong></td><td>: <?= htmlspecialchars($user['username'] ?? '-') ?></td></tr>
                        <tr><td><strong>Email</strong></td><td>: <?= htmlspecialchars($user['email'] ?? '-') ?></td></tr>
                        <tr><td><strong>Full Name</strong></td><td>: <?= htmlspecialchars($user['full_name'] ?? '-') ?></td></tr>
                        <tr><td><strong>Role</strong></td><td>: <?= htmlspecialchars($user['role'] ?? '-') ?></td></tr>
                        <tr><td><strong>Last Login</strong></td><td>: <?= htmlspecialchars($user['last_login'] ?? 'Belum pernah') ?></td></tr>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
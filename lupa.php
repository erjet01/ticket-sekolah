<?php
session_start();

// Redirect jika sudah login
if(isset($_SESSION['siswa'])) { header("Location: siswa/dashboard.php"); exit; }
if(isset($_SESSION['admin'])) { header("Location: admin/dashboard.php"); exit; }

$pesan = "";

if (isset($_POST['lupa'])) {
    $identitas = trim($_POST['identitas']);
    // Menampilkan pesan untuk menemui admin ketika tombol ditekan
    $pesan = "Halo <strong>" . htmlspecialchars($identitas) . "</strong>, <br>Silakan menemui <strong>Admin</strong> untuk mereset atau mengubah password Anda.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password - E-Tiket</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #2563EB, #1E40AF); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: sans-serif; }
        .login-card { background: white; padding: 40px; border-radius: 24px; width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .btn-login { background: #2563EB; color: white; font-weight: 600; border-radius: 12px; padding: 12px; width: 100%; border: none; transition: 0.3s; }
        .btn-login:hover { background: #1D4ED8; }
        .btn-back { background: #F8FAFC; color: #475569; font-weight: 600; border-radius: 12px; padding: 12px; width: 100%; border: 1px solid #E2E8F0; transition: 0.3s; display: block; text-align: center; text-decoration: none; }
        .btn-back:hover { background: #E2E8F0; color: #1E293B; }
    </style>
</head>
<body>
<div class="login-card">
    <h3 class="fw-bold text-center mb-4">Lupa Password</h3>
    
    <?php if($pesan): ?>
        <div class="alert alert-warning py-3 text-center small mb-4">
            <?= $pesan ?>
        </div>
    <?php else: ?>
        <p class="text-muted small text-center mb-4">Masukkan Username/NISN Anda untuk meminta bantuan reset password.</p>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="form-label text-muted small fw-bold">Masukkan Username/NISN</label>
            <input type="text" name="identitas" class="form-control" placeholder="Username atau NISN" required>
        </div>
        
        <button type="submit" name="lupa" class="btn-login mb-3">Minta Bantuan</button>
        <a href="login.php" class="btn-back">Kembali ke Login</a>
    </form>
</div>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
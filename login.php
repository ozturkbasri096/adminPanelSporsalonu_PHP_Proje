<?php
session_start();
require_once 'includes/fonksiyonlar.php';

if (isset($_SESSION['giris_yapti']) && $_SESSION['giris_yapti'] === true) {
    header("Location: index.php");
    exit;
}

$hata = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici = trim($_POST['kullanici_adi'] ?? '');
    $parola = $_POST['parola'] ?? '';

    if ($kullanici === '' || $parola === '') {
        $hata = "Kullanıcı adı ve parola alanları boş bırakılamaz.";
    } else {
        $sonuc = verileriOku('data/admin.json');
        if (!$sonuc['basari']) {
            $hata = $sonuc['hata'];
        } else {
            $admin = $sonuc['veri'];
            if ($kullanici === $admin['kullanici_adi'] && password_verify($parola, $admin['parola_hash'])) {
                session_regenerate_id(true);
                $_SESSION['giris_yapti'] = true;
                $_SESSION['kullanici_adi'] = $admin['kullanici_adi'];
                header("Location: index.php");
                exit;
            } else {
                $hata = "Kullanıcı adı veya parola hatalı.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - Spor Salonu Admin Yönetim Sistemi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container" style="max-width: 420px; margin-top: 60px;">
    <div class="card">
        <div class="topbar">
            <h2>Admin Girişi</h2>
            <button type="button" id="temaDegistir" class="btn btn-secondary">🌙 Koyu Tema</button>
        </div>
        <p>Spor Salonu Yönetim Paneline erişmek için giriş yapın.</p>

        <?php if ($hata !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label>Kullanıcı Adı</label>
            <input type="text" name="kullanici_adi" required placeholder="">

            <label>Parola</label>
            <input type="password" name="parola" required placeholder="••••••">

            <button type="submit" class="btn" style="width: 100%;">Giriş Yap</button>
        </form>
    </div>
</div>
<script src="assets/app.js"></script>
</body>
</html>
<?php
require_once 'includes/auth_kontrol.php';
require_once 'includes/fonksiyonlar.php';

$veriDosyasi = 'data/uyeler.json';
$hatalar = [];
$izinliPaketler = ['1 Aylık', '3 Aylık', '6 Aylık', '12 Aylık'];
$izinliDurumlar = ['Aktif', 'Pasif'];

$adSoyad = '';
$telefon = '';
$paket = '1 Aylık';
$ucret = '';
$durum = 'Aktif';
$kayitTarihi = date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adSoyad = trim($_POST['ad_soyad'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $paket = $_POST['paket'] ?? '';
    $ucret = trim($_POST['ucret'] ?? '');
    $durum = $_POST['durum'] ?? '';
    $kayitTarihi = trim($_POST['kayit_tarihi'] ?? '');

    // PHP Doğrulama Kontrolleri
    if ($adSoyad === '') {
        $hatalar[] = "Ad Soyad alanı boş bırakılamaz.";
    }
    if ($telefon === '' || !preg_match('/^[0-9]{10,11}$/', $telefon)) {
        $hatalar[] = "Telefon numarası 10 veya 11 haneli rakamlardan oluşmalıdır (Örn: 05551234567).";
    }
    if (!in_array($paket, $izinliPaketler, true)) {
        $hatalar[] = "Geçersiz üyelik paketi seçildi.";
    }
    if ($ucret === '' || !is_numeric($ucret) || (float)$ucret <= 0) {
        $hatalar[] = "Ücret alanı 0'dan büyük sayısal bir değer olmalıdır.";
    }
    if (!in_array($durum, $izinliDurumlar, true)) {
        $hatalar[] = "Geçersiz üyelik durumu seçildi.";
    }
    if ($kayitTarihi === '') {
        $hatalar[] = "Kayıt tarihi boş bırakılamaz.";
    }

    if (empty($hatalar)) {
        $okumaSonucu = verileriOku($veriDosyasi);
        if (!$okumaSonucu['basari']) {
            $hatalar[] = $okumaSonucu['hata'];
        } else {
            $uyeler = $okumaSonucu['veri'];
            $uyeler[] = [
                'id' => uniqid('uye_'),
                'ad_soyad' => $adSoyad,
                'telefon' => $telefon,
                'paket' => $paket,
                'ucret' => (float)$ucret,
                'durum' => $durum,
                'kayit_tarihi' => $kayitTarihi
            ];

            if (verileriKaydet($veriDosyasi, $uyeler)) {
                header("Location: index.php?durum=eklendi");
                exit;
            } else {
                $hatalar[] = "Kayıt dosyaya kaydedilirken hata oluştu.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Üye Ekle - Spor Salonu Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container" style="max-width: 600px;">
    <div class="card">
        <div class="topbar">
            <h2>Yeni Üye Ekle</h2>
            <a href="index.php" class="btn btn-secondary">← Listeye Dön</a>
        </div>

        <?php if (!empty($hatalar)): ?>
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 18px;">
                    <?php foreach ($hatalar as $h): ?>
                        <li><?= htmlspecialchars($h) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="uye_ekle.php">
            <label>Ad Soyad *</label>
            <input type="text" name="ad_soyad" required value="<?= htmlspecialchars($adSoyad) ?>">

            <label>Telefon *</label>
            <input type="text" name="telefon" required placeholder="05551234567" value="<?= htmlspecialchars($telefon) ?>">

            <label>Üyelik Paketi *</label>
            <select name="paket">
                <?php foreach ($izinliPaketler as $p): ?>
                    <option value="<?= $p ?>" <?= $paket === $p ? 'selected' : '' ?>><?= $p ?></option>
                <?php endforeach; ?>
            </select>

            <label>Ücret (₺) *</label>
            <input type="number" step="0.01" min="1" name="ucret" required value="<?= htmlspecialchars($ucret) ?>">

            <label>Durum *</label>
            <select name="durum">
                <?php foreach ($izinliDurumlar as $d): ?>
                    <option value="<?= $d ?>" <?= $durum === $d ? 'selected' : '' ?>><?= $d ?></option>
                <?php endforeach; ?>
            </select>

            <label>Kayıt Tarihi *</label>
            <input type="date" name="kayit_tarihi" required value="<?= htmlspecialchars($kayitTarihi) ?>">

            <button type="submit" class="btn" style="width: 100%;">Üyeyi Kaydet</button>
        </form>
    </div>
</div>
<script src="assets/app.js"></script>
</body>
</html>
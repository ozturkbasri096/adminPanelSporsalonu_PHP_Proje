<?php
require_once 'includes/auth_kontrol.php';
require_once 'includes/fonksiyonlar.php';

$veriDosyasi = 'data/uyeler.json';
$hatalar = [];
$izinliPaketler = ['1 Aylık', '3 Aylık', '6 Aylık', '12 Aylık'];
$izinliDurumlar = ['Aktif', 'Pasif'];

$id = trim($_GET['id'] ?? $_POST['id'] ?? '');
$okumaSonucu = verileriOku($veriDosyasi);
$seciliUye = null;

if (!$okumaSonucu['basari']) {
    $hatalar[] = $okumaSonucu['hata'];
} else {
    foreach ($okumaSonucu['veri'] as $uye) {
        if ($uye['id'] === $id) {
            $seciliUye = $uye;
            break;
        }
    }
    if ($seciliUye === null) {
        $hatalar[] = "Düzenlenmek istenen üye kaydı bulunamadı.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $seciliUye !== null && empty($hatalar)) {
    $adSoyad = trim($_POST['ad_soyad'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $paket = $_POST['paket'] ?? '';
    $ucret = trim($_POST['ucret'] ?? '');
    $durum = $_POST['durum'] ?? '';
    $kayitTarihi = trim($_POST['kayit_tarihi'] ?? '');

    if ($adSoyad === '') {
        $hatalar[] = "Ad Soyad alanı boş bırakılamaz.";
    }
    if ($telefon === '' || !preg_match('/^[0-9]{10,11}$/', $telefon)) {
        $hatalar[] = "Telefon numarası 10 veya 11 haneli rakamlardan oluşmalıdır.";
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

    // Form alanlarını güncel tut
    $seciliUye['ad_soyad'] = $adSoyad;
    $seciliUye['telefon'] = $telefon;
    $seciliUye['paket'] = $paket;
    $seciliUye['ucret'] = (float)$ucret;
    $seciliUye['durum'] = $durum;
    $seciliUye['kayit_tarihi'] = $kayitTarihi;

    if (empty($hatalar)) {
        $uyeler = $okumaSonucu['veri'];
        foreach ($uyeler as $index => $uye) {
            if ($uye['id'] === $id) {
                $uyeler[$index] = $seciliUye;
                break;
            }
        }

        if (verileriKaydet($veriDosyasi, $uyeler)) {
            header("Location: index.php?durum=guncellendi");
            exit;
        } else {
            $hatalar[] = "Güncelleme dosyaya kaydedilirken hata oluştu.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Üye Düzenle - Spor Salonu Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container" style="max-width: 600px;">
    <div class="card">
        <div class="topbar">
            <h2>Üye Bilgilerini Düzenle</h2>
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

        <?php if ($seciliUye !== null): ?>
            <form method="POST" action="uye_duzenle.php?id=<?= urlencode($seciliUye['id']) ?>">
                <input type="hidden" name="id" value="<?= htmlspecialchars($seciliUye['id']) ?>">

                <label>Kayıt Kimliği (Değiştirilemez)</label>
                <input type="text" disabled value="<?= htmlspecialchars($seciliUye['id']) ?>">

                <label>Ad Soyad *</label>
                <input type="text" name="ad_soyad" required value="<?= htmlspecialchars($seciliUye['ad_soyad']) ?>">

                <label>Telefon *</label>
                <input type="text" name="telefon" required value="<?= htmlspecialchars($seciliUye['telefon']) ?>">

                <label>Üyelik Paketi *</label>
                <select name="paket">
                    <?php foreach ($izinliPaketler as $p): ?>
                        <option value="<?= $p ?>" <?= $seciliUye['paket'] === $p ? 'selected' : '' ?>><?= $p ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Ücret (₺) *</label>
                <input type="number" step="0.01" min="1" name="ucret" required value="<?= htmlspecialchars((string)$seciliUye['ucret']) ?>">

                <label>Durum *</label>
                <select name="durum">
                    <?php foreach ($izinliDurumlar as $d): ?>
                        <option value="<?= $d ?>" <?= $seciliUye['durum'] === $d ? 'selected' : '' ?>><?= $d ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Kayıt Tarihi *</label>
                <input type="date" name="kayit_tarihi" required value="<?= htmlspecialchars($seciliUye['kayit_tarihi']) ?>">

                <button type="submit" class="btn" style="width: 100%;">Değişiklikleri Kaydet</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<script src="assets/app.js"></script>
</body>
</html>
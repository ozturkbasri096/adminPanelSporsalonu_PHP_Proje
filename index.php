<?php
require_once 'includes/auth_kontrol.php';
require_once 'includes/fonksiyonlar.php';

$veriDosyasi = 'data/uyeler.json';
$basariMesaji = '';
$hataMesaji = '';

// Bildirim mesajlarını URL parametresinden al
if (isset($_GET['durum'])) {
    if ($_GET['durum'] === 'eklendi') $basariMesaji = "Yeni üye kaydı başarıyla eklendi.";
    if ($_GET['durum'] === 'guncellendi') $basariMesaji = "Üye bilgileri başarıyla güncellendi.";
    if ($_GET['durum'] === 'silindi') $basariMesaji = "Seçilen üye kaydı başarıyla silindi.";
}

// Verileri oku
$okumaSonucu = verileriOku($veriDosyasi);
$uyeler = $okumaSonucu['basari'] ? $okumaSonucu['veri'] : [];
if (!$okumaSonucu['basari']) {
    $hataMesaji = $okumaSonucu['hata'];
}

// Silme İşlemi (Sadece POST ile ve JSON dosyası sağlamsa çalışır)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sil_id'])) {
    if (!$okumaSonucu['basari']) {
        $hataMesaji = "Veri dosyası okunamadığı için silme işlemi durduruldu.";
    } else {
        $silinecekId = trim($_POST['sil_id']);
        $bulundu = false;
        $yeniListe = [];

        foreach ($uyeler as $uye) {
            if ($uye['id'] === $silinecekId) {
                $bulundu = true;
                continue;
            }
            $yeniListe[] = $uye;
        }

        if (!$bulundu) {
            $hataMesaji = "Silinmek istenen üye kaydı bulunamadı. Veri değiştirilmedi.";
        } elseif (verileriKaydet($veriDosyasi, $yeniListe)) {
            header("Location: index.php?durum=silindi");
            exit;
        } else {
            $hataMesaji = "Kayıt silinirken dosyaya yazma hatası oluştu.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Spor Salonu Admin Yönetim Sistemi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <div class="card topbar">
        <div>
            <h2 style="margin: 0;">Spor Salonu Admin Yönetim Sistemi</h2>
            <small>Hoş geldiniz, <strong><?= htmlspecialchars($_SESSION['kullanici_adi']) ?></strong></small>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <button type="button" id="temaDegistir" class="btn btn-secondary">🌙 Koyu Tema</button>
            <a href="uye_ekle.php" class="btn">+ Yeni Üye Ekle</a>
            <a href="logout.php" class="btn btn-danger">Çıkış Yap</a>
        </div>
    </div>

    <?php if ($basariMesaji !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($basariMesaji) ?></div>
    <?php endif; ?>

    <?php if ($hataMesaji !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($hataMesaji) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="topbar">
            <h3 style="margin: 0;">Üye Listesi</h3>
            <div style="width: 220px;">
                <label for="durumFiltre" style="font-size: 13px;">Üyelik Durumu Filtresi (Kayıtlı Tercih):</label>
                <select id="durumFiltre" style="margin-bottom: 0;">
                    <option value="Tümü">Tümü</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Pasif">Pasif</option>
                </select>
            </div>
        </div>

        <?php if ($okumaSonucu['basari'] && count($uyeler) === 0): ?>
            <p style="margin-top: 20px;">Henüz kayıtlı üye eklenmedi. Yeni kayıt eklemek için yukarıdaki butonu kullanabilirsiniz.</p>
        <?php elseif (count($uyeler) > 0): ?>
            <table id="uyelerTablosu">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ad Soyad</th>
                        <th>Telefon</th>
                        <th>Paket</th>
                        <th>Ücret</th>
                        <th>Durum</th>
                        <th>Kayıt Tarihi</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($uyeler as $uye): ?>
                        <tr class="veri-satiri" data-durum="<?= htmlspecialchars($uye['durum']) ?>">
                            <td><code><?= htmlspecialchars($uye['id']) ?></code></td>
                            <td><?= htmlspecialchars($uye['ad_soyad']) ?></td>
                            <td><?= htmlspecialchars($uye['telefon']) ?></td>
                            <td><?= htmlspecialchars($uye['paket']) ?></td>
                            <td><?= number_format((float)$uye['ucret'], 2, ',', '.') ?> ₺</td>
                            <td><?= htmlspecialchars($uye['durum']) ?></td>
                            <td><?= htmlspecialchars($uye['kayit_tarihi']) ?></td>
                            <td style="display: flex; gap: 6px;">
                                <a href="uye_duzenle.php?id=<?= urlencode($uye['id']) ?>" class="btn btn-secondary">Düzenle</a>
                                <form method="POST" action="index.php" onsubmit="return confirm('Bu üyeyi silmek istediğinize emin misiniz?');" style="margin: 0;">
                                    <input type="hidden" name="sil_id" value="<?= htmlspecialchars($uye['id']) ?>">
                                    <button type="submit" class="btn btn-danger">Sil</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p id="filtreBosMesaj" style="display: none; margin-top: 16px;">Seçilen filtreye uygun kayıt bulunamadı.</p>
        <?php endif; ?>
    </div>
</div>
<script src="assets/app.js"></script>
</body>
</html>




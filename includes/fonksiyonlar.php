<?php

function verileriOku($dosyaYolu) {
    if (!file_exists($dosyaYolu)) {
        return ['basari' => false, 'hata' => 'Veri dosyası bulunamadı.'];
    }

    $icerik = file_get_contents($dosyaYolu);
    if ($icerik === false) {
        return ['basari' => false, 'hata' => 'Veri dosyası okunamadı.'];
    }

    $veriler = json_decode($icerik, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($veriler)) {
        return ['basari' => false, 'hata' => 'JSON veri formatı bozuk! Mevcut veri korundu.'];
    }

    return ['basari' => true, 'veri' => $veriler];
}

function verileriKaydet($dosyaYolu, $veriler) {
    $json = json_encode($veriler, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }
    return file_put_contents($dosyaYolu, $json, LOCK_EX) !== false;
}
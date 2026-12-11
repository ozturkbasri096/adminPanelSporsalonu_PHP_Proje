Spor Salonu Admin Yönetim Sistemi (PHP CRUD Uygulaması)

Bu proje, İnternet Programcılığı II dersi kapsamında geliştirilmiş; verileri JSON dosyalarında kalıcı olarak saklayan, oturum yönetimine ve kullanıcı doğrulamasına sahip bir spor salonu üye yönetim panelidir.

=>ÖZELLİKLER:

CRUD İşlemleri: Yeni üye ekleme, kayıtlı üyeleri listeleme, mevcut üye bilgilerini düzenleme ve üye silme (POST isteği ile güvenli silme).

Kalıcı Veri Saklama: Üye ve yönetici kayıtları harici bir veritabanına ihtiyaç duymadan JSON dosyalarında (data/uyeler.json ve data/admin.json) tutulur.

Kimlik Doğrulama ve Oturum Yönetimi: password_hash ile şifrelenmiş parola saklama, password_verify ile giriş doğrulama, session_regenerate_id ile oturum güvenliği ve çıkış işlemi.

Sunucu Taraflı Veri Doğrulama: Ad soyad, telefon formatı (10-11 hane), izin verilen paket/durum seçenekleri, pozitif ücret değeri ve kayıt tarihi kontrolleri PHP tarafında doğrulanır.

Kullanıcı Bildirimleri: Başarılı işlemler, doğrulama hataları, boş kayıt listesi ve filtre sonucu bulunamaması durumları için anlaşılır uyarı mesajları.

localStorage Tercih Yönetimi: Kullanıcının seçtiği tema tercihi (Açık/Koyu tema) ve üyelik durumu filtresi (Tümü/Aktif/Pasif) tarayıcıda saklanır ve sayfa yeniden açıldığında otomatik uygulanır.

=>Kurulum ve Yerel Ortamda Çalıştırma (XAMPP)

Proje klasörünü bilgisayarınızda XAMPP'ın kurulu olduğu dizindeki htdocs klasörünün içine kopyalayın:

C:\xampp\htdocs\spor-salonu-admin


XAMPP Control Panel uygulamasını açın ve Apache modülünü başlatın (Start). (Veriler JSON dosyalarında tutulduğu için MySQL başlatılmasına gerek yoktur.)

Tarayıcınızı açın ve aşağıdaki adrese gidin:

http://localhost/spor-salonu-admin/login.php


(Not: Varsayılan 80 portu yerine farklı bir port kullanıyorsanız adresi http://localhost:PORT/spor-salonu-admin/login.php şeklinde güncelleyin.)

📂 Proje Dizin Yapısı ve Veri Dosyaları

spor-salonu-admin/
├── assets/
│   ├── app.js               # localStorage tema/filtre yönetimi ve arayüz etkileşimleri
│   └── style.css            # Uygulama stil dosyası
├── data/
│   ├── admin.json           # Yönetici kullanıcı adı ve hashlenmiş parola kaydı
│   └── uyeler.json          # Üye kayıtlarının tutulduğu kalıcı JSON veri dosyası
├── includes/
│   ├── auth_kontrol.php     # Oturum (Session) erişim kontrolü
│   └── fonksiyonlar.php     # JSON okuma ve güvenli yazma yardımcı fonksiyonları
├── index.php                # Ana panel, üye listeleme, filtreleme ve silme işlemleri
├── login.php                # Yönetici giriş ekranı
├── logout.php               # Oturum sonlandırma ve çıkış işlemi
├── uye_ekle.php             # Yeni üye ekleme formu ve PHP doğrulamaları
├── uye_duzenle.php          # Mevcut üye bilgilerini güncelleme sayfası
└── README.md                # Proje tanıtım ve çalıştırma dokümantasyonu


=> Demo Giriş Bilgileri

Sistemi test etmek için tanımlanmış deneme hesabı bilgileri:

Kullanıcı Adı: admin

Parola: admin123

=> localStorage Kullanımı ve Bilinen Notlar

Saklanan Tercihler: Arayüzdeki Koyu/Açık Tema seçimi ile üye tablosundaki Üyelik Durumu Filtresi tercihi localStorage üzerinde tutulur. Güvenlik gereği parola, parola hashi veya oturum bilgisi localStorage içinde saklanmaz.

Çalışma Ortamı Notu: PHP sunucu taraflı bir dil olduğu için uygulama GitHub Pages üzerinde doğrudan çalıştırılamaz; yerel sunucu (XAMPP/MAMP veya PHP dahili sunucusu) üzerinden çalıştırılmalıdır.

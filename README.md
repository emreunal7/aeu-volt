# AEU-VOLT — EV Şarj İstasyonu ve Dijital Cüzdan Yönetim Sistemi (Laravel 13 & Design Patterns)

**Öğrenci:** Ali Emre Ünal  
**Öğrenci No:** 2500006284  
**Üniversite / Bölüm:** İstanbul Kültür Üniversitesi — Bilgisayar Programcılığı  
**Ders:** İnternet Programcılığı — Tasarım Desenleri (Design Patterns) ve Laravel Uygulaması

---

## Proje Hakkında
Bu proje, **Tesla** (*Model Y, Model 3*) ve **Škoda** (*Enyaq, Elroq*) gibi elektrikli araç sürücülerinin şarj işlemlerini, dijital cüzdan bakiyelerini ve otomatik bildirimlerini yöneten bir **Laravel 13 + MySQL** web uygulamasıdır. Projede **4 tasarım deseni + Dependency Injection** birlikte uygulanmış ve aynı problem **Pattern'siz (`if/elseif`)** çözümle canlı olarak karşılaştırılmıştır.

## Uygulanan Tasarım Desenleri ve Klasör Yapısı

| Desen / Yaklaşım | Klasör / Dosya | Çözdüğü Problem |
| :--- | :--- | :--- |
| **Strategy Pattern** | `app/Patterns/Strategy/` | AC Standart (`7 TL/kWh`), DC Süper Hızlı (`11 TL/kWh`) ve Gece Ekonomik (`5 TL/kWh`) tarifelerini `if/else` yığını olmadan hesaplar. |
| **Factory Method Pattern** | `app/Patterns/Factory/` | Sürücünün tercihine göre `AracEkraniBildirim`, `SmsBildirim` veya `MobilBildirim` nesnesini tek merkezden (`BildirimFabrikasi`) üretir. |
| **Observer Pattern** | `app/Patterns/Observer/SarjIslemiObserver.php` | `sarj_islemleri` tablosuna yeni kayıt eklendiği anda otomatik tetiklenir; sürücünün cüzdan bakiyesini düşürür ve `bildirim_kayitlari` tablosuna mesaj yazar. |
| **Repository Pattern & DI** | `app/Patterns/Repository/` & `AppServiceProvider.php` | Veritabanı (MySQL / Eloquent) sorgularını Controller'dan ayırır; `SarjController` bağımlılığı `__construct` üzerinden enjekte alır. |
| **Karşılaştırmalı Analiz** | `app/Comparison/PatternsizSarjHesaplayici.php` | Aynı tarife/bildirim probleminin Pattern kullanılmadan (`if/elseif`) çözümünü `/karsilastirma` ekranında Strategy çözümüyle kıyaslar. |

---

## Kurulum ve Çalıştırma Talimatları (XAMPP / MySQL)

### 1. Projeyi Klonlayın ve Bağımlılıkları Kurun
```bash
git clone https://github.com/emreunal7/aeu-volt.git
cd aeu-volt
composer install
```

### 2. Ortam Ayarlarını (`.env`) Hazırlayın
Güvenlik kuralları gereği `.env` dosyası depoda paylaşılmamıştır:
```bash
cp .env.example .env
php artisan key:generate
```
`.env` dosyasındaki MySQL bilgilerinin XAMPP ayarlarınızla eşleştiğini doğrulayın (`DB_DATABASE=ev_sarj_db`, `DB_USERNAME=root`, `DB_PASSWORD=`).

### 3. Veritabanını Oluşturun (2 Alternatif Yol)
* **Yol A — Laravel Migration & Seeder (Önerilen):**  
  `phpMyAdmin` üzerinde `ev_sarj_db` adlı boş bir veritabanı oluşturup çalıştırın:
  ```bash
  php artisan migrate --seed
  ```
* **Yol B — Hazır SQL İçe Aktarma (`phpMyAdmin`):**  
  `phpMyAdmin` üzerinde `ev_sarj_db` veritabanını oluşturup `database/ev_sarj_db.sql` dosyasını **İçe Aktar (Import)** sekmesinden yükleyebilirsiniz.

### 4. Uygulamayı Başlatın
```bash
php artisan serve
```
* **Ana Şarj Paneli:** `http://127.0.0.1:8000`
* **Kod Karşılaştırma Ekranı:** `http://127.0.0.1:8000/karsilastirma`

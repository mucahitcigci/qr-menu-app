# QR Menü Uygulaması

- **Müşteri Menüsü:** [Menüyü Görüntüle](http://sidkiustabingol.com/qr/)
- **Bizi ziyaret et:** [Web Sitemiz](http://artchille.com)

## 📱 Proje Açıklaması

QR Menü Uygulaması, restoranlar ve kafeler için modern bir dijital menü sistemidir. Müşteriler QR kod tarayarak cihazlarında menüyü görüntüleyebilir, yöneticiler ise web tabanlı yönetim paneli ile ürünleri, kategorileri ve ayarları yönetebilir.

### ✨ Temel Özellikler

- 📋 **Kategoriler Yönetimi**: Hiyerarşik (ana kategori ve alt kategori) kategori yapısı
- 🍽️ **Ürünler Yönetimi**: Resim, fiyat, açıklama ile ürün ekleme/düzenleme
- 📸 **Galeri Yönetimi**: Restorana ait resimlerin yönetimi
- 👥 **Kullanıcı Yönetimi**: Admin ve editör rolleri ile erişim kontrolü
- ⚙️ **Ayarlar Paneli**: Site başlığı, tema, iletişim bilgileri, sosyal medya vb.
- 🎡 **Slider/Banner**: Anasayfada gösterilecek resimlerin yönetimi
- 🔍 **SEO Ayarları**: Meta başlık, açıklama, anahtar kelimeler
- 📧 **SMTP Ayarları**: E-posta gönderimi yapılandırması
- 🌐 **QR Menü**: Müşterilerin QR kod ile erişebileceği dinamik menü
- 💾 **Yazılı Silme (Soft Delete)**: Ürün ve kategorilerin geri dönüşü mümkün
- 🌙 **Koyu Tema**: Çağdaş ve kullanıcı dostu arayüz

---

## 🗂️ Proje Yapısı

```
qr-menu-app/
├── admin/                          # Yönetim paneli
│   ├── inc/
│   │   ├── footer.php             # Yönetim paneli altbilgisi
│   │   ├── nav.php                # Üst navigasyon
│   │   ├── sidebar.php            # Sol menü
│   │   └── settings_tabs/         # Ayarlar alt sekmeler
│   │       ├── contact.php        # İletişim ayarları
│   │       ├── general.php        # Genel ayarlar
│   │       ├── homepage.php       # Anasayfa ayarları
│   │       ├── mail.php           # Email/SMTP ayarları
│   │       ├── seo.php            # SEO ayarları
│   │       └── slider.php         # Slider/Banner yönetimi
│   ├── categories.php             # Kategorileri yönetim
│   ├── gallery.php                # Galerisi yönetim
│   ├── index.php                  # Dashboard/Ana sayfa
│   ├── login.php                  # Giriş sayfası
│   ├── logout.php                 # Çıkış işlemi
│   ├── products.php               # Ürünleri yönetim
│   ├── profile.php                # Profil ayarları
│   ├── settings.php               # Sistem ayarları
│   └── users.php                  # Kullanıcı yönetimi
├── core/
│   ├── db.php                     # Veritabanı bağlantısı (PDO)
│   └── functions.php              # Genel fonksiyonlar
├── includes/
│   ├── categories.php             # Frontend kategori gösterimi
│   ├── footer.php                 # Sitede altbilgi
│   ├── head.php                   # HTML head bölümü
│   ├── header.php                 # Sitede üst kısım
│   ├── products.php               # Frontend ürün gösterimi
│   ├── slider.php                 # Slider gösterimi
│   └── why_us.php                 # Neden biz bölümü
├── qr/                            # QR menü (müşteri tarafı)
│   ├── inc/
│   │   └── product_card_template.php  # Ürün kartı şablonu
│   ├── languages/
│   │   ├── ar.php                 # Arapça çeviriler
│   │   ├── en.php                 # İngilizce çeviriler
│   │   └── tr.php                 # Türkçe çeviriler
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css          # QR menü CSS
│   │   └── image/                 # Görseller
│   ├── index.php                  # QR menü başlama noktası
│   └── menu.php                   # QR menü ana sayfa
├── assets/
│   ├── css/
│   │   ├── all.min.css            # Font Awesome ikonları
│   │   ├── bootstrap.min.css      # Bootstrap framework
│   │   ├── fonts.css              # Özel fontlar
│   │   ├── style.css              # Genel stiller
│   │   └── theme.css.php          # Dinamik tema CSS
│   ├── images/                    # Statik görseller
│   └── js/
│       └── bootstrap.bundle.min.js # Bootstrap JavaScript
├── uploads/                       # Yüklenen dosyalar (resimler)
│   └── gallery/                   # Galeri resimleri
├── contact.php                    # İletişim sayfası
├── gallery.php                    # Galeri sayfası
├── index.php                      # Anasayfa
└── tema.webp                      # Tema görseli
```

---

## 🗄️ Veritabanı Yapısı

### 📌 Veritabanı Hakkında

- **Veritabanı Adı**: `qrmenu`
- **Bağlantı Türü**: PDO (PHP Data Objects)
- **Veritabanı Sistemi**: MySQL
- **Karakter Seti**: UTF-8 (Türkçe karakterler desteği)
- **Konak**: localhost
- **Kullanıcı**: root
- **Şifre**: (boş)

### 🔐 Veritabanı Bağlantısı Dosyası

**Dosya**: [core/db.php](core/db.php)

```php
$host = 'localhost';
$dbname = 'qrmenu';
$username = 'root';
$password = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("SET NAMES 'utf8'; SET CHARSET 'utf8'");
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
```

### 📊 Veritabanı Tabloları Detaylı Açıklama

#### 1. **categories** - Ürün Kategorileri

Ürünlerin ana ve alt kategorilerini içeren tablo. Hiyerarşik yapı sayesinde menü birden fazla seviyeye sahip olabilir.

```
Sütunlar:
- id (INT, PRIMARY KEY) - Benzersiz kategori ID
- parent_id (INT, NULL) - Üst kategori ID (NULL ise ana kategori)
- name (VARCHAR) - Kategori adı
- description (TEXT) - Kategori açıklaması
- image (VARCHAR) - Kategori resmi dosya adı
- rank (INT) - Sıralama (display order)
- is_deleted (BOOLEAN) - Yazılı silme bayrağı (0=aktif, 1=pasif)
- created_by (INT) - Oluşturan kullanıcı ID
- created_at (TIMESTAMP) - Oluşturma tarihi
- updated_at (TIMESTAMP) - Güncelleme tarihi
```

**Kullanım Örneği**:

```php
// Tüm ana kategorileri getir
$categories = $db->prepare("SELECT * FROM categories WHERE parent_id IS NULL AND is_deleted = 0 ORDER BY rank ASC");
$categories->execute();
$result = $categories->fetchAll(PDO::FETCH_ASSOC);

// Belirli bir kategoriye ait alt kategorileri getir
$subcats = $db->prepare("SELECT * FROM categories WHERE parent_id = ? AND is_deleted = 0 ORDER BY rank ASC");
$subcats->execute([5]); // 5 numaralı kategorinin alt kategorileri
```

#### 2. **products** - Ürün Bilgileri

Restoranın sunduğu tüm ürünlerin bilgilerini içeren tablo.

```
Sütunlar:
- id (INT, PRIMARY KEY) - Benzersiz ürün ID
- category_id (INT, FOREIGN KEY) - Ait olduğu kategori ID
- name (VARCHAR) - Ürün adı
- description (TEXT) - Ürün açıklaması/detayları
- price (DECIMAL) - Ürün fiyatı
- image (VARCHAR) - Ürün resmi dosya adı
- rank (INT) - Sıralama
- is_deleted (BOOLEAN) - Yazılı silme bayrağı (soft delete)
- is_featured (BOOLEAN) - Öne çıkarılmış ürün bayrağı (anasayfada gösterilir)
- created_by (INT) - Oluşturan kullanıcı ID
- created_at (TIMESTAMP) - Oluşturma tarihi
- updated_by (INT) - Güncelleme yapan kullanıcı ID
- updated_at (TIMESTAMP) - Güncelleme tarihi
```

**Kullanım Örnekleri**:

```php
// Aktif ürünleri getir
$stmt = $db->prepare("SELECT * FROM products WHERE is_deleted = 0 AND category_id = ? ORDER BY rank ASC");
$stmt->execute([3]);

// Öne çıkarılan ürünleri getir (anasayfada gösterilecek)
$featured = $db->query("SELECT * FROM products WHERE is_deleted = 0 AND is_featured = 1 LIMIT 9");

// Ürün bilgisini güncelle
$update = $db->prepare("UPDATE products SET name = ?, price = ?, is_featured = ? WHERE id = ?");
$update->execute([$_POST['name'], $_POST['price'], isset($_POST['featured'])?1:0, $_POST['product_id']]);
```

#### 3. **admins** - Yönetici/Kullanıcı Hesapları

Yönetim paneline erişebilecek admin ve editör hesaplarını içeren tablo.

```
Sütunlar:
- id (INT, PRIMARY KEY) - Benzersiz kullanıcı ID
- username (VARCHAR, UNIQUE) - Kullanıcı adı (giriş için)
- first_name (VARCHAR) - Ad
- last_name (VARCHAR) - Soyadı
- password (VARCHAR) - Şifrelenmiş parola (password_hash ile)
- role (ENUM) - Rolü (admin / editor)
  * admin: Tüm işlemleri yapabilir
  * editor: Sadece ürün ve kategori düzenleyebilir
- created_at (TIMESTAMP) - Hesap oluşturma tarihi
```

**Güvenlik Uygulamaları**:

```php
// Şifre karşılaştırması sırasında iki yöntem (güvenlik için)
if (password_verify($password, $user['password'])) {
    // Yeni hash şifre doğru
    $_SESSION['admin_id'] = $user['id'];
} elseif ($password == $user['password']) {
    // Eski düz metin şifre (geri uyumluluk)
    $_SESSION['admin_id'] = $user['id'];
}

// Yeni kullanıcı eklerken
$password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
$stmt = $db->prepare("INSERT INTO admins (username, first_name, last_name, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$username, $first_name, $last_name, $password, $role]);
```

#### 4. **settings** - Sistem Ayarları

Sitenin genel ayarlarını, tema renklerini, sosyal medya bilgilerini ve diğer konfigürasyonları içeren tablo.

```
Sütunlar:
- id (INT, PRIMARY KEY, Sabit: 1) - Sadece bir kayıt
- site_title (VARCHAR) - Site başlığı
- slogan (VARCHAR) - Site sloganı
- footer_text (TEXT) - Alt bilgi metni
- theme_color (VARCHAR) - Tema rengi (HEX kodu)
- maintenance_mode (BOOLEAN) - Bakım modu (0=kapalı, 1=açık)
- phone (VARCHAR) - Telefon numarası
- whatsapp (VARCHAR) - WhatsApp numarası
- instagram (VARCHAR) - Instagram URL
- address (TEXT) - Adres
- currency (VARCHAR) - Para birimi
- contact_email (VARCHAR) - İletişim email
- work_hours (VARCHAR) - Çalışma saatleri
- qr_menu_active (BOOLEAN) - QR menü aktif/pasif
- show_price (BOOLEAN) - Fiyatları göster/gizle
- hide_out_of_stock (BOOLEAN) - Stokta olmayan ürünleri gizle
- seo_title (VARCHAR) - SEO başlığı
- seo_desc (TEXT) - SEO description
- seo_keywords (TEXT) - SEO anahtar kelimeler
- smtp_host (VARCHAR) - Email sunucusu
- smtp_email (VARCHAR) - Email adresi
- smtp_password (VARCHAR) - Email şifresi
- smtp_port (INT) - Email portu
- home_about_title (VARCHAR) - Anasayfa hakkında başlık
- home_about_text (TEXT) - Anasayfa hakkında metni
- home_quality_title (VARCHAR) - Kalite başlığı
- home_quality_text (TEXT) - Kalite metni
- home_branches_title (VARCHAR) - Şubeler başlığı
- home_branches_text (TEXT) - Şubeler metni
- logo (VARCHAR) - Logo dosya adı
- logo_qr (VARCHAR) - QR menü logosu dosya adı
- favicon (VARCHAR) - Favicon dosya adı
- cover_image (VARCHAR) - Kapak resmi dosya adı
- updated_at (TIMESTAMP) - Son güncelleme tarihi
```

**Kullanım:**

```php
// Ayarları getir
$settings = $db->query("SELECT * FROM settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);

// Bakım modu kontrolü
if (($settings['maintenance_mode'] ?? 0) && !isset($_SESSION['admin_id'])) {
    die("<h1>🚧 Bakımdayız</h1>");
}

// Tema rengini al
echo "Tema Rengi: " . $settings['theme_color'];
```

#### 5. **slider_images** - Slider/Banner Resimleri

Anasayfada gösterilecek kaydırmalı başlık resimlerini içeren tablo.

```
Sütunlar:
- id (INT, PRIMARY KEY) - Benzersiz slider resmi ID
- image_path (VARCHAR) - Resim dosya adı
- rank (INT) - Sıralama (display order)
- created_at (TIMESTAMP) - Yükleme tarihi
```

**Kısıtlamalar**:

- Maksimum 5 slider resmi olabilir
- Yeni resim eklendiğinde sayı kontrol edilir

```php
// Slider resimlerini getir
$sliders = $db->query("SELECT * FROM slider_images ORDER BY rank ASC")->fetchAll(PDO::FETCH_ASSOC);

// Resim sayısını kontrol et
$count = $db->query("SELECT count(*) FROM slider_images")->fetchColumn();
if ($count < 5) {
    // Yeni resim eklenebilir
}

// Resim sil
$db->prepare("DELETE FROM slider_images WHERE id = ?")->execute([$id]);
```

#### 6. **gallery** - Galeri Resimleri

Galeri sayfasında gösterilecek restoranın fotoğraflarını içeren tablo.

```
Sütunlar:
- id (INT, PRIMARY KEY) - Benzersiz galeri resmi ID
- image (VARCHAR) - Resim dosya adı
- description (TEXT) - Resim açıklaması
- rank (INT) - Sıralama
- created_at (TIMESTAMP) - Yükleme tarihi
```

**Kullanım**:

```php
// Galeri resimlerini sıraya göre getir
$gallery = $db->query("SELECT * FROM gallery ORDER BY rank ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Her resim:
foreach($gallery as $image) {
    echo "<img src='uploads/gallery/" . $image['image'] . "' alt='" . $image['description'] . "'>";
}
```

---

### 🔄 Veritabanı İşlemleri - PDO Örnekleri

#### SELECT (Sorgu)

```php
// Tüm kategorileri getir
$stmt = $db->query("SELECT * FROM categories WHERE is_deleted = 0");
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tek bir kayıt
$stmt = $db->query("SELECT * FROM products WHERE id = 1");
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Hazırlanan sorgu (Parametreli - SQL Injection'a karşı güvenli)
$stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Birden fazla parametre ile
$stmt = $db->prepare("SELECT * FROM products WHERE category_id = ? AND is_deleted = ?");
$stmt->execute([$categoryId, 0]);
```

#### INSERT (Ekleme)

```php
// Basit ekleme
$stmt = $db->prepare("INSERT INTO products (category_id, name, price, created_by) VALUES (?, ?, ?, ?)");
$stmt->execute([3, "Pizza", 25.50, $_SESSION['admin_id']]);

// Son eklenen ID'yi almak
$lastId = $db->lastInsertId();
```

#### UPDATE (Güncelleme)

```php
// Ürün güncelle
$stmt = $db->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
$stmt->execute(["Margarita Pizza", 30.00, 5]);

// Yazılı silme (soft delete) - tamamen silmez, is_deleted = 1 yapar
$db->prepare("UPDATE products SET is_deleted = 1 WHERE id = ?")->execute([5]);

// Silinen öğeyi geri al
$db->prepare("UPDATE products SET is_deleted = 0 WHERE id = ?")->execute([5]);
```

#### DELETE (Silme)

```php
// Kalıcı silme (Trash'tan tamamen sil)
$db->prepare("DELETE FROM products WHERE id = ?")->execute([5]);

// Birden fazla satırın silinmesi
$db->prepare("DELETE FROM categories WHERE parent_id = ?")->execute([3]);
```

#### COUNT (Sayma)

```php
// Toplam ürün sayısı
$count = $db->query("SELECT COUNT(*) FROM products WHERE is_deleted = 0")->fetchColumn();

// Kategoriye ait ürün sayısı
$stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND is_deleted = 0");
$stmt->execute([3]);
$productCount = $stmt->fetchColumn();
```

#### Hata Yönetimi

```php
try {
    // Veritabanı işlemi
    $stmt = $db->prepare("INSERT INTO products (name, price) VALUES (?, ?)");
    $stmt->execute(["Ürün", 20]);
} catch (PDOException $e) {
    // Hata durumunda
    die("Hata: " . $e->getMessage());
}
```

---

### 🔑 Yazılı Silme (Soft Delete) Konsepti

Bu uygulama veri kaybını önlemek için **yazılı silme** kullanır. Veriler tamamen silinmez, bunun yerine `is_deleted` sütunu 1 olarak işaretlenir.

**Avantajları**:

- ✅ Yanlışlıkla silinen verileri kurtarabilir
- ✅ Silinmiş verilerin geçmişini tutabilir
- ✅ İstatistik ve raporlama için veriler korunur

**Uygulamada**:

```php
// Aktif ürünleri getir (silenen gözükmesin)
$active = $db->query("SELECT * FROM products WHERE is_deleted = 0");

// Silinen ürünleri getir (Trash)
$trash = $db->query("SELECT * FROM products WHERE is_deleted = 1");

// Ürünü geri getir
$db->prepare("UPDATE products SET is_deleted = 0 WHERE id = ?")->execute([$id]);

// Kalıcı silme (trash'tan tamamen sil)
$db->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
```

---

## 🚀 Kurulum ve Başlangıç

### Gereksinimler

- PHP 7.4 veya üzeri
- MySQL 5.7 veya üzeri
- Apache web sunucusu (WAMP/LAMP)
- Mod Rewrite etkin

### 1. Veritabanı Oluşturma

MySQL'de aşağıdaki tabloları oluşturun:

```sql
-- Kategoriler Tablosu
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    rank INT DEFAULT 0,
    is_deleted BOOLEAN DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id)
);

-- Ürünler Tablosu
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    image VARCHAR(255),
    rank INT DEFAULT 0,
    is_deleted BOOLEAN DEFAULT 0,
    is_featured BOOLEAN DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Admin/Kullanıcı Tablosu
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    first_name VARCHAR(255),
    last_name VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ayarlar Tablosu
CREATE TABLE settings (
    id INT PRIMARY KEY DEFAULT 1,
    site_title VARCHAR(255) DEFAULT 'QR Menu',
    slogan VARCHAR(255),
    footer_text TEXT,
    theme_color VARCHAR(7) DEFAULT '#FF6347',
    maintenance_mode BOOLEAN DEFAULT 0,
    phone VARCHAR(20),
    whatsapp VARCHAR(20),
    instagram VARCHAR(255),
    address TEXT,
    currency VARCHAR(10) DEFAULT 'TRY',
    contact_email VARCHAR(255),
    work_hours VARCHAR(255),
    qr_menu_active BOOLEAN DEFAULT 1,
    show_price BOOLEAN DEFAULT 1,
    hide_out_of_stock BOOLEAN DEFAULT 0,
    seo_title VARCHAR(255),
    seo_desc TEXT,
    seo_keywords TEXT,
    smtp_host VARCHAR(255),
    smtp_email VARCHAR(255),
    smtp_password VARCHAR(255),
    smtp_port INT DEFAULT 587,
    home_about_title VARCHAR(255),
    home_about_text TEXT,
    home_quality_title VARCHAR(255),
    home_quality_text TEXT,
    home_branches_title VARCHAR(255),
    home_branches_text TEXT,
    logo VARCHAR(255),
    logo_qr VARCHAR(255),
    favicon VARCHAR(255),
    cover_image VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Slider Resimleri Tablosu
CREATE TABLE slider_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    rank INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Galeri Tablosu
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    description TEXT,
    rank INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 2. Dosyaları Çıkartma

`c:\wamp64\www\` klasörüne dosyaları çıkartın.

### 3. Veritabanı Bağlantısını Ayarlama

[core/db.php](core/db.php) dosyasında veritabanı bilgilerini kontrol edin.

### 4. İlk Admin Oluşturma

```php
// Terminalden veya PHP dosyasından çalıştırın:
<?php
require_once 'core/db.php';

$username = 'admin';
$password = password_hash('123456', PASSWORD_DEFAULT);

$stmt = $db->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, ?)");
$stmt->execute([$username, $password, 'admin']);

echo "Admin hesabı oluşturuldu! Kullanıcı: admin, Şifre: 123456";
?>
```

### 5. Klasör İzinleri

`uploads/` klasörü yazılabilir olmalıdır:

```bash
chmod 755 uploads/
chmod 755 uploads/gallery/
chmod -R 644 uploads/*
```

---

## 🔐 Güvenlik Uygulamaları

1. **PDO Hazırlanan Sorgular**: SQL Injection'dan korunmak için tüm sorgularda parametreli sorgular kullanılır
2. **Şifre Hashlenmiş**: Admin şifreleri `password_hash()` ile güvenli bir şekilde depolanır
3. **Session Kontrolü**: Giriş yapılmadıkça yönetim paneline erişilemez
4. **Role Kontrolü**: Admin ve editör işlemlerine göre erişim kontrol edilir
5. **UTF-8 Kodlama**: Türkçe karakter desteği güvenli bir şekilde yapılır

---

## 📱 Kullanıcı Rolleri

### Admin

- Tüm kategoriler, ürünler, kullanıcılar, ayarlar üzerinde tam kontrol
- Sistem ayarlarını değiştirebilir
- Diğer kullanıcıları oluşturabilir/silebilir

### Editör

- Sadece kategoriler ve ürünleri yönetebilir
- Ayarlar, kullanıcı yönetimi, sistem ayarlarına erişemez

---

## 🌐 Frontend (Müşteri Tarafı) Sayfaları

| Sayfa         | Açıklama                                               |
| ------------- | ------------------------------------------------------ |
| `index.php`   | Anasayfa - Slider, kategoriler, öne çıkarılan ürünler  |
| `qr/menu.php` | QR Menü - Müşterilerin QR kod ile görüntüleyeceği menü |
| `gallery.php` | Galeri - Restoranın fotoğrafları                       |
| `contact.php` | İletişim - İletişim formu                              |

---

## 📞 İletişim ve Destek

- **Geliştirici**: Mücahit ÇIĞCİ
- **Sürüm**: 1.0
- **Son Güncelleme**: 2026
- **Github**: mucahitcigci -**Web Sitesi**: artchille.com

---

## 📝 Notlar

- Tüm tarihler UTF-8 formatında kaydedilir
- Resimler WebP formatına dönüştürülür ve sıkıştırılır
- EXIF verilerine göre mobile çekilen fotoğraflar otomatik döndürülür
- Tema rengi HEX kodu olarak saklanır (örn: #FF6347)

---

**Projeniz başarıyla kuruldu! 🎉**

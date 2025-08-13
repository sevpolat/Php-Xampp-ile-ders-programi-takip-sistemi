<?php
// Veritabanı bağlantısı için sınıf tanımladım
class Database {
    // Data Source Name = dsn, dbname = database name
    private static $dsn = 'mysql:host=localhost;dbname=class_schedule';
    
    // Database kullanıcı adı
    private static $username = 'root';
    
    // Database şifresi (boş şifre)
    private static $password = '';
    
    // Statik PDO nesnesi
    private static $pdo = NULL;

    // Statik bağlantı fonksiyonu
    public static function connect() {
        if (self::$pdo === NULL) {
            try {
                // PDO nesnesi oluşturuluyor ve bağlantı sağlanıyor
                self::$pdo = new PDO(self::$dsn, self::$username, self::$password); 
                
                // Hata modu ayarı
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Türkçe karakterler için set ediliyor
                self::$pdo->exec('SET NAMES utf8');
            } catch (PDOException $e) {
                // Hata mesajını ekrana yazdır
                die("Veritabanı bağlantı hatası: " . $e->getMessage());
            }
        }

        // PDO nesnesini döndür
        return self::$pdo;
    }
}
?>

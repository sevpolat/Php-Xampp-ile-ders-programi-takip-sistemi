<?php
// Veritabanı bağlantısı sağlamak için Database sınıfı dahil ediyorum
require_once 'Database.php';

// kullanıcı adı ve şifre ile veritabanında bir sorgu çalıştırarak giriş doğrulaması yapması için sınıf tanımladım
class User {
    // PDO nesnesini tutacak değişken tanımladım
    private $pdo;

    // Constructor fonksiyonu oluşturdum
    public function __construct() {
        // Veritabanı bağlantısını sağlamak için Database sınıfındaki connect fonksiyonunu çağırdım
        $this->pdo = Database::connect();  // PDO bağlantısını doğru alabilmek için connect() fonksiyonu çağrılır
        
        // PDO bağlantısının null olup olmadığını kontrol et
        if ($this->pdo === null) {
            die("Veritabanı bağlantısı sağlanamadı.");
        }
    }

    // Kullanıcı giriş işlemi için fonksiyon tanımladım
    public function login($username, $password) {
        // Veritabanında kullanıcı adı ve şifresine göre sorgu yapılır
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");

        // Sorguyu çalıştırdım, girilen kullanıcı adı ve şifreyle eşleşen bir kayıt olup olmadığı kontrol edildi
        $stmt->execute([$username, $password]);

        // Eğer eşleşen bir kullanıcı bulunursa, veritabanından dönen sonuç döndürülür
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<?php
// Veritabanı bağlantısı sağlamak için Database sınıfı dahil ediyorum
require_once 'Database.php';
class Schedule {
    private $pdo; // PDO bağlantısını saklamak için özel bir değişken tanımladım

    // Constructor metot, sınıf oluşturulduğunda çalışması için
    public function __construct() {
        $this->pdo = Database::connect(); // Database ile sınıfı bağlıyorum
    }

    // Belirli bir sınıfın ders programını almak için metot
    public function getSchedules($className) {
        // Veritabanında belirli bir sınıfa ait ders programını seçmek için hazırlıklı bir SQL sorgusu oluşturdum
        $stmt = $this->pdo->prepare("SELECT * FROM schedules WHERE class_name = ? ORDER BY day, time");
        $stmt->execute([$className]); // Sorguyu çalıştırırken sınıf adını parametre olarak gönderiyorum ki sınıfa göre yazdırsın diye
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Tüm sonuçları ilişkisel dizi olarak döndürüyorum
    }

    // Ders programına yeni bir ders eklemek için metot
    public function setSchedule($className, $day, $subject, $time) {
        // Veritabanına yeni bir ders eklemek için bir SQL sorgusu oluşturuyorum
        $stmt = $this->pdo->prepare("INSERT INTO schedules (class_name, day, subject, time) VALUES (?, ?, ?, ?)");
        // Sorguyu çalıştırırken sınıf adı, gün, ders adı ve saat bilgilerini parametre olarak gönderiyorum sqle yazsın diye
        $stmt->execute([$className, $day, $subject, $time]);
    }
}
?>

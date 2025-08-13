<?php 
// Kullanıcı giriş bilgilerini saklamak için oturum kullanılıyor
session_start();

// Kullanıcı ve schedule sınıflarını dahil ediyorum
require_once 'user.php'; 
require_once 'Schedule.php';

// Kullanıcı ve schedule nesneleri oluşturdum aşağıda
$userManager = new User(); 
$scheduleManager = new Schedule(); 

// Kullanıcı bilgilerini tutacak bir değişken oluşturdum
$user = null; 

// Form gönderildiğinde gelen username ve password bilgilerinin varlığını kontrol ediyorum
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {  
    // Kullanıcı giriş doğrulama işlemi
    $user = $userManager->login($_POST['username'], $_POST['password']); 

    // Giriş başarılıysa userin içi null değilse kullanıcı giriş yapmış oluyor 
    if ($user) {  
        $_SESSION['user'] = $user; 
    } else { 
        // Giriş başarısızsa hata mesajı göstermesini sağladım
        echo "<p>Hatalı kullanıcı adı veya şifre.</p>"; 
    } 
} 

// Eğer kullanıcı oturum açmışsa
if (isset($_SESSION['user'])) { 
    // Oturumdaki kullanıcı bilgilerinin alınmasını sağladım
    $user = $_SESSION['user'];  
    // Kullanıcının sınıfına göre ders programının alınmasını sağladım
    $schedules = $scheduleManager->getSchedules($user['class_name']); 
	
		// Böyle yaparak istediğimiz dersleri ekleyebiliriz
		$scheduleManager->setSchedule("Bil201", "Cumartesi", "Programlama dilleri", "16:00-20:00");
} 
?> 

<!DOCTYPE html>
<html lang="tr">
<head>
    <!-- Türkçe karakter için -->
    <meta charset="UTF-8">
    <title>Ders Takip Sistemi</title>
</head>
<body>
    <?php if (!$user): ?> 
        <!-- Eğer kullanıcı giriş yapmamışsa giriş formunu gösteriyorum -->
        <h2>Giriş Yap</h2>
        <form method="POST">
            <label>Kullanıcı Adı:</label>
            <input type="text" name="username" required><br> <!-- required doldurulması zorunlu -->
            <label>Şifre:</label>
            <input type="password" name="password" required><br>
            <button type="submit">Giriş Yap</button>
        </form>
    <?php else: ?>
        <!-- Eğer kullanıcı giriş yapmışsa ders programı gösteriliyor -->
        <h2>Hoşgeldiniz, <?= htmlspecialchars($user['username']) ?></h2>
        <!-- Kullanıcının sınıf bilgisi -->
        <p>Sınıf: <?= htmlspecialchars($user['class_name']) ?></p>

        <!-- Ders programı tablosu -->
        <h3>Ders Programınız:</h3>
        <table border="1"> <!-- tablo oluşturuyorum -->
            <tr>
                <th>Gün</th>
                <th>Ders</th>
                <th>Saat</th>
            </tr>
            <!-- Her bir ders programı için tablo satırları oluşturuluyorum -->
            <?php foreach ($schedules as $schedule): ?> 
                <tr>
                    <td><?= htmlspecialchars($schedule['day']) ?></td>
                    <td><?= htmlspecialchars($schedule['subject']) ?></td>
                    <td><?= htmlspecialchars($schedule['time']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <!-- Çıkış yapma bağlantısı -->
        <a href="logout.php">Çıkış Yap</a>
    <?php endif; ?>
</body>
</html>
<!-- Post metotdu web tarayıcısının verileri sunucuya göndermesi için kullanılan bir metotdur. -->

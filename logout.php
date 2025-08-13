<?php
// PHP kod bloğunu başlatır.
session_start(); 
// Mevcut bir oturumu başlatır veya var olan oturumu devam ettirir.
// Eğer oturum başlatılmamışsa, yeni bir oturum oluşturulur.

session_destroy(); 
// Aktif olan oturumu tamamen sonlandırır.
// Oturumdaki tüm veriler (örneğin, kullanıcı bilgileri) silinir.

header("Location: Anasayfa.php"); 
// Kullanıcıyı "Anasayfa.php" sayfasına yönlendirir.
// Bu genelde oturum kapatıldıktan sonra kullanıcıyı giriş sayfasına döndürmek için kullanılır.

exit; 
// Yönlendirme işlemi gerçekleştikten sonra, kodun çalışmasını durdurur.
// Bu, başka kodların çalışmasını engelleyerek gereksiz işlemleri önler.
?>
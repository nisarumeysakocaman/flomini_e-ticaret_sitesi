<?php
// db.php - Veritabanı bağlantısı

$host = "localhost";     
$dbname = "eticaret";    
$user = "root";           // XAMPP default kullanıcı adı
$pass = "";               // XAMPP default şifre (boş)

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // Hata modunu ayarla
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>

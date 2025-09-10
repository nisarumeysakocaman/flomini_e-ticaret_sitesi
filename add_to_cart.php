<?php
session_start();
include 'db.php';

// Kullanıcı giriş yapmamışsa login sayfasına yönlendir
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// POST ile gönderilen veriler
if(isset($_POST['product_id'], $_POST['size'])){
    $product_id = intval($_POST['product_id']);
    $size = $_POST['size'];

    // Ürün bilgilerini al
    $stmt = $db->prepare("SELECT stock FROM product_stock WHERE id=?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if($product && $product['stock'] > 0){
        // Sepette var mı kontrol et
        $stmt2 = $db->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=? AND size=?");
        $stmt2->execute([$user_id, $product_id, $size]);

        if($stmt2->rowCount() > 0){
            // Sepetteyse adet artır
            $stmt3 = $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id=? AND product_id=? AND size=?");
            $stmt3->execute([$user_id, $product_id, $size]);
        } else {
            // Yoksa yeni ekle
            $stmt3 = $db->prepare("INSERT INTO cart (user_id, product_id, size, quantity) VALUES (?,?,?,1)");
            $stmt3->execute([$user_id, $product_id, $size]);
        }

        // Stok düşür
        $stmt4 = $db->prepare("UPDATE product_stock SET stock = stock - 1 WHERE id=?");
        $stmt4->execute([$product_id]);
    }
}

// Sepet sayfasına yönlendir
header("Location: cart.php");
exit;
?>

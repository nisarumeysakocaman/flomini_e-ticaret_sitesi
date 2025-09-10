<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Erkek Çocuk Ayakkabılar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header-woman">
    <h1><span class="flo">Flo</span> <span class="mini">Mini</span></h1>
    <p>Her Adımda Konfor ve Stil</p>
    <div class="header-nav">
        <a href="index.php">Anasayfa</a>
        <a href="login.php">Giriş Yap</a>
        <a href="cart.php">Sepet</a>
    </div>
</header>

<h2>Erkek Çocuk</h2>
<div class="products">
<?php
$stmt = $db->prepare("SELECT * FROM product_stock WHERE category='boy'");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


$user_id = $_SESSION['user_id'] ?? 0;

foreach($products as $product){
    echo '<div class="product">';
    echo '<img src="'.$product['image'].'" alt="'.$product['product_name'].'">';
    echo '<p>Fiyat: '.$product['price'].'₺</p>';
    echo '<p>'.$product['product_name'].'</p>';

    // Ayakkabı numarasının seçimi
    echo '<form method="post" style="margin-top:5px;">';
    echo '<label for="size_'.$product['id'].'">Numara:</label>';
    echo '<select name="size" id="size_'.$product['id'].'">';
    for($i=28;$i<=36;$i++){
        echo "<option value='$i'>$i</option>";
    }
    echo '</select>';
    echo '<input type="hidden" name="product_id" value="'.$product['id'].'">';
    echo '<button type="submit" name="add_to_cart">Sepete Ekle</button>';
    echo '</form>';
    echo '</div>';
}

// Sepete ekleme işlemi
if(isset($_POST['add_to_cart'])){
    if(!$user_id){
        echo "<script>alert('Lütfen önce giriş yapın!'); window.location='login.php';</script>";
        exit;
    }

    $product_id = intval($_POST['product_id']);
    $size = $_POST['size'];

    // Sepette var mı yok mu kontrol etme
    $check = $db->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=? AND size=?");
    $check->execute([$user_id, $product_id, $size]);

    if($check->rowCount() > 0){
        
        $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id=? AND product_id=? AND size=?")
           ->execute([$user_id, $product_id, $size]);
    } else {
       
        $db->prepare("INSERT INTO cart (user_id, product_id, size, quantity) VALUES (?, ?, ?, 1)")
           ->execute([$user_id, $product_id, $size]);
    }

    echo "<script>alert('Ürün sepete eklendi!'); window.location='boy.php';</script>";
}
?>
</div>
</body>
</html>

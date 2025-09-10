<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kadın Ayakkabılar</title>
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

<h2>Kadın</h2>
<div class="products">
<?php
$stmt = $db->prepare("SELECT * FROM product_stock WHERE category='woman'");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($products as $product){
    echo '<div class="product">';
    echo '<img src="'.$product['image'].'" alt="'.$product['product_name'].'">';
    echo '<p>Fiyat: '.$product['price'].'₺</p>';
    echo '<p>'.$product['product_name'].'</p>';
    
    // Form ile sepete ekleme
    echo '<form method="post" action="add_to_cart.php">';
    echo '<label for="size_'.$product['id'].'">Numara:</label>';
    echo '<select name="size" id="size_'.$product['id'].'">';
    for($i=36;$i<=40;$i++){
        echo "<option value='$i'>$i</option>";
    }
    echo '</select>';
    echo '<input type="hidden" name="product_id" value="'.$product['id'].'">';
    echo '<button type="submit">Sepete Ekle</button>';
    echo '</form>';

    echo '</div>';
}
?>
</div>
</body>
</html>

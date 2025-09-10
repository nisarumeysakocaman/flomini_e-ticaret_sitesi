<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Sepete ekleme işlemi
if(isset($_POST['add_to_cart'])){
    $product_id = intval($_POST['product_id']);
    $size = $_POST['size'];

    
    $stmt = $db->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=? AND size=?");
    $stmt->execute([$user_id, $product_id, $size]);
    $exists = $stmt->fetch(PDO::FETCH_ASSOC);

    if($exists){
       
        $stmt = $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id=?");
        $stmt->execute([$exists['id']]);
    } else {
        
        $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity, size) VALUES (?, ?, 1, ?)");
        $stmt->execute([$user_id, $product_id, $size]);
    }

    header("Location: man.php"); // Sayfayı yenile
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Erkek Ayakkabılar</title>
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

<h2>Erkek</h2>
<div class="products">
<?php
$stmt = $db->prepare("SELECT * FROM product_stock WHERE category='man'");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($products as $product){
?>
    <div class="product">
        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['product_name']; ?>">
        <p>Fiyat: <?php echo $product['price']; ?>₺</p>
        <p><?php echo $product['product_name']; ?></p>
        <form method="post">
            <label for="size_<?php echo $product['id']; ?>">Numara:</label>
            <select name="size" id="size_<?php echo $product['id']; ?>">
                <?php for($i=36;$i<=45;$i++): ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <button type="submit" name="add_to_cart">Sepete Ekle</button>
        </form>
    </div>
<?php } ?>
</div>
</body>
</html>

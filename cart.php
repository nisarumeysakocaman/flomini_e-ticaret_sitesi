<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
include 'db.php';

$user_id = $_SESSION['user_id'];
$message = '';

// Sepetten ürün çıkarma
if(isset($_GET['remove_id'])){
    $remove_id = $_GET['remove_id'];
    $stmt = $db->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
    $stmt->execute([$remove_id, $user_id]);
    header("Location: cart.php");
    exit;
}

// Satın alma işlemi
if(isset($_POST['checkout'])){
    $address = $_POST['address'];
    $card_number = $_POST['card_number'];
    $cvv = $_POST['cvv'];

    $stmt = $db->prepare("SELECT c.id, c.product_id, c.quantity, p.price 
    FROM cart c JOIN product_stock p ON c.product_id=p.id WHERE c.user_id=?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if($cart_items){
        $total_amount = 0;
        foreach($cart_items as $item){
            $total_amount += $item['price'] * $item['quantity'];
        }

        $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount, address, card_number, cvv) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $total_amount, $address, $card_number, $cvv]);

        foreach($cart_items as $item){
            $stmt = $db->prepare("UPDATE product_stock SET stock = stock - ? WHERE id=? AND stock >= ?");
            $stmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
        }

        $stmt = $db->prepare("DELETE FROM cart WHERE user_id=?");
        $stmt->execute([$user_id]);

        $message = "Satın alma başarılı!";
    } else {
        $message = "Sepetiniz boş.";
    }
}

// Sepeti getir
$stmt = $db->prepare("SELECT c.id, p.product_name, p.price, p.image, c.quantity, c.size 
                      FROM cart c JOIN product_stock p ON c.product_id=p.id 
                      WHERE c.user_id=?");
$stmt->execute([$user_id]);
$cart_result = $stmt->fetchAll(PDO::FETCH_ASSOC);


$total_price = 0;
foreach($cart_result as $item){
    $total_price += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Sepet</title>
<style>
body{font-family:Arial; background:#f5f5f5;}
.container{width:600px; margin:30px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2);}
.product-item{display:flex; align-items:center; margin-bottom:15px;}
.product-item img{width:80px; height:80px; object-fit:cover; margin-right:10px;}
input{width:100%; padding:8px; margin:5px 0; border:1px solid #ccc; border-radius:5px;}
button, .remove-btn, .logout-btn {
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: bold;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}
button[name="checkout"] { background-color:#FF6600; color:#fff; }
button[name="checkout"]:hover { background-color:#e65c00; }

.logout-btn { background-color:#555; color:#fff; margin-top:10px; width:100%; }
.logout-btn:hover { background-color:#333; }

.remove-btn {
    display:inline-block;
    background-color:#ff4444;
    color:#fff;
    text-decoration:none;
    padding:8px 16px;
    border-radius:8px;
    font-weight:bold;
}
.remove-btn:hover { background-color:#cc0000; }

.product-actions { margin-top:5px; display:flex; gap:10px; }

.message{color:green; margin-bottom:10px;}
.total{font-weight:bold; margin-top:10px; font-size:18px;}
</style>
</head>
<body>
<div class="container">
<h2>Sepetiniz</h2>
<?php if($message) echo "<p class='message'>$message</p>"; ?>

<?php if(count($cart_result) > 0){ ?>
<form method="post">
    <?php foreach($cart_result as $row){ ?>
    <div class="product-item">
        <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['product_name']; ?>">
        <div>
            <div><?php echo $row['product_name']; ?> (Numara: <?php echo $row['size']; ?>)</div>
            <div>Fiyat: <?php echo $row['price']; ?>₺ - Adet: <?php echo $row['quantity']; ?></div>
            <div class="product-actions">
                <a href="cart.php?remove_id=<?php echo $row['id']; ?>" class="remove-btn">Çıkart</a>
            </div>
        </div>
    </div>
    <?php } ?>
    <div class="total">Toplam Fiyat: <?php echo $total_price; ?>₺</div>

    <h3>Ödeme Bilgileri</h3>
    <input type="text" name="address" placeholder="Adres" required>
    <input type="text" name="card_number" placeholder="Kredi Kartı Numarası" maxlength="16" required>
    <input type="text" name="cvv" placeholder="CVV" maxlength="4" required>
    <button name="checkout">Satın Al</button>
</form>

<form method="post" action="logout.php">
    <button type="submit" class="logout-btn">Çıkış Yap</button>
</form>

<?php } else { ?>
<p>Sepetiniz boş.</p>
<a href="index.php">Ürünlere Geri Dön</a>
<?php } ?>

</div>
</body>
</html>

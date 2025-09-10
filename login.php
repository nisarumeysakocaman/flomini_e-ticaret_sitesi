<?php
session_start();
require 'db_connect.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,password_hash FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->bind_result($id,$hash);
    if($stmt->fetch()){
        if(password_verify($password,$hash)){
            $_SESSION['user_id'] = $id;
            header("Location: index.php");
            exit;
        } else {
            $error = "Şifre hatalı!";
        }
    } else {
        $error = "E-posta bulunamadı!";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Giriş Yap</title>
<style>
body {font-family: Arial; background:#f0f0f0; display:flex; justify-content:center; align-items:center; height:100vh;}
.container {background:#fff; padding:30px; border-radius:10px; width:350px; text-align:center; box-shadow:0 0 10px rgba(0,0,0,0.2);}
input {width:100%; padding:10px; margin:5px 0; border-radius:5px; border:1px solid #ccc;}
button {width:100%; padding:10px; border:none; border-radius:5px; background:#ff6600; color:#fff; cursor:pointer; margin-top:10px;}
button:hover {background:#e65c00;}
.error {color:red;}
</style>
</head>
<body>
<div class="container">
<h2>Giriş Yap</h2>
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<form method="post">
<input type="email" name="email" placeholder="E-posta" required>
<input type="password" name="password" placeholder="Şifre" required>
<button type="submit">Giriş Yap</button>
</form>
<a href="register.php">Kayıt Ol</a>
</div>
</body>
</html>

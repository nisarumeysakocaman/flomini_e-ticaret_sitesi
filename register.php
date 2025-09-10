<?php
session_start();
require 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if ($password !== $password2) {
        $error = "Şifreler uyuşmuyor!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            $error = "Bu e-posta zaten kayıtlı!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $conn->prepare("INSERT INTO users (name,email,password_hash) VALUES (?,?,?)");
            $full_name = $name . ' ' . $surname;
            $stmt_insert->bind_param("sss",$full_name,$email,$hash);
            if($stmt_insert->execute()){
                $success = "Kayıt başarılı! Giriş yapabilirsiniz.";
            } else {
                $error = "Kayıt sırasında bir hata oluştu!";
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kayıt Ol - Flo Mini</title>
<style>
body {
    margin:0;
    padding:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #ff9966, #ff5e62);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.container {
    background:#fff;
    padding:30px 40px;
    border-radius:10px;
    box-shadow:0 0 20px rgba(0,0,0,0.3);
    width:350px;
    text-align:center;
}
h2 {
    margin-bottom:20px;
    color:#333;
}
input {
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:14px;
}
button {
    width:100%;
    padding:12px;
    border:none;
    border-radius:5px;
    background:#ff6600;
    color:#fff;
    font-size:16px;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}
button:hover {
    background:#e65c00;
}
.error {color:red; font-size:14px; margin-bottom:10px;}
.success {color:green; font-size:14px; margin-bottom:10px;}
a {display:block; margin-top:15px; text-decoration:none; color:#ff6600;}
a:hover {text-decoration:underline;}
</style>
</head>
<body>
<div class="container">
<h2>Kayıt Ol</h2>
<?php if($error) echo "<div class='error'>$error</div>"; ?>
<?php if($success) echo "<div class='success'>$success</div>"; ?>
<form method="post">
    <input type="text" name="name" placeholder="İsim" required>
    <input type="text" name="surname" placeholder="Soyisim" required>
    <input type="email" name="email" placeholder="E-posta" required>
    <input type="password" name="password" placeholder="Şifre" required>
    <input type="password" name="password2" placeholder="Şifre Tekrar" required>
    <button type="submit">Kayıt Ol</button>
</form>
<a href="login.php">Zaten üye misiniz? Giriş Yap</a>
</div>
</body>
</html>

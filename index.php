<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Flo Mini</title>
    <link rel="stylesheet" href="style.css">
    <style>
      
        footer {
            background-color: #FF6600;
            color: #fef5f5ff;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        footer hr {
            border: 0;
            border-top: 1px solid #fff;
            margin: 10px 0;
        }

        footer p {
            margin: 5px 0;
            font-size: 16px;
            
        }
    </style>
</head>
<body>

<header>
    <h1><span class="flo">Flo</span> <span class="mini">Mini</span></h1>
    <p>Her Adımda Konfor ve Stil</p>
</header>

<div class="slider-container">
    <button class="arrow arrow-left" onclick="slideLeft()">&#10094;</button>
    <div class="slider" id="slider">
        <img src="images/slider1.jpg" alt="Slider 1">
        <img src="images/slider2.png" alt="Slider 2">
        <img src="images/slider3.jpg" alt="Slider 3">
        <img src="images/slider4.png" alt="Slider 4">
        <img src="images/slider5.png" alt="Slider 5">
    </div>
    <button class="arrow arrow-right" onclick="slideRight()">&#10095;</button>
</div>

<script>
let i = 0;
const s = document.getElementById('slider');
function left(){ if(i>0){ i--; s.style.transform=`translateX(-${i*50}%)`; } }
function right(){ if(i<s.children.length-2){ i++; s.style.transform=`translateX(-${i*50}%)`; } }
function slideLeft(){ left(); }
function slideRight(){ right(); }
</script>

<div class="categories">
    <a href="woman.php"><img src="images/woman.png" alt="Kadın"></a>
    <a href="man.php"><img src="images/man.png" alt="Erkek"></a>
    <a href="girl.php"><img src="images/girl.png" alt="Kız Çocuk"></a>
    <a href="boy.php"><img src="images/boy.png" alt="Erkek Çocuk"></a>
</div>

<!-- Footer -->
<footer>
    <hr>
    <p>İletişim: info@flomini.com | Telefon: 0123 456 78 90 | Adres: Flo Mini  İstanbul</p>
    <p>Tüm hakları Flo Mini’ye aittir.</p>
</footer>

</body>
</html>

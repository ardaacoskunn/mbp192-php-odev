<?php
//kullanıcı adı verisi kontrolü 
if (isset($_POST['kullanici_adi'])) {

    $kullaniciAdi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    // tüm alanlar dolduruldu mu diye kontrol kısmı 
    if (empty($kullaniciAdi) || empty($sifre)) {
        echo "<h3 style='color:red;'>Lütfen tüm alanları doldurun.</h3>";
    }
    // bilgiler doğruysa giriş başarılı onun kontrolü 
    elseif ($kullaniciAdi == "admin" && $sifre == "1234") {
        echo "<h3 style='color:green;'>Giriş başarılı, hoş geldiniz admin.</h3>";
    }
    // bilgiler yanlışsa yapılacak olan kontrol 
    else {
        echo "<h3 style='color:red;'>Kullanıcı adı veya şifre hatalı.</h3>";
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrol Kısmı </title>
</head>

<body>
    <br>
    <a href="login.php">Geri Dön</a>
</body>

</html>
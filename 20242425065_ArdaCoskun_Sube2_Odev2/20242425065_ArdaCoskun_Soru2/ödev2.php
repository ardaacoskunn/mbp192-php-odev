<?php

// Kişisel Bilgilerim
$adSoyad = "Arda Coşkun";
$unvan = "Bilgisayar Programcılığı Öğrencisi";
$sehir = "İzmir, Türkiye";
$email = "arda.pmc1907@gmail.com";


// Yetenekler kısmı (Bar)
$yetenek1 = "PHP Programlama";
$seviye1 = "90%";
$yetenek2 = "Veritabanı (SQL)";
$seviye2 = "80%";
$yetenek3 = "HTML / CSS";
$seviye3 = "95%";

// eğitim bilgileri (dashboard kısmı)
$okulAdi = "İzmir Ekonomi Üniversitesi";
$donem = "2. Sınıf (2024 - Günümüz)";
$mesaj = "Web tabanlı uygulama geliştirme ve PHP teknolojileri üzerine uzmanlaşıyorum.";

// footer ve tarih kısmı 
$altBilgi = "Computer Programming Dept.";
$guncelYil = date("Y"); // otomatik yıl
?>

<!DOCTYPE html>
<html>

<head>
    <title><?php echo $adSoyad; ?> CV</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Roboto'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        html,
        body,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: "Roboto", sans-serif
        }
    </style>
</head>

<body class="w3-light-grey">

    <div class="w3-content w3-margin-top" style="max-width:1400px;">
        <div class="w3-row-padding">

            <div class="w3-third">
                <div class="w3-white w3-text-grey w3-card-4">
                    <div class="w3-display-container">
                        <img src="profil.jpg" style="width:100%; display:block; margin:auto;" alt="Arda Coşkun">
                        <div class="w3-display-bottomleft w3-container w3-text-black">
                            <h2 style="color:white; text-shadow: 2px 2px 4px #000;"><?php echo $adSoyad; ?></h2>
                        </div>
                    </div>
                    <div class="w3-container">
                        <p><i
                                class="fa fa-briefcase fa-fw w3-margin-right w3-large w3-text-teal"></i><?php echo $unvan; ?>
                        </p>
                        <p><i class="fa fa-home fa-fw w3-margin-right w3-large w3-text-teal"></i><?php echo $sehir; ?>
                        </p>
                        <p><i
                                class="fa fa-envelope fa-fw w3-margin-right w3-large w3-text-teal"></i><?php echo $email; ?>
                        </p>
                        <hr>

                        <p class="w3-large"><b><i
                                    class="fa fa-asterisk fa-fw w3-margin-right w3-text-teal"></i>Yetenekler</b></p>
                        <p><?php echo $yetenek1; ?></p>
                        <div class="w3-light-grey w3-round-xlarge w3-small">
                            <div class="w3-container w3-center w3-round-xlarge w3-teal"
                                style="width:<?php echo $seviye1; ?>"><?php echo $seviye1; ?></div>
                        </div>
                        <p><?php echo $yetenek2; ?></p>
                        <div class="w3-light-grey w3-round-xlarge w3-small">
                            <div class="w3-container w3-center w3-round-xlarge w3-teal"
                                style="width:<?php echo $seviye2; ?>"><?php echo $seviye2; ?></div>
                        </div>
                        <p><?php echo $yetenek3; ?></p>
                        <div class="w3-light-grey w3-round-xlarge w3-small">
                            <div class="w3-container w3-center w3-round-xlarge w3-teal"
                                style="width:<?php echo $seviye3; ?>"><?php echo $seviye3; ?></div>
                        </div>
                        <br>
                    </div>
                </div><br>
            </div>

            <div class="w3-twothird">
                <div class="w3-container w3-card w3-white w3-margin-bottom">
                    <h2 class="w3-text-grey w3-padding-16"><i
                            class="fa fa-graduation-cap fa-fw w3-margin-right w3-xxlarge w3-text-teal"></i>Eğitim
                        Bilgileri</h2>
                    <div class="w3-container">
                        <h5 class="w3-opacity"><b><?php echo $okulAdi; ?></b></h5>
                        <h6 class="w3-text-teal"><i
                                class="fa fa-calendar fa-fw w3-margin-right"></i><?php echo $donem; ?></h6>
                        <p><?php echo $mesaj; ?></p>
                        <hr>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer class="w3-container w3-teal w3-center w3-margin-top">
        <p><?php echo $altBilgi; ?> | İzmir Ekonomi Üniversitesi</p>
        <p>© <?php echo $guncelYil; ?> | Hazırlayan: <?php echo $adSoyad; ?></p>
    </footer>

</body>

</html>
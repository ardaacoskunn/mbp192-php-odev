<?php
// html kısmından veri geldi mi kontrolü
if (isset($_POST['hesapla_butonu'])) {

    // gelen verileri al ve veri dönüşümü yaptır
    $urun_adi = $_POST['urun_adi'];
    $fiyat = (float) $_POST['urun_fiyati'];
    $adet = (int) $_POST['urun_adedi'];
    $kdv_oran = (float) $_POST['kdv_orani'];
    $indirim_kodu = $_POST['indirim_kodu'];

    // küçük hesaplar
    $ara_toplam = $fiyat * $adet;
    $kdv_tutari = $ara_toplam * ($kdv_oran / 100);

    // indirim kontrolü
    $indirim_orani = 0;
    $uygulanan_kod = "Yok";

    if ($indirim_kodu == "IND20") {
        $indirim_orani = 20;
        $uygulanan_kod = "IND20 (%20)";
    } elseif ($indirim_kodu == "IND50") {
        $indirim_orani = 50;
        $uygulanan_kod = "IND50 (%50)";
    }

    $indirim_tutari = $ara_toplam * ($indirim_orani / 100);

    // genel toplam
    // ara toplam + KDV - İndirim
    $genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;

    // ekrana yazdırma
    echo "<h2>Sipariş Özeti</h2>";
    echo "<b>Ürün Adı:</b> " . $urun_adi . "<br>";
    echo "<b>Birim Fiyat:</b> " . $fiyat . " TL<br>";
    echo "<b>Adet:</b> " . $adet . "<br>";
    echo "<hr>";
    echo "<b>Ara Toplam:</b> " . $ara_toplam . " TL<br>";
    echo "<b>KDV Tutarı (" . $kdv_oran . "%):</b> " . $kdv_tutari . " TL<br>";
    echo "<b>Uygulanan İndirim:</b> " . $uygulanan_kod . " (" . $indirim_tutari . " TL)<br>";
    echo "<hr>";
    echo "<h3>Genel Toplam: " . $genel_toplam . " TL</h3>";

} else {
    echo "Lütfen önce formu doldurun!";
}
?>

<br>
<a href="index.html">Yeni Hesaplama Yap</a>
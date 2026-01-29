<?php
date_default_timezone_set("Europe/Istanbul");

$ip = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Bilinmiyor';
$referer = $_SERVER['HTTP_REFERER'] ?? 'Doğrudan';
$time = date("Y-m-d H:i:s");

$country = "Bilinmiyor";
$city = "Bilinmiyor";

$geo = @file_get_contents("http://ip-api.com/json/$ip?lang=tr");
if ($geo !== false) {
    $geoData = json_decode($geo, true);
    if ($geoData && $geoData['status'] === 'success') {
        $country = $geoData['country'];
        $city = $geoData['city'];
    }
}

$logLine =
"[$time]
IP: $ip
Ülke: $country
Şehir: $city
Tarayıcı: $userAgent
Referer: $referer
--------------------------\n";

file_put_contents("logs.txt", $logLine, FILE_APPEND);

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($_POST["password"] === "tavusum") {
        header("Location: index2.html");
        exit;
    } else {
        $error = "maalesef yanlış oldu tavusum iyi düşün";
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <title>...</title>
  <link rel="stylesheet" href="special.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
</head>
<body>
<div class="center">
  <input type="checkbox" id="show">
  <label for="show" class="show-btn">
    dikkat: sadece tavusum girebilir!
  </label>

  <div class="container">
    <label for="show" class="close-btn fas fa-times"></label>
    <div class="text">Giriş Formu</div>

    <form method="POST">
      <div class="data">
        <label>Şifre:</label>
        <input type="password" name="password" required>
      </div>

      <div class="forgot-pass">
        <a href="#">şifreni unuttuysan bütün hersey boşa gitti... t ile baslar</a>
      </div>

      <?php if ($error): ?>
        <p style="color:red;text-align:center;"><?php echo $error; ?></p>
      <?php endif; ?>

      <div class="btn">
        <div class="inner"></div>
        <button type="submit">hadi tavusum</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>

<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "rehberlik";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isim = $_POST["isim"];
    $soyisim = $_POST["soyisim"];
    $kullanici_adi = $_POST["kullanici_adi"];
    $sifre = password_hash($_POST["sifre"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO ogrenciler (isim, soyisim, kullanici_adi, sifre) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $isim, $soyisim, $kullanici_adi, $sifre);

    if ($stmt->execute()) {
        $mesaj = "Kayıt başarılı! Giriş yapabilirsiniz.";
    } else {
        $mesaj = "Hata: Kullanıcı adı zaten kayıtlı olabilir.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="simge.png">
  <title>Öğrenci Kayıt</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #f0f7ff, #d9f1fa);
      padding: 50px;
      color: #1d3557;
	  
    }
    .form-box {
      max-width: 500px;
      margin: auto;
      background-color: #ffffffee;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #1d3557;
    }
    label {
      display: block;
      margin-top: 15px;
    }
    input {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-top: 5px;
    }
    button {
      background-color: #6c5ce7;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      margin-top: 25px;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background-color: #574b90;
    }
    .mesaj {
      margin-top: 20px;
      text-align: center;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="form-box">
  <h2>Öğrenci Kayıt</h2>

  <?php if ($mesaj): ?>
    <div class="mesaj"><?= $mesaj ?></div>
  <?php endif; ?>

  <form action="" method="POST">
    <label>İsim:</label>
    <input type="text" name="isim" required>

    <label>Soyisim:</label>
    <input type="text" name="soyisim" required>

    <label>Kullanıcı Adı:</label>
    <input type="text" name="kullanici_adi" required>

    <label>Şifre:</label>
    <input type="password" name="sifre" required>

    <button type="submit">Kaydol</button>
  </form>
</div>
<div style="text-align: center; margin-top: 30px;">
    <a href="index.php" style="
        background-color: #6c5ce7;
            color: white;
            width:%100;
			padding: 10px ;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        " onmouseover="this.style.backgroundColor='#574b90'" onmouseout="this.style.backgroundColor='#2d98da'">
            ⬅ Ana Sayfaya Dön
    </a>
</div>
</body>
</html>

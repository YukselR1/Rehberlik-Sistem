<?php
session_start();
$conn = new mysqli("localhost", "root", "", "rehberlik");

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

$ogretmen_email = $_POST["ogretmen_email"];
$konu = $_POST["konu"];
$mesaj = $_POST["mesaj"];
$ogrenci_kullanici_adi = $_SESSION["ogrenci_kullanici_adi"];

$sql = "INSERT INTO mesajlar (ogretmen_email, ogrenci_kullanici_adi, konu, mesaj)
        VALUES ('$ogretmen_email', '$ogrenci_kullanici_adi', '$konu', '$mesaj')";

if ($conn->query($sql) === TRUE) {
    echo "Mesaj başarıyla gönderildi.";
} else {
    echo "Hata: " . $conn->error;
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="simge.png">
  <title>Mesaj Gönder</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #f1f8ff, #d0f0f7);
      padding: 50px;
      color: #1d3557;
    }
    .form-box {
      max-width: 600px;
      margin: auto;
      background-color: #ffffffcc;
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
      margin-top: 20px;
    }
    select, input[type="text"], textarea {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-top: 5px;
      font-size: 16px;
    }
    button {
      background-color: #1d3557;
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
      background-color: #e63946;
    }
    .message {
      margin-top: 20px;
      text-align: center;
      font-weight: bold;
    }
    .success {
      color: green;
    }
    .error {
      color: red;
    }
  </style>
</head>
<body>

<div class="form-box">
  <h2>Öğretmene Mesaj Gönder</h2>

  <?php if ($success): ?>
    <div class="message success"><?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="message error"><?= $error ?></div>
  <?php endif; ?>

  <form action="" method="POST">
    <label for="ogretmen">Öğretmen Seçiniz:</label>
    <select name="ogretmen" required>
      <option value="">-- Seçin --</option>
      <option>Öğretmen1</option>
      <option>Öğretmen2</option>
      <option>Öğretmen3</option>
      <option>Öğretmen4</option>
      <option>Öğretmen5</option>
      <option>Öğretmen6</option>
      <option>Öğretmen7</option>
      <option>Öğretmen8</option>
      <option>Öğretmen9</option>
      <option>Öğretmen10</option>
    </select>

    <label for="konu">Konu:</label>
    <input type="text" name="konu" required>

    <label for="mesaj">Mesajınız:</label>
    <textarea name="mesaj" rows="6" required></textarea>

    <button type="submit">Mesajı Gönder</button>
  </form>
</div>

</body>
</html>

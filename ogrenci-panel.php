<?php
session_start();

if (!isset($_SESSION["ogrenci_kullanici_adi"]) || !isset($_SESSION["isim"]) || !isset($_SESSION["ogrenci_id"])) {
    header("Location: ogrenci-giris.php");
    exit;
}

$ogrenci_kullanici_adi = $_SESSION["ogrenci_kullanici_adi"];
$isim = $_SESSION["isim"];
$ogrenci_id = $_SESSION["ogrenci_id"];
$gonderildi = false;
$hata = "";

// Mesaj gönderimi işlemi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["mesaj_gonder"])) {
    $ogretmen_email = $_POST["ogretmen_email"];
    $mesaj = $_POST["mesaj"];
    $konu = "Rehberlik Mesajı";
    $headers = "From: rehberlik@site.com";

    $conn = new mysqli("localhost", "root", "", "rehberlik");
    if ($conn->connect_error) die("Veritabanı bağlantı hatası");

    $stmt = $conn->prepare("INSERT INTO mesajlar (ogrenci_id, ogrenci_isim, ogretmen_email, mesaj) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $ogrenci_id, $isim, $ogretmen_email, $mesaj);

    if ($stmt->execute()) {
        mail($ogretmen_email, $konu, $mesaj, $headers);
        $gonderildi = true;
    } else {
        $hata = "Mesaj kaydedilemedi.";
    }

    $stmt->close();
    $conn->close();
}

// Mesaj geçmişi görüntüleme
$mesajlar = [];
if (isset($_POST["mesajlari_goster"])) {
    $conn = new mysqli("localhost", "root", "", "rehberlik");
    if ($conn->connect_error) die("Veritabanı bağlantı hatası");

    $sql = "SELECT * FROM mesajlar WHERE ogrenci_id = $ogrenci_id ORDER BY tarih DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $mesajlar[] = $row;
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
	<link rel="icon" type="image/png" href="simge.png">
    <title>Öğrenci Paneli</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f1f2f6;
            padding: 40px;
        }
        .panel {
            max-width: 900px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2d98da;
            text-align: center;
        }
        .butonlar {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        button, input[type="submit"] {
            padding: 10px 20px;
            background-color: #0984e3;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 15px;
        }
        textarea, select {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 10px;
        }
        .mesaj-formu {
            margin-top: 30px;
        }
        .mesaj-kutu {
            background-color: #f7f7f7;
            padding: 20px;
            margin-top: 20px;
            border-left: 5px solid #00cec9;
            border-radius: 12px;
        }
        .yanit {
            margin-top: 10px;
            background-color: #dfe6e9;
            padding: 15px;
            border-radius: 10px;
        }
        small {
            color: gray;
        }
    </style>
</head>
<body>

<div class="panel">
    <h2>🎓 Merhaba, <?php echo htmlspecialchars($isim); ?>!</h2>

   <form method="post" class="mesaj-formu">
    <label for="ogretmen_email">📩 Öğretmen Seç:</label><br>
    <select name="ogretmen_email" required>
        <option value="">-- Seçiniz --</option>
        <option value="yukselrabia47@gmail.com">öğretmen1</option>
        <option value="yukselrabia47@gmail.com">öğretmen2</option>
        <option value="yukselrabia47@gmail.com">öğretmen3</option>
    </select><br><br>

    <label for="mesaj">✍️ Mesajınız:</label><br>
    <textarea name="mesaj" rows="5" required></textarea><br><br>

    <div class="butonlar">
        <input type="submit" name="mesaj_gonder" value="Mesaj Gönder">
    </div>
</form>

<!-- Mesajları Gösterme Butonu Ayrı Formda -->
<form method="post">
    <div class="butonlar">
        <button type="submit" name="mesajlari_goster">Mesajlarımı Görüntüle</button>
    </div>
</form>

    <?php if ($gonderildi): ?>
        <p style="color: green;">✅ Mesajınız gönderildi ve kaydedildi.</p>
    <?php elseif (!empty($hata)): ?>
        <p style="color: red;">❌ <?php echo $hata; ?></p>
    <?php endif; ?>

    <?php if (count($mesajlar) > 0): ?>
        <h3 style="margin-top: 40px;">📂 Gönderilen Mesajlar & Yanıtlar</h3>
        <?php foreach ($mesajlar as $mesaj): ?>
            <div class="mesaj-kutu">
                <strong>Gönderilen Öğretmen:</strong> <?php echo $mesaj["ogretmen_email"]; ?><br>
                <strong>Mesaj:</strong><br><?php echo nl2br(htmlspecialchars($mesaj["mesaj"])); ?><br>
                <small>📅 <?php echo $mesaj["tarih"]; ?></small>
                <?php if (!empty($mesaj["yanit"])): ?>
                    <div class="yanit">
                        <strong>📢 Öğretmen Yanıtı:</strong><br><?php echo nl2br(htmlspecialchars($mesaj["yanit"])); ?>
                    </div>
                <?php else: ?>
                    <em>⏳ Yanıt bekleniyor...</em>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
<div style="text-align: center; margin-top: 30px;">
    <a href="index.php" style="
        background-color: #2d98da;
        color: white;
        padding: 12px 24px;
        text-decoration: none;
        border-radius: 12px;
        font-weight: bold;
        display: inline-block;
        transition: 0.3s;
    " onmouseover="this.style.backgroundColor='#74b9ff'" onmouseout="this.style.backgroundColor='#2d98da'">
        ⬅ Ana Sayfaya Dön
    </a>
</div>

</body>
</html>

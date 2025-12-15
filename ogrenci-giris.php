<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = $_POST["kullanici_adi"];
    $sifre = $_POST["sifre"];

    $baglanti = new mysqli("localhost", "root", "", "rehberlik");
    if ($baglanti->connect_error) {
        die("Bağlantı hatası: " . $baglanti->connect_error);
    }

    $sql = "SELECT * FROM ogrenciler WHERE kullanici_adi = ?";
    $stmt = $baglanti->prepare($sql);
    $stmt->bind_param("s", $kullanici_adi);
    $stmt->execute();
    $sonuc = $stmt->get_result();

    if ($sonuc->num_rows === 1) {
        $row = $sonuc->fetch_assoc();
        if (password_verify($sifre, $row["sifre"])) {
			$_SESSION["ogrenci_kullanici_adi"] = $row["kullanici_adi"]; 
$_SESSION["ogrenci_id"] = $row["id"];
    $_SESSION["isim"] = $row["isim"];
    $_SESSION["ogrenci_kullanici_adi"] = $row["kullanici_adi"]; // EKLE
    header("Location: ogrenci-panel.php");
    exit;
        } else {
            $hata = "Hatalı şifre!";
        }
    } else {
        $hata = "Kullanıcı bulunamadı!";
    }

    $stmt->close();
    $baglanti->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="simge.png">
	<title>Öğrenci Giriş</title>
    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .giris-formu {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 350px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #6c5ce7;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #574b90;
        }

        .hata {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

        .kayit-link {
            text-align: center;
            margin-top: 15px;
        }

        .kayit-link a {
            color: #6c5ce7;
            text-decoration: none;
        }
    </style>
</head>
<body>
   <div class="giris-formu">
    <h2>Öğrenci Giriş</h2>
    <?php if (!empty($hata)) echo "<div class='hata'>$hata</div>"; ?>
    <form method="POST" action="">
        <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button type="submit">Giriş Yap</button>
    </form>

    <div class="kayit-link">
        Hesabın yok mu? <a href="ogrenci-kayit.php">Kayıt Ol</a>
    </div>

    <!-- ANA SAYFAYA DÖN BUTONU BURAYA -->
    <div style="text-align: center; margin-top: 20px;">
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
</div>
</body>
</html>

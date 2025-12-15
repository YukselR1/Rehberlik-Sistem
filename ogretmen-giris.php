<?php
session_start();

// Öğretmen e-posta listesi (gerçek sistemde veri tabanından alınmalı)
$ogretmenler = [
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
    "yukselrabia47@gmail.com",
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    if (in_array($email, $ogretmenler)) {
        $_SESSION["ogretmen_email"] = $email;
        header("Location: ogretmen-panel.php");
        exit;
    } else {
        $hata = "E-posta listede bulunamadı.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
	<link rel="icon" type="image/png" href="simge.png">
    <title>Öğretmen Giriş</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f0f0ff;
        }

        .giris-kutu {
            max-width: 400px;
            margin: 80px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #5f4b8b;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        input[type="email"] {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #ccc;
            background: #f9f8fd;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #6c5ce7;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #574b90;
        }

        .hata {
            margin-top: 20px;
            padding: 10px;
            background: #f8d7da;
            border-left: 6px solid #e74c3c;
            color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="giris-kutu">
        <h2>Öğretmen Girişi</h2>
        <form method="POST">
            <label for="email">E-posta Adresi</label>
            <input type="email" name="email" id="email" required>

            <button type="submit">Giriş Yap</button>

            <?php if (!empty($hata)): ?>
                <div class="hata"><?php echo $hata; ?></div>
            <?php endif; ?>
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

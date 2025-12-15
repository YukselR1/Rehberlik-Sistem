<?php
session_start();

if (!isset($_SESSION["ogretmen_email"])) {
    header("Location: ogretmen-giris.php");
    exit;
}

$ogretmen = $_SESSION["ogretmen_email"];

// Veritabanı bağlantısı
$conn = new mysqli("localhost", "root", "", "rehberlik");
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}

// Yanıt gönderme
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["mesaj_id"], $_POST["yanit"])) {
    $mesaj_id = intval($_POST["mesaj_id"]);
    $yanit = $conn->real_escape_string($_POST["yanit"]);
    $conn->query("UPDATE mesajlar SET yanit = '$yanit' WHERE id = $mesaj_id");
}

$mesajlar = [];
$sql = "SELECT * FROM mesajlar WHERE ogretmen_email = '$ogretmen' ORDER BY tarih DESC";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $mesajlar[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
	<link rel="icon" type="image/png" href="simge.png">
    <title>Öğretmen Paneli</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #eaf0ff;
            margin: 0;
            padding: 0;
        }
        .panel {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 30px 40px;
        }
        h2 {
            color: #2d3436;
            text-align: center;
        }
        .info {
            text-align: center;
            color: #636e72;
            margin-bottom: 30px;
        }
        .mesaj-kutu {
            background-color: #f1f2f6;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            border-left: 5px solid #6c5ce7;
        }
        .mesaj-kutu strong {
            color: #2f3542;
        }
        .mesaj-kutu small {
            color: #636e72;
            font-style: italic;
        }
        .yanit-kutusu {
            margin-top: 15px;
        }
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            resize: vertical;
        }
        button {
            margin-top: 8px;
            background-color: #6c5ce7;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        .yanit-goster {
            margin-top: 10px;
            background: #dfe6e9;
            padding: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="panel">
        <h2>Öğretmen Paneli</h2>
        <p class="info">Giriş yapan öğretmen: <strong><?php echo htmlspecialchars($ogretmen); ?></strong></p>

        <h3>📩 Gelen Mesajlar</h3>

        <?php if (count($mesajlar) > 0): ?>
            <?php foreach ($mesajlar as $mesaj): ?>
                <div class="mesaj-kutu">
                    <strong>Gönderen:</strong> <?php echo htmlspecialchars($mesaj["ogrenci_kullanici_adi"]); ?><br>
                    <strong>Konu:</strong> <?php echo htmlspecialchars($mesaj["konu"]); ?><br>
                    <strong>Mesaj:</strong><br>
                    <?php echo nl2br(htmlspecialchars($mesaj["mesaj"])); ?><br>
                    <small>🕒 <?php echo $mesaj["tarih"]; ?></small>

                    <?php if ($mesaj["yanit"]): ?>
                        <div class="yanit-goster">
                            <strong>Yanıtınız:</strong><br>
                            <?php echo nl2br(htmlspecialchars($mesaj["yanit"])); ?>
                        </div>
                    <?php else: ?>
                        <form method="POST" class="yanit-kutusu">
                            <textarea name="yanit" rows="3" placeholder="Yanıtınızı buraya yazın..." required></textarea>
                            <input type="hidden" name="mesaj_id" value="<?php echo $mesaj["id"]; ?>">
                            <button type="submit">Yanıtla</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="info">Henüz mesaj yok.</p>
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

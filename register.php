<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Öğrenci Kayıt</title>
  <style>
    body {
      font-family: Arial;
      background-color: #f9f9f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-box {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 300px;
      border-top: 10px solid #000080; /* Lacivert */
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background-color: #E63946; /* Kırmızı */
      color: #fff;
      padding: 10px;
      width: 100%;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background-color: #F76C5E; /* Turuncu */
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Kayıt Ol</h2>
    <form action="register.php" method="POST">
      <input type="text" name="fullname" placeholder="Ad Soyad" required>
      <input type="text" name="username" placeholder="Kullanıcı Adı" required>
      <input type="password" name="password" placeholder="Şifre" required>
      <button type="submit" name="submit">Kayıt Ol</button>
    </form>
  </div>

<?php
if (isset($_POST['submit'])) {
    $conn = new mysqli("localhost", "root", "", "rehberlik");

    if ($conn->connect_error) {
        die("Bağlantı hatası: " . $conn->connect_error);
    }

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO students (fullname, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $username, $password);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Kayıt başarılı!</p>";
    } else {
        echo "<p style='color:red;'>Hata: " . $conn->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
</body>
</html>

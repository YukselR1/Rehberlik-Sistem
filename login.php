<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Öğrenci Giriş</title>
  <style>
    body {
      font-family: Arial;
      background-color: #f2f2f2;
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
      border-top: 10px solid #000080;
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background-color: #457b9d;
      color: #fff;
      padding: 10px;
      width: 100%;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background-color: #1d3557;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Öğrenci Giriş</h2>
    <form action="login.php" method="POST">
      <input type="text" name="username" placeholder="Kullanıcı Adı" required>
      <input type="password" name="password" placeholder="Şifre" required>
      <button type="submit" name="login">Giriş Yap</button>
    </form>
  </div>

<?php
session_start();
if (isset($_POST['login'])) {
    $conn = new mysqli("localhost", "root", "", "rehberlik");

    if ($conn->connect_error) {
        die("Bağlantı hatası: " . $conn->connect_error);
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['student_id'] = $row['id'];
            $_SESSION['student_name'] = $row['fullname'];
            header("Location: mesaj-gonder.php");
            exit();
        } else {
            echo "<p style='color:red; text-align:center;'>Hatalı şifre.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Kullanıcı bulunamadı.</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
</body>
</html>

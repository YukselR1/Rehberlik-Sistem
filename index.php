<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="simge.png">

  <title>Mentörüm Yanımda</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e0f7fa, #f1f8ff);
      color: #1d3557;
    }
    header {
      background-color: #1d3557;
      color: white;
      padding: 40px 0;
      text-align: center;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }
    header h1 {
      font-size: 40px;
      margin-bottom: 10px;
    }
    header p {
      font-size: 18px;
      opacity: 0.9;
    }
    nav {
      margin-top: 20px;
    }
    nav a {
      margin: 0 15px;
      color: #f1faee;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .container {
      padding: 50px 10%;
    }
    .welcome-box {
      background-color: #ffffffcc;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    .welcome-box h2 {
      font-size: 30px;
      margin-bottom: 10px;
    }
    .welcome-box p {
      font-size: 18px;
      line-height: 1.6;
    }
    .buttons {
      margin-top: 25px;
    }
    .buttons a {
      display: inline-block;
      background-color: #457b9d;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      margin: 10px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .buttons a:hover {
      background-color: #e63946;
    }
    .ogretmenler {
      margin-top: 60px;
    }
    .ogretmenler h3 {
      font-size: 24px;
      margin-bottom: 20px;
      text-align: center;
      color: #1d3557;
    }
    .ogretmen-kartlar {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    .kart {
      background-color: #fff;
      border-radius: 10px;
      padding: 20px;
      width: 230px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    .kart h4 {
      color: #457b9d;
      margin-bottom: 5px;
    }
    .kart p {
      font-size: 14px;
      color: #333;
    }
    footer {
      background-color: #1d3557;
      color: white;
      text-align: center;
      padding: 20px 0;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<header>
<div style="display: flex; align-items: center; justify-content: center; gap: 20px; margin-top: 30px;">
  <img src="amblem.jpg" alt="Amblem" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">
  <div>
    <h1 style="font-size: 36px; margin: 0;">Mentörüm Yanımda</h1>
    <p style="font-size: 18px; margin: 5px 0 0;">Öğrencilerimizi en iyi şekilde desteklemek için buradayız!</p>
  </div>
</div>
  <nav>
    <a href="#giris">Giriş/Kayıt</a>
    <a href="#ogretmenler">Öğretmenlerimiz</a>
    <a href="#iletisim">İletişim</a>
  </nav>
</header>

<div class="container">

  <div class="welcome-box">
    <h2>Hoş Geldiniz!</h2>
    <p>
      Öğrenciler, öğretmenler ile iletişim kurarak sıkıntılarını dile getirebilir ve onlardan rehberlik alabilirler.
      Yardımcı olabileceğimiz her konuda biz buradayız! 💙 Sistemimiz tamamen ücretsizdir.
    </p>
    <div class="buttons" id="giris">
      <a href="ogrenci-kayit.php">👩‍🎓 Öğrenci Kayıt</a>
      <a href="ogrenci-giris.php">🔑 Öğrenci Giriş</a>
      <a href="ogretmen-giris.php">🧑‍🏫 Öğretmen Giriş</a>
    </div>
  </div>

  <div class="ogretmenler" id="ogretmenler">
    <h3>Öğretmenlerimiz</h3>
    <div class="ogretmen-kartlar">
      <div class="kart">
        <h4>Öğretmen1</h4>
        <p>Psikolojik Danışmanlık</p>
      </div>
      <div class="kart">
        <h4>Öğretmen2</h4>
        <p>Motivasyon & Hedef Belirleme</p>
      </div>
      <div class="kart">
        <h4>Öğretmen3</h4>
        <p>Akademik Rehberlik</p>
      </div>
      <div class="kart">
        <h4>Öğretmen4</h4>
        <p>Aile İletişimi</p>
      </div>
      <div class="kart">
        <h4>Öğretmen5</h4>
        <p>Kişisel Gelişim</p>
      </div>
      <div class="kart">
        <h4>Öğretmen6</h4>
        <p>Sınav Kaygısı</p>
      </div>
      <div class="kart">
        <h4>Öğretmen7</h4>
        <p>Sosyal İlişkiler</p>
      </div>
      <div class="kart">
        <h4>Öğretmen8</h4>
        <p>Ders Planlama</p>
      </div>
      <div class="kart">
        <h4>Öğretmen9</h4>
        <p>Özgüven Sorunları</p>
      </div>
      <div class="kart">
        <h4>Öğretmen10</h4>
        <p>Meslek Seçimi</p>
      </div>
    </div>
  </div>

</div>

<footer>
  &copy; 2025 Öğrenci Rehberlik Servisi | Tüm Hakları Saklıdır
</footer>

</body>
</html>

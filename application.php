<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="favicon.ico" type="image/ico">
 <meta charset="UTF-8">
 <title>Подача заявки - Водить.РФ</title>
 <style>
 body { margin: 0; font-family: Arial, sans-serif; background: url('background.jpg') no-repeat center center fixed; background-size: cover; color: #fff; }
 .overlay { background: rgba(0, 0, 0, 0.6); padding: 20px; border-radius: 10px; margin: 20px auto; width: 60%; backdrop-filter: blur(5px); }
 .section { background: rgba(0, 0, 0, 0.3); padding: 30px; border-radius: 10px; }
 
 label { display: block; margin-top: 15px; }
 input, select { width: 100%; padding: 10px; margin-top: 5px; border-radius: 5px; border: none; box-sizing: border-box; }
 button { width: 100%; padding: 12px; background: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; font-weight: bold; }
 button:hover { background: #0056b3; }
 </style>
</head>
<body>

<div class="overlay">
    <nav style="text-align: center; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.2);">
  <a href="index.php" style="color: #fff; margin: 0 15px; text-decoration: none; font-weight: bold;">Главная</a>
  <a href="profile.php" style="color: #fff; margin: 0 15px; text-decoration: none; font-weight: bold;">Личный кабинет</a>
</nav>
 <section class="section">
 <h1>Подача заявки на обучение</h1>
 <form action="submit_application.php" method="POST">
 
 <label>Выберите вид транспорта:</label>
 <select name="vessel_type" required>
  <option value="Яхта">Яхта</option>
  <option value="Катер">Катер</option>
  <option value="Лодка">Лодка</option>
  <option value="Круизный лайнер">Круизный лайнер</option>
  <option value="Моторная лодка">Моторная лодка</option>
 </select>
 
 <label>Удобное время занятий:</label>
 <input type="text" name="lesson_time" required>
 
 <label>Способ оплаты:</label>
 <select name="payment_method" required>
  <option value="СБП">СБП</option>
  <option value="Карта">Картой</option>
  <option value="Наличка">Наличными</option>
 </select>
 
 <button type="submit">Отправить заявку</button>
 </form>
 </section>
</div>

</body>
</html> 
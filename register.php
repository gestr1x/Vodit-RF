<!DOCTYPE html>
<html lang="ru">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Регистрация - Водить.РФ</title>
 <link rel="icon" href="favicon.ico" type="image/ico">
 <style>
 body { margin: 0; font-family: Arial, sans-serif; background: url('background.jpg') no-repeat center center fixed; background-size: cover; color: #fff; }
 .overlay { background: rgba(0, 0, 0, 0.6); padding: 20px; border-radius: 10px; margin: 20px auto; width: 60%; min-height: 80vh; backdrop-filter: blur(5px); }
 
 header { display: flex; align-items: center; justify-content: space-between; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.2); }
 .logo { width: 60px; height: 60px; border-radius: 50%; overflow: hidden; }
 .logo img { width: 100%; height: 100%; object-fit: cover; }
 
 nav { text-align: center; margin: 20px 0; }
 nav a { color: #fff; margin: 0 15px; text-decoration: none; font-weight: bold; }
 
 .section { background: rgba(0, 0, 0, 0.3); padding: 30px; border-radius: 10px; margin-top: 30px; }
 input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: none; box-sizing: border-box; }
 button { 
  width: 100%; 
  padding: 10px; 
  background: #007bff; 
  color: #fff; 
  border: none; 
  border-radius: 5px; 
  cursor: pointer; 
  font-weight: bold; 
}

button:hover {
  background: #0056b3;
}
 
 footer { text-align: center; margin-top: 50px; color: #ccc; font-size: 0.9em; }
 </style>
</head>
<body>

 <div class="overlay">
 <header>
 <div class="logo"><img src="logo.jpg" alt="Logo"></div>
 <h1>Регистрация нового курсанта</h1>
 </header>

 <nav> <h2>
 <a href="index.php">Вернуться на главную</a>
 <a href="login.php">Уже есть аккаунт?</a>
 </h2></nav>

 <section class="section">
 <form action="signup.php" method="POST">
 <label>ФИО:</label>
 <input type="text" name="fio" required>

 <label>Дата рождения:</label>
<input type="date" name="birth_date" required>

<label>Контактный номер телефона:</label>
<input type="tel" name="phone" placeholder="+7 (___) ___-__-__" required>

 <label>Email:</label>
 <input type="email" name="email" required>

 <label>Логин (уникальный, английские буквы и цифры, минимум 6 символов)</label>
 <input type="text" name="login" required>

 <label>Пароль: (минимум 8 символов)</label>
 <input type="password" name="password" required>

 <label>Подтверждение пароля:</label>
 <input type="password" name="password_confirm" required>

 <button type="submit">Зарегистрироваться</button>
 </form>
 </section>

 <footer>
 <p>&copy; 2026 Водить.РФ Информационная система обучения речному транспорту.</p>
 </footer>
 </div>

</body>
</html>
<!DOCTYPE html>
<html lang="ru">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Вход - Водить.РФ</title>
 <link rel="icon" href="favicon.ico" type="image/ico">
 <style>
 body { margin: 0; font-family: Arial, sans-serif; background: url('background.jpg') no-repeat center center fixed; background-size: cover; color: #fff; }
 .overlay { background: rgba(0, 0, 0, 0.6); padding: 20px; border-radius: 10px; margin: 20px auto; width: 60%; min-height: 80vh; backdrop-filter: blur(5px); }
 
 header { display: flex; align-items: center; justify-content: space-between; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.2); }
 .logo { width: 60px; height: 60px; border-radius: 50%; overflow: hidden; }
 .logo img { width: 100%; height: 100%; object-fit: cover; }
 
 nav { text-align: center; margin: 20px 0; }
 nav a { color: #fff; margin: 0 15px; text-decoration: none; font-weight: bold; }
 
 .section { background: rgba(0, 0, 0, 0.3); padding: 30px; border-radius: 10px; margin-top: 50px; }
 input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: none; box-sizing: border-box; }
 button { width: 100%; padding: 10px; background: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
 
 footer { text-align: center; margin-top: 50px; color: #ccc; font-size: 0.9em; }
 </style>
</head>
<body>

 <div class="overlay">
 <header>
  <div class="logo"><img src="logo.jpg" alt="Logo"></div>
  <h1>Вход в систему</h1>
 </header>

 <nav><h2>
  <a href="index.php">Вернуться на главную</a>
  <a href="register.php">Ещё не зарегистрировались?</a>
 </h2></nav>

 <section class="section">
  <form action="auth.php" method="POST">
  <label>Логин:</label>
  <input type="text" name="login" required>
  <label>Пароль:</label>
  <input type="password" name="password" required>
  <button type="submit">Войти</button>
  </form>
 </section>

 <footer>
  <p>&copy; 2026 Водить.РФ Информационная система обучения речному транспорту.</p>
 </footer>
 </div>

</body>
</html>
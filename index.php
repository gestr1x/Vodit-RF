<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Водить.РФ - Обучение управлению речным транспортом</title>
 <!-- Иконка страницы: используйте файл в формате .png или .ico -->
 <link rel="icon" href="favicon.ico" type="image/ico">
 <style>
  body { margin: 0; font-family: Arial, sans-serif; background: url('background.jpg') no-repeat center center fixed; background-size: cover; color: #fff; }
  .overlay { background: rgba(0, 0, 0, 0.6); padding: 20px; border-radius: 10px; margin: 20px auto; width: 85%; }
  
  header { display: flex; align-items: center; justify-content: space-between; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.2); }
  .logo { width: 100px; height: 100px; background: #fff; border-radius: 50%; } /* Слот для логотипа */
  
  nav { text-align: center; margin: 20px 0; }
  nav a { color: #fff; margin: 0 15px; text-decoration: none; font-weight: bold; }
  
  .section { background: rgba(255, 255, 255, 0.1); padding: 20px; margin-bottom: 20px; border-radius: 10px; backdrop-filter: blur(5px); }
  
  /* Сетка для блока обучения */
  .hero-section { display: flex; align-items: center; gap: 20px; }
  .hero-text { flex: 1; }
  .hero-img { width: 400px; height: 300px; background: #ccc; border-radius: 8px; } /* Слот для фото */
  
  .gallery { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
  .gallery img { width: 300px; height: 200px; object-fit: cover; border-radius: 5px; }
  
  .reviews { display: flex; flex-direction: column; gap: 15px; }
  .review-card { background: rgba(0, 0, 0, 0.3); padding: 15px; border-radius: 8px; }
  
  footer { text-align: center; padding: 20px; color: #ccc; font-size: 0.9em; border-top: 1px solid rgba(255,255,255,0.2); }
 </style>
</head>
<body>

 <div class="overlay">
  <header>
   <img src = "logo.jpg" class="logo"><!-- Логотип: 100x100 px -->
   <h1>Портал «Водить.РФ»</h1>
  </header>

<nav>
 <h2>
  <a href="index.php">Главная</a>

  <?php if (isset($_SESSION['user_id'])): ?>
   <!-- Если пользователь авторизован -->
   <a href="profile.php">Профиль</a>
   <a href="application.php">Оформить заявку</a>
   <a href="logout.php" style="color: gray; font-size: 0.8em;">Выйти из профиля</a>
  <?php else: ?>
   <!-- Если пользователь НЕ авторизован -->
   <a href="login.php">Вход</a>
   <a href="register.php">Регистрация</a>
  <?php endif; ?>
 </h2>
</nav>

  <section class="section hero-section">
   <div class="hero-text">
    <h2>Обучаем до капитана!</h2>
    <p>Очные обучающие курсы по вождению катеров, круизных лайнеров и яхт.</p>
   </div>
   <img src="hero.jpg" class = "hero-img"> <!-- 300 на 400 фотка-->
  </section>

  <section class="section">
   <h2>Наш флот</h2>
   <div class="gallery">
    <!-- Изображения галереи: 3 шт по 300x200 px -->
    <img src="boat1.jpg" alt="Катер">
    <img src="ship1.jpg" alt="Лайнер">
    <img src="yacht1.jpg" alt="Яхта">
   </div>
  </section>

  <section class="section">
   <h2>Отзывы курсантов</h2>
   <div class="reviews">
    <div class="review-card">
     <p><strong>Марченко.А :</strong> Отличные преподаватели! Получил и опыт и удостоверение</p>
    </div>
   </div>
  </section>

  <footer>
   <p>&copy; 2026 Водить.РФ. Информационная система обучения речному транспорту.</p>
  </footer>
 </div>

</body>
</html>
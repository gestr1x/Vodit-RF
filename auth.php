<?php
session_start();
// Отображение ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $login = trim($_POST['login'] ?? '');
 $password = $_POST['password'] ?? '';

 try {
  $db = new PDO("sqlite:" . __DIR__ . "/database.sqlite");
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Ищем пользователя по логину
  $stmt = $db->prepare("SELECT * FROM users WHERE login = :login");
  $stmt->execute([':login' => $login]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  // Проверка логина и пароля
  if ($user && password_verify($password, $user['password'])) {
   $_SESSION['user_id'] = $user['id'];
   $_SESSION['user_login'] = $user['login'];
   
   $message = "Авторизация прошла успешно.";
   $redirect = "profile.php";
  } else {
   $message = "Ошибка: Неверный логин или пароль.";
  }
 } catch (PDOException $e) {
  $message = "Ошибка соединения с базой данных.";
 }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
 <meta charset="UTF-8">
 <title>Вход | Речной Транспорт</title>
  <link rel="icon" href="favicon.ico" type="image/ico">
 <style>
  body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
  .box { background: #ffffff; padding: 40px; border-radius: 8px; text-align: center; border: 1px solid #d1d9e0; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 320px; }
  h2 { margin-bottom: 25px; color: #0056b3; }
  input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
  button { width: 100%; padding: 12px; background: #0056b3; border: none; border-radius: 4px; color: white; cursor: pointer; font-size: 16px; }
  button:hover { background: #004494; }
  a { color: #0056b3; text-decoration: none; display: block; margin-top: 15px; font-size: 0.9em; }
 </style>
</head>
<body>
 <div class="box">
  <?php if (!empty($message)): ?>
   <h2><?php echo $message; ?></h2>
   <?php if (isset($redirect)): ?>
    <script>setTimeout(() => window.location.href = '<?php echo $redirect; ?>', 5000);</script>
   <?php else: ?>
    <a href="javascript:history.back()">Назад</a>
   <?php endif; ?>
  <?php else: ?>
   <h2>Вход в систему</h2>
   <form method="POST">
    <input type="text" name="login" placeholder="Логин" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <button type="submit">Войти</button>
   </form>
   <a href="signup.php">Регистрация нового пользователя</a>
  <?php endif; ?>
 </div>
</body>
</html>
<?php
session_start(); // Обязательно в самом начале
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
  $db = new PDO("sqlite:" . __DIR__ . "/database.sqlite");
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Ошибка подключения: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fio = trim($_POST['fio'] ?? '');
  $login = trim($_POST['login'] ?? '');
  $password = $_POST['password'] ?? '';
  $password_confirm = $_POST['password_confirm'] ?? '';
  $birth_date = trim($_POST['birth_date'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $email = trim($_POST['email'] ?? '');

  // Валидация
  if ($password !== $password_confirm) die("Пароли не совпадают.");
  if (strlen($login) < 6 || strlen($password) < 8) die("Короткий логин или пароль.");

  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  try {
    $stmt = $db->prepare("INSERT INTO users (fio, login, password, birth_date, phone, email) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$fio, $login, $hashed_password, $birth_date, $phone, $email]);

    // АВТО-ЛОГИН: Записываем данные в сессию
    $_SESSION['user_login'] = $login;
    $_SESSION['user_id'] = $db->lastInsertId(); // ID последнего созданного пользователя

    $message = "Регистрация прошла успешно! Добро пожаловать, $login.";
    $redirect = "profile.php"; // Куда перенаправить
  } catch (PDOException $e) {
    $message = "Ошибка: Логин занят.";
  }
}
?>

<!-- Стилизация сообщения -->
<!DOCTYPE html>
<html lang="ru">
<head>
   <link rel="icon" href="favicon.ico" type="image/ico">
  <meta charset="UTF-8">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #0f0f12; color: #e0e0e0; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .box { background: #1a1a1f; padding: 30px; border-radius: 12px; text-align: center; border: 1px solid #333; }
    a { color: #55acee; text-decoration: none; display: block; margin-top: 15px; }
  </style>
</head>
<body>
  <div class="box">
    <h2><?php echo $message ?? 'Ошибка регистрации'; ?></h2>
    <?php if (isset($redirect)): ?>
      <script>setTimeout(() => window.location.href = '<?php echo $redirect; ?>', 5000);</script>
      <p>Перенаправление через 5 секунд</p>
    <?php else: ?>
      <a href="javascript:history.back()">Вернуться назад</a>
    <?php endif; ?>
  </div>
</body>
</html>
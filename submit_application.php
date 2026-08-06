<?php
session_start();

// Если пользователь не авторизован, отправляем его на вход
if (!isset($_SESSION['user_login'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $vessel_type = $_POST['vessel_type'] ?? '';
  $lesson_time = $_POST['lesson_time'] ?? '';
  $payment_method = $_POST['payment_method'] ?? '';
  
  // Получаем логин из сессии
  $user_login = $_SESSION['user_login'];

  try {
    $db = new PDO("sqlite:" . __DIR__ . "/database.sqlite");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // SQL запрос с учетом структуры вашей таблицы
    $stmt = $db->prepare("INSERT INTO applications (login, vessel_type, lesson_time, payment_method) VALUES (:login, :vessel, :time, :payment)");
    
    $stmt->execute([
      ':login'  => $user_login,
      ':vessel' => $vessel_type,
      ':time'  => $lesson_time,
      ':payment' => $payment_method
    ]);

    // Успех - перенаправляем в профиль
    header("Location: profile.php?status=success");
    exit();

  } catch (PDOException $e) {
    die("Ошибка сохранения заявки: " . $e->getMessage());
  }
} else {
  // Если зашли на файл просто так - перенаправляем на главную
  header("Location: index.php");
}
?>
<?php
// Включаем отображение всех ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
 // Используем полный путь к файлу
 $dbPath = __DIR__ . '/database.sqlite';
 $db = new PDO("sqlite:$dbPath");
 $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
 die("Ошибка подключения: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 // Получаем и проверяем, что все поля есть
 $fio = trim($_POST['fio'] ?? '');
 $login = trim($_POST['login'] ?? '');
 $password = $_POST['password'] ?? '';
 $password_confirm = $_POST['password_confirm'] ?? '';
 $birth_date = trim($_POST['birth_date'] ?? '');
 $phone = trim($_POST['phone'] ?? '');
 $email = trim($_POST['email'] ?? '');

 // Проверки
 if (empty($login) || empty($password)) {
  die("Ошибка: Заполните все поля.");
 }
 if ($password !== $password_confirm) {
  die("Ошибка: Пароли не совпадают.");
 }
 if (strlen($login) < 6 || strlen($password) < 8) {
  die("Ошибка: Логин от 6, пароль от 8 символов.");
 }

 $hashed_password = password_hash($password, PASSWORD_DEFAULT);

 // Обратите внимание: id мы НЕ передаем, SQLite сделает это сам
 $sql = "INSERT INTO users (fio, login, password, birth_date, phone, email) 
     VALUES (:fio, :login, :password, :birth_date, :phone, :email)";
 
 try {
  $stmt = $db->prepare($sql);
  $stmt->execute([
   ':fio' => $fio,
   ':login' => $login,
   ':password' => $hashed_password,
   ':birth_date' => $birth_date,
   ':phone' => $phone,
   ':email' => $email
  ]);
  echo "Регистрация успешна! <a href='login.php'>Войти</a>";
 } catch (PDOException $e) {
  echo "Ошибка базы данных: " . $e->getMessage();
 }
}
?>
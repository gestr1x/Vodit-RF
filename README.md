### сайт для выдуманного портала Водить.рф

##### index.php - вёрстка главной страницы

![Home](profile1.png)

саму вёрстку навайбкодил, имею право

если пользователь авторизован, то показывает другие кнопки
```php
  <?php if (isset($_SESSION['user_id'])): ?>
   <a href="profile.php">Профиль</a>
   <a href="application.php">Оформить заявку</a>
   <a href="logout.php" style="color: gray; font-size: 0.8em;">Выйти из профиля</a>
  <?php else: ?>
 ```

 ![Home](profile2.png)

### вход и авторизация

---
**login.php - форма входа в аккаунт**

 ```html
 <section class="section">
  <form action="auth.php" method="POST">
  <label>Логин:</label>
  <input type="text" name="login" required>
  <label>Пароль:</label>
  <input type="password" name="password" required>
  <button type="submit">Войти</button>
  </form>
 </section>
 ```
---

![Login](enter.png)

 **auth.php - подключение БД, проверка, авторизация и отчёт о входе**

 ```php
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
```

![Database](Database.png)

---

**register.php - страница с формой регистрации**

![Registr](registration.png)

```php
 <section class="section">
 <form action="signup.php" method="POST">
 <label>ФИО:</label>
 <input type="text" name="fio" required>

 // и там дальше несколько полей

```

---

**signup.php - обработка, регистрация и сообщение.**

```php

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
```

> перенаправление:

```html
  <div class="box">
    <h2><?php echo $message ?? 'Ошибка регистрации'; ?></h2>
    <?php if (isset($redirect)): ?>
      <script>setTimeout(() => window.location.href = '<?php echo $redirect; ?>', 5000);</script>
      <p>Перенаправление через 5 секунд</p>
    <?php else: ?>
      <a href="javascript:history.back()">Вернуться назад</a>
    <?php endif; ?>
  </div>
```

### профиль 

**profile.php**

![User](profile3.png)

> система отзывов

```php

<?php
// Получаем отзывы текущего пользователя
$stmt = $db->prepare("SELECT * FROM reviews WHERE login = :login ORDER BY id DESC");
$stmt->execute([':login' => $_SESSION['user_login']]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="section">
 <h3>Ваши отзывы</h3>
 <div class="reviews">
  <?php if (count($reviews) > 0): ?>
   <?php foreach ($reviews as $rev): ?>
    <p>
     «<?php echo htmlspecialchars($rev['review_text']); ?>» 
     <small>(<?php echo $rev['review_date']; ?>)</small>
     <!-- Форма удаления -->
     <form action="delete_review.php" method="POST" style="display:inline;">
      <input type="hidden" name="id" value="<?php echo $rev['id']; ?>">
      <button type="submit" class="btn-delete">Удалить</button>
     </form>
    </p>
   <?php endforeach; ?>
  <?php else: ?>
   <p>Вы еще не оставляли отзывы.</p>
  <?php endif; ?>
```

### applicaton.php

> Форма заявки

вот пример формы
```html
 <form action="submit_application.php" method="POST">
 
 <label>Выберите вид транспорта:</label>
 <select name="vessel_type" required>
  <option value="Яхта">Яхта</option>
  <option value="Катер">Катер</option>
  <option value="Лодка">Лодка</option>
  <option value="Круизный лайнер">Круизный лайнер</option>
  <option value="Моторная лодка">Моторная лодка</option>
 </select>
```
![Заявка](application.png)

### logout.php

> выход из аккаунта

```php
<?php
session_start();
session_destroy(); // Удаляет все данные сессии
header("Location: index.php"); // Возвращает на главную
exit();
?>
```
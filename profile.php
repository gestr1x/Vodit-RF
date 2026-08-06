<?php
session_start();
// Отображение ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
 <meta charset="UTF-8">
 <title>Личный кабинет - Водить.РФ</title>
 <link rel="icon" href="favicon.ico" type="image/ico">
 <style>
 body { margin: 0; font-family: Arial, sans-serif; background: url('background.jpg') no-repeat center center fixed; background-size: cover; color: #fff; }
 .overlay { background: rgba(0, 0, 0, 0.6); padding: 20px; border-radius: 10px; margin: 20px auto; width: 80%; backdrop-filter: blur(5px); }
 .section { background: rgba(0, 0, 0, 0.3); padding: 20px; border-radius: 10px; margin-bottom: 20px; }
 
 /* Таблица заявок */
 table { width: 100%; border-collapse: collapse; margin-top: 10px; }
 th, td { padding: 12px; border: 1px solid rgba(255,255,255,0.1); text-align: left; }
 
 .btn-delete { background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
 .btn-submit { background: #007bff; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; }
 textarea { width: 100%; height: 80px; margin: 10px 0; border-radius: 5px; }
 </style>
</head>
<body>

 <div class="overlay">
 <center><h1>Личный кабинет</h1></center>
 <u><a href="index.php" style="color: #bbf; margin: 20px 30px; text-decoration: none; font-weight: bold;">Вернуться на главную</a></u>

<section class="section">
 <h2>Привет, <?php echo htmlspecialchars($_SESSION['user_login']); ?>!</h2>
</section>

<?php
$db = new PDO("sqlite:" . __DIR__ . "/database.sqlite");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Получаем заявки текущего пользователя
$stmt = $db->prepare("SELECT * FROM applications WHERE login = :login ORDER BY id DESC");
$stmt->execute([':login' => $_SESSION['user_login']]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<section class="section">
 <h3>История ваших заявок</h3>
 <table>
  <tr>
   <th>Дата заявки</th>
   <th>Тип судна</th>
   <th>Время занятий</th>
   <th>Метод оплаты</th>
  </tr>
  
  <?php if (count($applications) > 0): ?>
  <?php foreach ($applications as $app): ?>
    <tr>
      <td><?php echo htmlspecialchars($app['application_date']); ?></td>
      <td><?php echo htmlspecialchars($app['vessel_type']); ?></td>
      <td><?php echo htmlspecialchars($app['lesson_time']); ?></td>
      <td><?php echo htmlspecialchars($app['payment_method']); ?></td>
    </tr>
  <?php endforeach; ?>
<?php else: ?>
  <tr>
    <td colspan="4" style="text-align: center;">У вас пока нет заявок.</td>
  </tr>
<?php endif; ?>

 </table>
</section>

  <u><a href="application.php" style="color: #bbf; margin: 20px 30px; text-decoration: none; font-weight: bold;">Оставить заявку</a></u>
 <section class="section">
  <h3>Оставить отзыв</h3>
  <form action="add_review.php" method="POST">
  <textarea name="review_text" placeholder="Ваш отзыв..." required></textarea>
  <button type="submit" class="btn-submit">Отправить отзыв</button>
  </form>
 </section>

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
 </div>
</section>
 </div>

</body>
</html>
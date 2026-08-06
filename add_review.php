<?php
session_start();

if (!isset($_SESSION['user_login'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $review_text = trim($_POST['review_text'] ?? '');

  if (!empty($review_text)) {
    try {
      $db = new PDO("sqlite:" . __DIR__ . "/database.sqlite");
      $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      $stmt = $db->prepare("INSERT INTO reviews (login, review_text) VALUES (:login, :text)");
      $stmt->execute([
        ':login' => $_SESSION['user_login'],
        ':text' => $review_text
      ]);
    } catch (PDOException $e) {
      // Ошибка записи
    }
  }
}
header("Location: profile.php");
exit();
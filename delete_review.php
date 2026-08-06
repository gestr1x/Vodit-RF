<?php
session_start();
if (!isset($_SESSION['user_login'])) exit();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
  $db = new PDO("sqlite:" . __DIR__ . "/database.sqlite");
  // Удаляем только если отзыв принадлежит текущему юзеру
  $stmt = $db->prepare("DELETE FROM reviews WHERE id = :id AND login = :login");
  $stmt->execute([
    ':id' => $_POST['id'],
    ':login' => $_SESSION['user_login']
  ]);
}
header("Location: profile.php");
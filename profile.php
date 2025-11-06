<?php
require 'db.php';
if (!isset($_SESSION['user'])) exit(json_encode(['status'=>'error']));
$stmt = $pdo->prepare("UPDATE users SET name=?,email=? WHERE id=?");
$stmt->execute([$_POST['name'],$_POST['email'],$_SESSION['user']['id']]);
$_SESSION['user']['name'] = $_POST['name'];
$_SESSION['user']['email'] = $_POST['email'];
exit(json_encode(['status'=>'ok']));

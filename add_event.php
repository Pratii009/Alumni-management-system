<?php
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    exit(json_encode(['status'=>'error', 'msg'=>'Unauthorized']));
}

$title = $_POST['eventTitle'] ?? '';
$eventDate = $_POST['eventDate'] ?? '';

if ($title && $eventDate) {
    $stmt = $pdo->prepare("INSERT INTO events (title, event_date) VALUES (?, ?)");
    $stmt->execute([$title, $eventDate]);
    exit(json_encode(['status'=>'ok']));
} else {
    exit(json_encode(['status'=>'error', 'msg'=>'Missing data']));
}
?>

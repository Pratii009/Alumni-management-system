<?php
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'alumni') {
    exit(json_encode(['status'=>'error', 'msg'=>'Unauthorized']));
}

$description = $_POST['jobPost'] ?? '';
$postedBy = $_SESSION['user']['id'];

if ($description) {
    $stmt = $pdo->prepare("INSERT INTO opportunities (description, posted_by) VALUES (?, ?)");
    $stmt->execute([$description, $postedBy]);
    exit(json_encode(['status'=>'ok']));
} else {
    exit(json_encode(['status'=>'error', 'msg'=>'Missing description']));
}
?>

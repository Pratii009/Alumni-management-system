<?php
require 'db.php';

$rows = $pdo->query("SELECT image_path FROM gallery ORDER BY id DESC")->fetchAll();

echo json_encode($rows);
?>

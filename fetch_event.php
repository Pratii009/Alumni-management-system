<?php
require 'db.php';
$rows = $pdo->query("SELECT title, event_date FROM events ORDER BY event_date DESC")->fetchAll();
echo json_encode($rows);

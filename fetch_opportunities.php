<?php
require 'db.php';
$rows = $pdo->query("
 SELECT o.description, u.name as posted_by
 FROM opportunities o JOIN users u ON o.posted_by=u.id
 ORDER BY o.id DESC
")->fetchAll();
echo json_encode($rows);

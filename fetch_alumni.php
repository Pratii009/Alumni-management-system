<?php
require 'db.php';
$rows = $pdo->query("SELECT name, email, course, year_of_passing, current_job FROM users WHERE role='alumni'")->fetchAll();
echo json_encode($rows);
?>
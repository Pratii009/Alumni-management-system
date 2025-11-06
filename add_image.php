<?php
require 'db.php';
if (!isset($_SESSION['user'])) exit('Please login');

if ($_FILES['uploadPhoto']['error']===0) {
    $fn = time()."-".basename($_FILES['uploadPhoto']['name']);
    $dest = "uploads/$fn";
    move_uploaded_file($_FILES['uploadPhoto']['tmp_name'],$dest);
    $pdo->prepare("INSERT INTO gallery(image_path) VALUES(?)")->execute([$dest]);
    exit(json_encode(['status'=>'ok','path'=>$dest]));
}
exit(json_encode(['status'=>'error']));

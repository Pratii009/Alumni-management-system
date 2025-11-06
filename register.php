<?php
require 'db.php';

$action = $_POST['action'] ?? '';
if ($action === 'register') {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) exit(json_encode(['status'=>'error','msg'=>'Email exists']));

    $passHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role,course,year_of_passing,current_job)
    VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([
      $_POST['name'], $email, $passHash, $_POST['role'],
      $_POST['course']?:null, $_POST['year']?:null, $_POST['job']?:null
    ]);
    exit(json_encode(['status'=>'ok']));
}

if ($action === 'login') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $u = $stmt->fetch();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        $_SESSION['user'] = ['id'=>$u['id'], 'name'=>$u['name'], 'email'=>$u['email'], 'role'=>$u['role']];
        exit(json_encode(['status'=>'ok','user'=>$_SESSION['user']]));
    }
    exit(json_encode(['status'=>'error','msg'=>'Invalid credentials']));
}

exit(json_encode(['status'=>'error','msg'=>'No action specified']));

<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) $error='Enter a name, valid email and password (at least 8 characters).';
    else {
        try {
            $q=db()->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'customer')");
            $q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
            flash('Account created. Please sign in.'); redirect('login.php');
        } catch (PDOException $ex) { $error='That email may already be registered.'; }
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account · LoyBox</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-bg"><main class="auth-card"><div class="brand">LOY<span>BOX</span></div><p class="eyebrow">CUSTOMER MEMBERSHIP</p><h1>Create your account</h1><p class="muted">Join the rewards programme and collect points.</p><?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Full name</label><input name="name" required maxlength="120"><label>Email address</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" minlength="8" required><button class="btn full">Create customer account</button></form><p class="muted center">Already registered? <a href="login.php">Sign in</a></p></main></body></html>

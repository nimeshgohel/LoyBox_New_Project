<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
if (current_user()) redirect(current_user()['role']==='admin'?'admin.php':'dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
 $q=db()->prepare('SELECT id,name,email,password_hash,role,is_active,points_balance FROM users WHERE email=? LIMIT 1'); $q->execute([$email]); $u=$q->fetch();
 if($u && $u['is_active'] && password_verify($pass,$u['password_hash'])){
   session_regenerate_id(true); unset($u['password_hash']); $_SESSION['user']=$u;
   redirect($u['role']==='admin'?'admin.php':'dashboard.php');
 }
 log_event($u ? (int)$u['id'] : null,'login_failed','Failed login attempt');
 $error='Email or password is incorrect.';
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in · LoyBox</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-bg"><main class="auth-card"><div class="brand">LOY<span>BOX</span></div><p class="eyebrow">LOYALTY REWARDS</p><h1>Welcome back</h1><p class="muted">Sign in to your account.</p><?php show_flash(); ?><?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email address</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" required><button class="btn full">Sign in</button></form><p class="muted center">New customer? <a href="register.php">Create account</a></p></main></body></html>

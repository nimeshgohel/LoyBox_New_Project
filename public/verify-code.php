<?php
require_once dirname(__DIR__).'/app/bootstrap.php'; $u=require_role('customer');
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('dashboard.php'); verify_csrf();
$code=strtoupper(trim($_POST['code']??''));
if(!preg_match('/^[A-Z0-9-]{8,80}$/',$code)){ flash('Enter a valid-looking product code.','error'); redirect('dashboard.php#verify'); }
$hash=hash('sha256',$code); $pdo=db();
try {
 $pdo->beginTransaction();
 $q=$pdo->prepare("SELECT pc.id,pc.status,pc.expires_at,p.name,p.points_value FROM product_codes pc JOIN products p ON p.id=pc.product_id WHERE pc.code_hash=? AND p.is_active=1 FOR UPDATE");
 $q->execute([$hash]); $row=$q->fetch();
 if(!$row || $row['status']!=='active' || ($row['expires_at'] && strtotime($row['expires_at'])<time())){
   $pdo->rollBack(); log_event((int)$u['id'],'invalid_code','Invalid, expired, revoked or previously used code'); flash('Code is invalid, expired or already used.','error'); redirect('dashboard.php#verify');
 }
 $up=$pdo->prepare("UPDATE product_codes SET status='redeemed',redeemed_by=?,redeemed_at=NOW() WHERE id=? AND status='active'");
 $up->execute([$u['id'],$row['id']]);
 if($up->rowCount()!==1) throw new RuntimeException('Code already claimed');
 $points=(int)$row['points_value'];
 $pdo->prepare('UPDATE users SET points_balance=points_balance+? WHERE id=?')->execute([$points,$u['id']]);
 $pdo->prepare("INSERT INTO point_transactions(user_id,type,points,description,reference_id) VALUES(?,'earn',?,?,?)")->execute([$u['id'],$points,'Verified '.$row['name'],$row['id']]);
 $pdo->commit();
 $_SESSION['user']['points_balance']=(int)$u['points_balance']+$points;
 flash("Success! {$points} points have been added to your account.");
} catch(Throwable $ex) {
 if($pdo->inTransaction()) $pdo->rollBack();
 flash('We could not process that code. Please try again.','error');
}
redirect('dashboard.php');

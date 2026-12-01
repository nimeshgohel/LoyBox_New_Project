<?php
require_once dirname(__DIR__).'/app/bootstrap.php'; $u=require_role('customer');
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('redeem.php'); verify_csrf();
$id=(int)($_POST['reward_id']??0); $pdo=db();
try {
 $pdo->beginTransaction();
 $uq=$pdo->prepare('SELECT points_balance FROM users WHERE id=? FOR UPDATE'); $uq->execute([$u['id']]); $customer=$uq->fetch();
 $rq=$pdo->prepare('SELECT * FROM rewards WHERE id=? AND is_active=1 FOR UPDATE'); $rq->execute([$id]); $reward=$rq->fetch();
 if(!$reward || ($reward['stock']!==null && (int)$reward['stock']<1)) throw new RuntimeException('Reward is not available.');
 if((int)$customer['points_balance']<(int)$reward['points_cost']) throw new RuntimeException('You do not have enough points.');
 $pdo->prepare('UPDATE users SET points_balance=points_balance-? WHERE id=?')->execute([$reward['points_cost'],$u['id']]);
 if($reward['stock']!==null) $pdo->prepare('UPDATE rewards SET stock=stock-1 WHERE id=? AND stock>0')->execute([$id]);
 $ins=$pdo->prepare("INSERT INTO redemptions(user_id,reward_id,points_spent,status) VALUES(?,?,?,'pending')"); $ins->execute([$u['id'],$id,$reward['points_cost']]); $rid=(int)$pdo->lastInsertId();
 $pdo->prepare("INSERT INTO point_transactions(user_id,type,points,description,reference_id) VALUES(?,'redeem',?,?,?)")->execute([$u['id'],-(int)$reward['points_cost'],'Redeemed '.$reward['name'],$rid]);
 $pdo->commit(); $_SESSION['user']['points_balance']=(int)$customer['points_balance']-(int)$reward['points_cost']; flash('Redemption request submitted. Your points have been reserved.');
} catch(Throwable $ex) { if($pdo->inTransaction())$pdo->rollBack(); flash($ex instanceof RuntimeException?$ex->getMessage():'Could not complete redemption.','error'); }
redirect('redeem.php');

<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../models/Commerce.php';
$db=(new Database())->connect();$m=new Commerce($db);
$ids=$db->query("SELECT id FROM orders WHERE payment_method='VNPAY' AND payment_status='pending' AND order_status='pending' AND expires_at<NOW() ORDER BY id LIMIT 200")->fetchAll(PDO::FETCH_COLUMN);
foreach($ids as $id){$db->beginTransaction();try{
 $q=$db->prepare('SELECT * FROM orders WHERE id=? FOR UPDATE');$q->execute([$id]);$o=$q->fetch();
 if($o['payment_status']==='pending' && $o['order_status']==='pending' && strtotime($o['expires_at'])<time()){
  $m->release($o);$q=$db->prepare("UPDATE orders SET order_status='cancelled' WHERE id=?");$q->execute([$id]);$m->history((int)$id,'cancelled','Hết hạn giữ tồn VNPay; chờ đối soát nếu nhận thanh toán muộn.');
 }$db->commit();
}catch(Throwable $e){$db->rollBack();throw $e;}}
echo count($ids)." checked\n";

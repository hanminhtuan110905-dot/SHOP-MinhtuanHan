<?php
require_once __DIR__.'/Commerce.php';
class Vnpay {
 public function __construct(private PDO $db) {}
 public static function settings():array {
  $mode=env('VNPAY_ENV','sandbox');if(!in_array($mode,['sandbox','production'],true)) throw new RuntimeException('VNPay environment');
  $prefix='VNPAY_'.strtoupper($mode).'_';
  $c=['tmn'=>env($prefix.'TMN_CODE'),'secret'=>env($prefix.'HASH_SECRET'),'url'=>$mode==='sandbox'?'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html':'https://pay.vnpay.vn/vpcpay.html'];
  if(env('VNPAY_ENABLED')!=='1'||!$c['tmn']||!$c['secret']) throw new RuntimeException('VNPay chưa cấu hình');return $c;
 }
 public static function canonical(array $p):string {unset($p['vnp_SecureHash'],$p['vnp_SecureHashType']);ksort($p);return http_build_query($p,'','&',PHP_QUERY_RFC1738);}
 public static function valid(array $p,array $c):bool {
  foreach($p as $v) if(!is_string($v)) return false;
  return isset($p['vnp_SecureHash']) && hash_equals(hash_hmac('sha512',self::canonical($p),$c['secret']),strtolower($p['vnp_SecureHash'])) && ($p['vnp_TmnCode']??'')===$c['tmn'];
 }
 public function url(int $id):string {
  $c=self::settings();$q=$this->db->prepare('SELECT * FROM orders WHERE id=?');$q->execute([$id]);$o=$q->fetch();
  if(!$o || $o['payment_method']!=='VNPAY' || $o['payment_status']!=='pending' || $o['order_status']!=='pending' || strtotime($o['expires_at'])<=time() || (empty($_SESSION['order_access'][$id]) && (!is_logged_in() || (int)$o['user_id']!==(int)$_SESSION['user']['id']))) throw new DomainException('Không thể thanh toán đơn này.');
  $p=['vnp_Version'=>'2.1.0','vnp_Command'=>'pay','vnp_TmnCode'=>$c['tmn'],'vnp_Amount'=>(string)((int)round((float)$o['total_amount'])*100),'vnp_CurrCode'=>'VND','vnp_TxnRef'=>(string)$id,'vnp_OrderInfo'=>'Thanh toan don '.$id,'vnp_OrderType'=>'other','vnp_Locale'=>'vn','vnp_ReturnUrl'=>rtrim(env('APP_URL'),'/').'/vnpay_php/vnpay_return.php','vnp_IpAddr'=>$_SERVER['REMOTE_ADDR']??'127.0.0.1','vnp_CreateDate'=>date('YmdHis',strtotime($o['created_at'])),'vnp_ExpireDate'=>date('YmdHis',strtotime($o['expires_at']))];
  return $c['url'].'?'.self::canonical($p).'&vnp_SecureHash='.hash_hmac('sha512',self::canonical($p),$c['secret']);
 }
 public function ipn(array $p):array {
  $c=self::settings();if(!self::valid($p,$c))return ['RspCode'=>'97','Message'=>'Invalid signature'];
  if(!ctype_digit($p['vnp_TxnRef']??'') || !ctype_digit($p['vnp_Amount']??''))return ['RspCode'=>'01','Message'=>'Invalid order'];
  $this->db->beginTransaction();try{
   $q=$this->db->prepare('SELECT * FROM orders WHERE id=? FOR UPDATE');$q->execute([$p['vnp_TxnRef']]);$o=$q->fetch();
   if(!$o || $o['payment_method']!=='VNPAY'){$this->db->rollBack();return ['RspCode'=>'01','Message'=>'Order not found'];}
   if((string)((int)round((float)$o['total_amount'])*100)!==ltrim($p['vnp_Amount'],'0')){$this->db->rollBack();return ['RspCode'=>'04','Message'=>'Invalid amount'];}
   if($o['payment_status']!=='pending'){$this->db->rollBack();return ['RspCode'=>'02','Message'=>'Already confirmed'];}
   $ok=($p['vnp_ResponseCode']??'')==='00' && ($p['vnp_TransactionStatus']??'')==='00';
   $txn=$p['vnp_TransactionNo']??'';if($ok && (!ctype_digit($txn)||$txn==='0'))throw new RuntimeException('Invalid transaction');
   $q=$this->db->prepare('INSERT INTO payment_events(order_id,transaction_no,response_code,amount) VALUES(?,?,?,?)');$q->execute([$o['id'],$txn,$p['vnp_ResponseCode']??'', $p['vnp_Amount']]);
   $commerce=new Commerce($this->db);
   if(!$ok) $commerce->release($o);
   // A late successful payment on a cancelled order needs reconciliation, never re-reserve stock.
   $status=$ok?'paid':'failed';
   $orderStatus=$ok?($o['order_status']==='cancelled'?'cancelled':'confirmed'):'cancelled';
   $q=$this->db->prepare('UPDATE orders SET payment_status=?,order_status=?,vnpay_transaction_no=? WHERE id=?');$q->execute([$status,$orderStatus,$ok?$txn:null,$o['id']]);
   $commerce->history((int)$o['id'],$orderStatus,$ok && $o['stock_state']==='released'?'Thanh toán đến sau hủy: cần hoàn tiền/đối soát.':'VNPay IPN: '.$status);
   $this->db->commit();return ['RspCode'=>'00','Message'=>'Confirm success'];
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();error_log('VNPay IPN database error');return ['RspCode'=>'99','Message'=>'Retry later'];}
 }
}

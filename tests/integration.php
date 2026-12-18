<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/helpers.php';require_once __DIR__.'/../models/Commerce.php';require_once __DIR__.'/../models/Vnpay.php';
if(PHP_SAPI!=='cli'||!str_ends_with(env('DB_DATABASE'),'_test'))exit('Use an isolated *_test database only.');
$db=(new Database())->connect();$m=new Commerce($db);$pay=new Vnpay($db);$passed=0;
function check($ok,$label){global $passed;if(!$ok)throw new RuntimeException('FAIL '.$label);echo 'PASS '.$label."\n";$passed++;}
$db->exec("INSERT INTO categories(name) VALUES('TEST ONLY')");$cat=(int)$db->lastInsertId();
$q=$db->prepare("INSERT INTO products(category_id,name,price,quantity,is_active,sale_price) VALUES(?,'Test product',100000,0,1,90000)");$q->execute([$cat]);$pid=(int)$db->lastInsertId();
$q=$db->prepare("INSERT INTO product_variants(product_id,size,stock) VALUES(?,'M',5)");$q->execute([$pid]);$vid=(int)$db->lastInsertId();
$q=$db->prepare("INSERT INTO users(full_name,email,password_hash,role) VALUES('Admin',?,?,'admin')");$adminEmail='test-'.bin2hex(random_bytes(6)).'@example.invalid';$q->execute([$adminEmail,password_hash('TestOnlyPassword123',PASSWORD_DEFAULT)]);$uid=(int)$db->lastInsertId();
$c=['customer_name'=>'Test User','email'=>'test@example.invalid','phone'=>'0900000000','address'=>'Test address only'];$cart=[$vid=>['variant_id'=>$vid,'cart_qty'=>2,'price'=>1]];
$stock=fn()=>(int)$db->query('SELECT stock FROM product_variants WHERE id='.$vid)->fetchColumn();
$key = bin2hex(random_bytes(32));
try {
    $m->place($c, $cart, $uid, 'COD', $key, [$vid => '100000.00']);
    check(false, 'changed checkout price must be reconfirmed');
} catch (DomainException $e) {
    $lookup = $db->prepare('SELECT COUNT(*) FROM orders WHERE checkout_key=?');
    $lookup->execute([$key]);
    check((int)$lookup->fetchColumn() === 0 && $stock() === 5, 'price change rolls back order and inventory');
}
$id=$m->place($c,$cart,$uid,'COD',$key);$o=$db->query('SELECT * FROM orders WHERE id='.$id)->fetch();
check($o['total_amount']==180000 && $o['payment_status']==='pending','server price and COD pending');check($stock()===3,'reserve variant stock');
check($m->place($c,$cart,$uid,'COD',$key)===$id && $stock()===3,'checkout idempotency');
try{$m->place($c,[$vid=>['variant_id'=>$vid,'cart_qty'=>4]],$uid,'COD',bin2hex(random_bytes(32)));check(false,'oversell');}catch(DomainException $e){check($stock()===3,'oversell rollback');}
$m->transition($id,'cancelled',$uid,'Test cancel');check($stock()===5,'cancel restores stock');
try{$m->transition($id,'cancelled',$uid,'Again');check(false,'duplicate cancel');}catch(DomainException $e){check($stock()===5,'duplicate cancellation no restock');}
$id2=$m->place($c,$cart,$uid,'COD',bin2hex(random_bytes(32)));foreach(['confirmed','packing','shipping','completed'] as $s)$m->transition($id2,$s,$uid,'Test progression');
check($db->query('SELECT payment_status FROM orders WHERE id='.$id2)->fetchColumn()==='paid' && $stock()===3,'COD complete and consume once');
$id3=$m->place($c,[$vid=>['variant_id'=>$vid,'cart_qty'=>1]],$uid,'VNPAY',bin2hex(random_bytes(32)));
putenv('VNPAY_ENABLED=1');putenv('VNPAY_ENV=sandbox');putenv('VNPAY_SANDBOX_TMN_CODE=TESTONLY');putenv('VNPAY_SANDBOX_HASH_SECRET=test-secret-not-merchant');
$p=['vnp_TmnCode'=>'TESTONLY','vnp_TxnRef'=>(string)$id3,'vnp_Amount'=>'9000000','vnp_TransactionNo'=>(string)(100000+$id3),'vnp_ResponseCode'=>'00','vnp_TransactionStatus'=>'00'];
$sign=function($p){$p['vnp_SecureHash']=hash_hmac('sha512',Vnpay::canonical($p),'test-secret-not-merchant');return $p;};
check($pay->ipn($p)['RspCode']==='97','reject unsigned IPN');$bad=$p;$bad['vnp_Amount']='100';check($pay->ipn($sign($bad))['RspCode']==='04','reject signed wrong amount');
check($pay->ipn($sign($p))['RspCode']==='00','synthetic signed IPN accepted');check($pay->ipn($sign($p))['RspCode']==='02' && $stock()===2,'duplicate IPN does not change stock');
$id4=$m->place($c,[$vid=>['variant_id'=>$vid,'cart_qty'=>1]],$uid,'VNPAY',bin2hex(random_bytes(32)));$p['vnp_TxnRef']=(string)$id4;$p['vnp_ResponseCode']='24';$p['vnp_TransactionStatus']='02';$p['vnp_TransactionNo']='0';
check($pay->ipn($sign($p))['RspCode']==='00' && $stock()===2,'failed IPN releases stock');
check($pay->ipn($sign($p))['RspCode']==='02' && $stock()===2,'failed IPN repeated no duplicate restock');
$expiredId=$m->place($c,[$vid=>['variant_id'=>$vid,'cart_qty'=>1]],$uid,'VNPAY',bin2hex(random_bytes(32)));
$db->exec("UPDATE orders SET expires_at=DATE_SUB(NOW(),INTERVAL 1 HOUR) WHERE id=".$expiredId);
require __DIR__.'/../tools/expire_orders.php';
check($stock()===2 && $db->query('SELECT stock_state FROM orders WHERE id='.$expiredId)->fetchColumn()==='released','expired VNPay reservation released');
$p['vnp_TxnRef']=(string)$expiredId;$p['vnp_ResponseCode']='00';$p['vnp_TransactionStatus']='00';$p['vnp_TransactionNo']=(string)(100000+$expiredId);
check($pay->ipn($sign($p))['RspCode']==='00' && $stock()===2 && $db->query('SELECT order_status FROM orders WHERE id='.$expiredId)->fetchColumn()==='cancelled','late paid IPN remains cancelled for reconciliation');
$db->exec('UPDATE products SET is_active=0 WHERE id='.$pid);try{$m->place($c,$cart,$uid,'COD',bin2hex(random_bytes(32)));check(false,'hidden');}catch(DomainException $e){check(true,'hidden product rejected');}
$_SESSION['cart'] = $cart;
$_SESSION['checkout_key'] = $key;
check($m->sessionCart() === [] && $_SESSION['cart'] === [] && !isset($_SESSION['checkout_key']), 'withdrawn item removed from session and quote invalidated');
$db->exec('UPDATE products SET is_active=1 WHERE id='.$pid);
// Recording a refund while shipping previously left the order impossible to complete.
$m->transition($id3, 'packing', $uid, 'Test packing');
$m->transition($id3, 'shipping', $uid, 'Test shipping');
try {
    $m->transition($id3, 'refunded', $uid, 'Test refund');
    check(false, 'refund during shipping');
} catch (DomainException $e) {
    $row = $db->query('SELECT * FROM orders WHERE id=' . $id3)->fetch();
    check($row['order_status'] === 'shipping' && $row['payment_status'] === 'paid'
        && $row['stock_state'] === 'held', 'shipping refund leaves payment and stock unchanged');
}
$m->transition($id3, 'completed', $uid, 'Test delivery');
$m->transition($id3, 'refunded', $uid, 'Test refund after delivery');
$row = $db->query('SELECT * FROM orders WHERE id=' . $id3)->fetch();
check($row['payment_status'] === 'refunded' && $row['stock_state'] === 'consumed'
    && $stock() === 2, 'refund after delivery does not restock automatically');
// Leave only isolated fixtures for the parallel worker test.
file_put_contents(getenv('TEST_FIXTURE_PATH') ?: sys_get_temp_dir().'/mth-test-fixture.json',json_encode(['variant_id'=>$vid,'product_id'=>$pid,'user_id'=>$uid,'admin_email'=>$adminEmail]));
echo 'TOTAL '.$passed." PASS; synthetic IPN is NOT a real sandbox transaction.\n";

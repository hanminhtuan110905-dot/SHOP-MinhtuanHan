<?php
require_once __DIR__.'/Product.php';
class Commerce {
 public function __construct(private PDO $db) {}
 public function variants(int $id):array {$q=$this->db->prepare('SELECT * FROM product_variants WHERE product_id=? ORDER BY id');$q->execute([$id]);return $q->fetchAll();}
 public function cart(array $cart):array {
  $rows=[];
  foreach($cart as $key=>$i){
   $q=$this->db->prepare('SELECT v.*,p.name,p.image,p.is_active,COALESCE(p.sale_price,p.price) price FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=?');$q->execute([(int)($i['variant_id']??0)]);$p=$q->fetch();
   if(!$p || !$p['is_active']) continue;
   $rows[$p['id']]=['id'=>$p['id'],'variant_id'=>$p['id'],'product_id'=>$p['product_id'],'size'=>$p['size'],'name'=>$p['name'],'image'=>$p['image'],'price'=>$p['price'],'stock'=>$p['stock'],'cart_qty'=>(int)$i['cart_qty']];
  }return $rows;
 }
 public function sessionCart(): array {
  $saved = $_SESSION['cart'] ?? [];
  $available = $this->cart($saved);
  $removed = array_diff_key($saved, $available);
  if ($removed) {
   $_SESSION['cart'] = array_diff_key($saved, $removed);
   unset($_SESSION['checkout_key']);
   flash('cart_notice', 'Đã bỏ ' . count($removed) . ' lựa chọn ngừng bán khỏi giỏ hàng.');
  }
  return $available;
 }
 public function history(int $id,string $status,string $note,?int $actor=null):void {$q=$this->db->prepare('INSERT INTO order_history(order_id,actor_id,status,note) VALUES(?,?,?,?)');$q->execute([$id,$actor,$status,$note]);}
 public function place(array $c,array $cart,?int $uid,string $method,string $key, ?array $quotedPrices = null):int {
  for($attempt=0;$attempt<3;$attempt++){
   try{return $this->placeOnce($c,$cart,$uid,$method,$key,$quotedPrices);}
   catch (PDOException $e) {
    // A competing checkout may change the snapshot on MariaDB (1020).
    // placeOnce rolls back before we re-read stock and prices.
    $code = (int)($e->errorInfo[1] ?? 0);
    if (!in_array($code, [1213, 1205, 1020], true)) throw $e;
    if ($attempt === 2) {
     error_log('Checkout transaction retry limit, database code ' . $code);
     throw new DomainException('Kho đang bận. Vui lòng kiểm tra lại giỏ hàng và thử lại.', 0, $e);
    }
    usleep(random_int(10000, 50000));
   }
  }
  throw new RuntimeException('Transaction retry exhausted');
 }
 private function placeOnce(array $c,array $cart,?int $uid,string $method,string $key, ?array $quotedPrices):int {
  if(!in_array($method,['COD','VNPAY'],true)||!$cart) throw new DomainException('Giỏ hàng hoặc thanh toán không hợp lệ.');
  $this->db->beginTransaction();
  try{
   $q=$this->db->prepare('SELECT id FROM orders WHERE checkout_key=?');$q->execute([$key]);if($id=$q->fetchColumn()){$this->db->commit();return (int)$id;}
   ksort($cart,SORT_NUMERIC);$lines=[];$total=0;
   foreach($cart as $i){
    $q=$this->db->prepare('SELECT v.*,p.name,p.is_active,COALESCE(p.sale_price,p.price) price FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=? FOR UPDATE');$q->execute([(int)($i['variant_id']??0)]);$v=$q->fetch();$qty=(int)$i['cart_qty'];
    if(!$v || !$v['is_active'] || $qty<1 || $qty>999 || $v['stock']<$qty || $v['price']<=0) throw new DomainException('Sản phẩm/size đã hết hoặc số lượng không hợp lệ. Hãy kiểm tra giỏ hàng.');
    if ($quotedPrices !== null && ($quotedPrices[$v['id']] ?? null) !== (string)$v['price']) {
     throw new DomainException('Giá sản phẩm đã thay đổi. Vui lòng xem tổng tiền mới và xác nhận lại.');
    }
    $unit=(int)round((float)$v['price']);$total+=$unit*$qty;$lines[]=[$v,$qty,$unit];
   }
   if($total<=0 || $total>9999999999) throw new DomainException('Tổng tiền không hợp lệ.');
   $q=$this->db->prepare("INSERT INTO orders(user_id,customer_name,email,phone,address,total_amount,payment_method,payment_status,order_status,checkout_key,stock_state,expires_at) VALUES(?,?,?,?,?,?,?,'pending','pending',?,'held',?)");
   $q->execute([$uid,$c['customer_name'],$c['email'],$c['phone'],$c['address'],$total,$method,$key,$method==='VNPAY'?date('Y-m-d H:i:s',time()+900):null]);$id=(int)$this->db->lastInsertId();
   foreach($lines as [$v,$qty,$unit]){
    $q=$this->db->prepare('UPDATE product_variants SET stock=stock-? WHERE id=? AND stock>=?');$q->execute([$qty,$v['id'],$qty]);if($q->rowCount()!==1) throw new DomainException('Không đủ tồn kho.');
    $q=$this->db->prepare('INSERT INTO order_details(order_id,product_id,variant_id,product_name,size,quantity,price) VALUES(?,?,?,?,?,?,?)');$q->execute([$id,$v['product_id'],$v['id'],$v['name'],$v['size'],$qty,$unit]);
   }
   $this->history($id,'pending','Tạo đơn, giữ tồn theo size.',$uid);$this->db->commit();return $id;
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
 }
 // Caller must hold the order row lock inside a transaction.
 public function release(array $o):void {
  if($o['stock_state']!=='held') return;
  $q=$this->db->prepare('SELECT variant_id,quantity FROM order_details WHERE order_id=? ORDER BY variant_id');$q->execute([$o['id']]);
  foreach($q->fetchAll() as $i){$s=$this->db->prepare('UPDATE product_variants SET stock=stock+? WHERE id=?');$s->execute([$i['quantity'],$i['variant_id']]);}
  $q=$this->db->prepare("UPDATE orders SET stock_state='released' WHERE id=?");$q->execute([$o['id']]);
 }
 public function transition(int $id,string $next,int $actor,string $note):void {
  $this->db->beginTransaction();try{
   $q=$this->db->prepare('SELECT * FROM orders WHERE id=? FOR UPDATE');$q->execute([$id]);$o=$q->fetch();
   if(!$o) throw new DomainException('Không có đơn hàng.');
   $map=['pending'=>['confirmed','cancelled'],'confirmed'=>['packing','cancelled'],'packing'=>['shipping','cancelled'],'shipping'=>['completed'],'completed'=>[],'cancelled'=>[]];
   if($next==='refunded'){
    if ($o['order_status'] === 'shipping') throw new DomainException('Cần xác minh tình trạng giao nhận trước khi ghi nhận hoàn tiền.');
    if($o['payment_status']!=='paid'||mb_strlen($note)<5) throw new DomainException('Cần xác nhận hoàn tiền thực tế và mã đối soát.');
    $q=$this->db->prepare("UPDATE orders SET payment_status='refunded' WHERE id=?");$q->execute([$id]);
   }else{
    if(!in_array($next,$map[$o['order_status']]??[],true)) throw new DomainException('Chuyển trạng thái không hợp lệ.');
    if($o['stock_state']==='legacy') throw new DomainException('Đơn cũ cần đối soát tồn trước khi xử lý.');
    if($next!=='cancelled' && $o['payment_method']==='VNPAY' && $o['payment_status']!=='paid') throw new DomainException('Chưa nhận thanh toán IPN.');
    if($next==='cancelled') $this->release($o);
    $q=$this->db->prepare("UPDATE orders SET order_status=?,stock_state=IF(?='completed','consumed',stock_state),payment_status=IF(?='completed' AND payment_method='COD','paid',payment_status) WHERE id=?");$q->execute([$next,$next,$next,$id]);
   }
   $this->history($id,$next,$note?:'Admin cập nhật trạng thái',$actor);$this->db->commit();
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
 }
}

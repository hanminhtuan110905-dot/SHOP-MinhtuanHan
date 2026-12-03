<?php
require_once __DIR__.'/../models/Commerce.php';
class AdminController {
 public function __construct(private PDO $db) {}
 public function dispatch(string $action):void {
  AuthController::requireAdmin();$m=new Commerce($this->db);$error='';
  if($action==='admin-order-update'){
   try{$m->transition((int)($_POST['id']??0),$_POST['status']??'',(int)$_SESSION['user']['id'],mb_substr(trim($_POST['note']??''),0,500));flash('success','Đã cập nhật.');}
   catch(DomainException $e){flash('error',$e->getMessage());}
   redirect('index.php?action=admin-order&id='.(int)($_POST['id']??0));
  }
  if($action==='admin-stock'){
   $id=(int)($_POST['product_id']??0);$size=trim($_POST['size']??'');$delta=filter_var($_POST['delta']??null,FILTER_VALIDATE_INT);
   if(!preg_match('/^(S|M|L|XL|XXL|ONE|[2-5][0-9](?:\.5)?)$/',$size)||$delta===false||abs($delta)>100000){http_response_code(422);exit('Size/số lượng không hợp lệ.');}
   $this->db->beginTransaction();try{
    $q=$this->db->prepare('SELECT id FROM products WHERE id=? FOR UPDATE');$q->execute([$id]);if(!$q->fetch())throw new DomainException('Không có sản phẩm.');
    $q=$this->db->prepare('INSERT INTO product_variants(product_id,size,stock) VALUES(?,?,0) ON DUPLICATE KEY UPDATE size=VALUES(size)');$q->execute([$id,$size]);
    $q=$this->db->prepare('UPDATE product_variants SET stock=stock+? WHERE product_id=? AND size=? AND stock+?>=0');$q->execute([$delta,$id,$size,$delta]);
    if($q->rowCount()!==1 && $delta!==0)throw new DomainException('Không thể giảm tồn xuống âm.');
    $this->db->commit();flash('success','Đã điều chỉnh tồn khả dụng.');
   }catch(Throwable $e){$this->db->rollBack();flash('error','Không thể cập nhật tồn kho.');}
   redirect('index.php?action=edit&id='.$id);
  }
  $q=$this->db->query("SELECT COUNT(*) total,SUM(order_status='pending') pending,SUM(order_status='shipping') shipping,COALESCE(SUM(IF(payment_status='paid' AND order_status<>'cancelled',total_amount,0)),0) revenue FROM orders");$stats=$q->fetch();
  $low=$this->db->query('SELECT p.name,v.size,v.stock FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.stock<=3 AND p.is_active=1 ORDER BY v.stock LIMIT 30')->fetchAll();
  $orders=[];$order=null;$items=[];$history=[];$customers=[];
  if($action==='admin-orders'){
   $status=$_GET['status']??'';$search=trim($_GET['q']??'');
   $q=$this->db->prepare("SELECT * FROM orders WHERE (?='' OR order_status=?) AND (?='' OR customer_name LIKE ? OR phone LIKE ? OR CAST(id AS CHAR)=?) AND (?=0 OR user_id=?) ORDER BY id DESC LIMIT 200");$q->execute([$status,$status,$search,'%'.$search.'%','%'.$search.'%',$search,(int)($_GET['user_id']??0),(int)($_GET['user_id']??0)]);$orders=$q->fetchAll();
  }
  if($action==='admin-order'){
   $q=$this->db->prepare('SELECT * FROM orders WHERE id=?');$q->execute([(int)($_GET['id']??0)]);$order=$q->fetch();if(!$order){http_response_code(404);exit('Không tìm thấy đơn.');}
   $q=$this->db->prepare('SELECT * FROM order_details WHERE order_id=?');$q->execute([$order['id']]);$items=$q->fetchAll();
   $q=$this->db->prepare('SELECT * FROM order_history WHERE order_id=? ORDER BY id');$q->execute([$order['id']]);$history=$q->fetchAll();
  }
  if($action==='admin-customers') $customers=$this->db->query('SELECT u.id,u.full_name,u.email,u.phone,u.role,COUNT(o.id) order_count FROM users u LEFT JOIN orders o ON o.user_id=u.id GROUP BY u.id ORDER BY u.id DESC LIMIT 200')->fetchAll();
  require __DIR__.'/../views/admin/commerce.php';
 }
}

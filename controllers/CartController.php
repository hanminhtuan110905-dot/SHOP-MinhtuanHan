<?php
require_once __DIR__.'/../models/Commerce.php';
class CartController {
 private Commerce $m;
 public function __construct(PDO $db){$this->m=new Commerce($db);}
 public function add():void {
  $id=(int)($_POST['variant_id']??0);$qty=(int)($_POST['quantity']??1);
  $line=$this->m->cart([$id=>['variant_id'=>$id,'cart_qty'=>$qty]]);
  if(!$line || $qty<1 || $qty>999){flash('error','Chọn size và số lượng hợp lệ.');redirect('index.php?action=cart');}
  $v=$line[$id];$qty+=($_SESSION['cart'][$id]['cart_qty']??0);
  if($qty>$v['stock']){flash('error','Không đủ tồn kho.');redirect('index.php?action=cart');}
  $_SESSION['cart'][$id]=['variant_id'=>$id,'cart_qty'=>$qty];unset($_SESSION['checkout_key']);redirect('index.php?action=cart');
 }
 public function show():void {$cart=$this->m->sessionCart();require __DIR__.'/../views/cart/index.php';}
 public function update():void {
  $cart=$this->m->sessionCart();
  $quantities = $_POST['qty'] ?? [];
  if (!is_array($quantities)) { http_response_code(422); exit('Số lượng không hợp lệ.'); }
  foreach($quantities as $id=>$qty){if (!isset($cart[$id])) continue; $qty=filter_var($qty,FILTER_VALIDATE_INT);if(!isset($cart[$id])||$qty===false||$qty<1||$qty>min(999,$cart[$id]['stock'])){flash('error','Số lượng vượt tồn kho hoặc không hợp lệ.');redirect('index.php?action=cart');}}
  foreach(array_intersect_key($quantities, $cart) as $id=>$qty) $_SESSION['cart'][$id]['cart_qty']=(int)$qty;
  unset($_SESSION['checkout_key']);
  redirect(($_POST['next'] ?? '') === 'checkout' ? 'index.php?action=checkout' : 'index.php?action=cart');
 }
 public function remove():void {unset($_SESSION['cart'][(int)($_POST['id']??0)],$_SESSION['checkout_key']);redirect('index.php?action=cart');}
 public function clear():void {unset($_SESSION['cart'],$_SESSION['checkout_key']);redirect('index.php?action=cart');}
}

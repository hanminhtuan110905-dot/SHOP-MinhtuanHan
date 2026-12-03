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
 public function show():void {$cart=$this->m->cart($_SESSION['cart']??[]);require __DIR__.'/../views/cart/index.php';}
 public function update():void {
  $cart=$this->m->cart($_SESSION['cart']??[]);
  foreach(($_POST['qty']??[]) as $id=>$qty){$qty=filter_var($qty,FILTER_VALIDATE_INT);if(!isset($cart[$id])||$qty===false||$qty<1||$qty>min(999,$cart[$id]['stock'])){flash('error','Số lượng vượt tồn kho hoặc không hợp lệ.');redirect('index.php?action=cart');}}
  foreach(($_POST['qty']??[]) as $id=>$qty) $_SESSION['cart'][$id]['cart_qty']=(int)$qty;
  unset($_SESSION['checkout_key']);redirect('index.php?action=cart');
 }
 public function remove():void {unset($_SESSION['cart'][(int)($_POST['id']??0)],$_SESSION['checkout_key']);redirect('index.php?action=cart');}
 public function clear():void {unset($_SESSION['cart'],$_SESSION['checkout_key']);redirect('index.php?action=cart');}
}

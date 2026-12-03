<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/helpers.php';require_once __DIR__.'/../models/Vnpay.php';
$p=array_filter($_GET,fn($k)=>str_starts_with($k,'vnp_'),ARRAY_FILTER_USE_KEY);
$valid=Vnpay::valid($p,Vnpay::settings());
?><!doctype html><html lang="vi"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../public/css/style.css"><title>Kết quả VNPay</title><main class="bag-page"><h1>Kết quả chuyển hướng VNPay</h1><p><?= $valid?'Đã nhận kết quả trả về. Trạng thái thanh toán chỉ được xác nhận qua IPN.':'Chữ ký không hợp lệ. Không xác nhận thanh toán.' ?></p><a href="../index.php?action=order-success&amp;id=<?= (int)($p['vnp_TxnRef']??0) ?>">Xem trạng thái đơn hàng</a></main></html>
<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/helpers.php';require_once __DIR__.'/../models/Vnpay.php';
try { $url=(new Vnpay((new Database())->connect()))->url((int)($_GET['order_id']??0));header('Location: '.$url); }
catch(DomainException $e){http_response_code(403);echo e($e->getMessage());}

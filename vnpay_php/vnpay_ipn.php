<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../models/Vnpay.php';
header('Content-Type: application/json; charset=utf-8');
try{$p=array_filter($_GET,fn($k)=>str_starts_with($k,'vnp_'),ARRAY_FILTER_USE_KEY);echo json_encode((new Vnpay((new Database())->connect()))->ipn($p));}
catch(Throwable $e){echo json_encode(['RspCode'=>'99','Message'=>'Configuration or database unavailable']);}

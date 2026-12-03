<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../models/Commerce.php';
if(PHP_SAPI!=='cli'||!str_ends_with(env('DB_DATABASE'),'_test'))exit('Test database required');
$f=json_decode(file_get_contents($argv[1]),true);$m=new Commerce((new Database())->connect());
try{$id=$m->place(['customer_name'=>'Race Test','email'=>'race@example.invalid','phone'=>'0900000000','address'=>'Test only'],[$f['variant_id']=>['variant_id'=>$f['variant_id'],'cart_qty'=>2]],$f['user_id'],'COD',bin2hex(random_bytes(32)));echo 'CREATED '.$id;}
catch(DomainException $e){echo 'REJECTED';}

catch(PDOException $e){echo 'DB_ERROR '.json_encode($e->errorInfo).' '. $e->getMessage();exit(1);}

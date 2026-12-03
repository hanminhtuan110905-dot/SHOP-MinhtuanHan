<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../models/User.php';
$email=$argv[1]??'';if(!filter_var($email,FILTER_VALIDATE_EMAIL)){exit("Usage: php tools/create_admin.php email\nPassword is read from stdin.\n");}
fwrite(STDERR,"Password (stdin; use a private terminal): ");$pw=rtrim(fgets(STDIN),"\r\n");
if(strlen($pw)<12)exit("Minimum 12 characters\n");
$u=new User((new Database())->connect());if($u->findByEmail($email))exit("Account already exists; no privilege changed.\n");
$u->create(['full_name'=>'Quản trị','email'=>$email,'phone'=>'','password_hash'=>password_hash($pw,PASSWORD_DEFAULT),'role'=>'admin']);echo "Admin created\n";

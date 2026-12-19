<?php
require_once __DIR__.'/config/bootstrap.php';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AccountController.php';
require_once __DIR__ . '/controllers/CatalogController.php';

$mutations=['login-submit','register-submit','logout','account-update','store','update','delete','add-cart','update-cart','remove-cart','clear-cart','place-order','admin-order-update','admin-stock'];
foreach([$_GET,$_POST] as $input) foreach($input as $key=>$value){
 if(is_array($value) && ($key!=='qty' || count($value)>200 || count(array_filter($value,'is_array')))){http_response_code(422);exit('Dữ liệu không hợp lệ.');}
 if(is_string($value) && strlen($value)>20000){http_response_code(422);exit('Dữ liệu quá dài.');}
}
$requested=$_GET['action'] ?? 'home';
if(in_array($requested,$mutations,true)) {
 if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST'){http_response_code(405);header('Allow: POST');exit('Yêu cầu POST.');}
 verify_csrf();
}
$db = (new Database())->connect();
// Revalidate privilege against the database on every authenticated request.
if(is_logged_in()) {
 $q=$db->prepare('SELECT id,full_name,email,phone,role FROM users WHERE id=?');$q->execute([$_SESSION['user']['id']]);
 $u=$q->fetch();if($u) $_SESSION['user']=$u; else unset($_SESSION['user']);
}

$productController = new ProductController($db);
$cartController = new CartController($db);
$orderController = new OrderController($db);
$authController = new AuthController($db);
$accountController = new AccountController($db);
$catalogController = new CatalogController($db);
$action = $_GET['action'] ?? 'home';

require_once __DIR__.'/controllers/AdminController.php';
$adminController=new AdminController($db);
switch ($action) {
case 'dashboard': case 'admin-orders': case 'admin-order': case 'admin-customers': case 'admin-stock': case 'admin-order-update': AuthController::requireAdmin(); $adminController->dispatch($action); break;
case 'sitemap':
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach((new Product($db))->catalog() as $p) echo '<url><loc>'.htmlspecialchars(rtrim(env('APP_URL'),'/').'/index.php?action=product&id='.$p['id'],ENT_XML1,'UTF-8').'</loc></url>';
echo '</urlset>'; break;
case 'order-success': $orderController->success(); break;
    case 'login': $authController->showLogin(); break;
    case 'login-submit': $authController->login(); break;
    case 'register': $authController->showRegister(); break;
    case 'register-submit': $authController->register(); break;
    case 'logout': $authController->logout(); break;
    case 'account': $accountController->index(); break;
    case 'account-update': $accountController->update(); break;
    case 'my-orders': $accountController->orders(); break;
    case 'order-detail': $accountController->orderDetail(); break;

    case 'new-arrivals': $catalogController->newArrivals(); break;
    case 'men': $catalogController->men(); break;
    case 'women': $catalogController->women(); break;
    case 'catalog': $catalogController->index(); break;
    case 'wishlist': $catalogController->wishlist(); break;
    case 'product': $catalogController->detail(); break;
    case 'story': require __DIR__ . '/views/pages/story.php'; break;
    case 'services': require __DIR__ . '/views/pages/services.php'; break;

    case 'admin':
        AuthController::requireAdmin();
        $productController->index();
        break;
    case 'create':
        AuthController::requireAdmin();
        $productController->create();
        break;
    case 'store':
        AuthController::requireAdmin();
        $productController->store();
        break;
    case 'edit':
        AuthController::requireAdmin();
        $productController->edit();
        break;
    case 'update':
        AuthController::requireAdmin();
        $productController->update();
        break;
    case 'delete':
        AuthController::requireAdmin();
        $productController->delete();
        break;

    case 'add-cart': $cartController->add(); break;
    case 'cart': $cartController->show(); break;
    case 'update-cart': $cartController->update(); break;
    case 'remove-cart': $cartController->remove(); break;
    case 'clear-cart': $cartController->clear(); break;
    case 'checkout': $orderController->checkout(); break;
    case 'place-order': $orderController->place(); break;

    case 'home':
        $products = (new Product($db))->latest(8);
        require __DIR__ . '/views/products/shop.php'; break;
    default: http_response_code(404); require __DIR__.'/views/pages/404.php';
}

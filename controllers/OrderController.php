<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__.'/../models/Commerce.php';
require_once __DIR__ . '/../config/helpers.php';

class OrderController
{
    private Order $m; private Commerce $commerce; private PDO $db;

    public function __construct(PDO $db)
    {
        $this->m = new Order($db); $this->commerce=new Commerce($db); $this->db=$db;
    }

    public function checkout(): void
    {
        $cart = $this->commerce->sessionCart();
        if (!$cart) {
            redirect('index.php?action=cart');
        }
        $prices = array_map(static fn($line) => (string)$line['price'], $cart);
        if ($prices !== ($_SESSION['checkout_prices'] ?? null)) {
            unset($_SESSION['checkout_key']);
        }
        $_SESSION['checkout_prices'] = $prices;
        $_SESSION['checkout_key'] ??= bin2hex(random_bytes(32));
        $user = current_user();
        require __DIR__ . '/../views/checkout/index.php';
    }

    public function place(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?action=checkout');
        }
        verify_csrf();

        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            redirect('index.php?action=cart');
        }

        $customer = [
            'customer_name' => trim($_POST['customer_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
        ];

        if (mb_strlen($customer['customer_name']) < 2 ||
            !filter_var($customer['email'], FILTER_VALIDATE_EMAIL) ||
            !preg_match('/^(?:\+84|0)[0-9]{9,10}$/', $customer['phone']) ||
            mb_strlen($customer['address']) < 5 || mb_strlen($customer['address'])>255 || mb_strlen($customer['customer_name'])>150 || strlen($customer['email'])>190) {
            flash('checkout_error', 'Vui lòng kiểm tra lại họ tên, email, số điện thoại và địa chỉ.');
            $_SESSION['_checkout_old'] = $customer;
            redirect('index.php?action=checkout');
        }

        $method=$_POST['payment_method']??'COD';
        if($method==='VNPAY' && env('VNPAY_ENABLED')!=='1'){flash('checkout_error','Thanh toán VNPay chưa được cấu hình.');redirect('index.php?action=checkout');}
        $key=$_POST['checkout_key']??'';
        if(!is_string($key)||!hash_equals($_SESSION['checkout_key']??'', $key)||strlen($key)!==64){http_response_code(419);exit('Vui lòng tải lại checkout.');}
        try{$orderId=$this->commerce->place($customer,$cart,is_logged_in()?(int)$_SESSION['user']['id']:null,$method,$key,$_SESSION['checkout_prices'] ?? []);}
        catch(DomainException $e){$_SESSION['_checkout_old'] = $customer; flash('checkout_error',$e->getMessage());redirect('index.php?action=checkout');}
        $_SESSION['order_access'][$orderId]=true;
        unset($_SESSION['cart'],$_SESSION['_checkout_old']);
        if($method==='VNPAY') redirect('vnpay_php/vnpay_create_payment.php?order_id='.$orderId);
        redirect('index.php?action=order-success&id='.$orderId);
    }
    public function success():void {
        $id=(int)($_GET['id']??0);
        $q=$this->db->prepare('SELECT * FROM orders WHERE id=?');$q->execute([$id]);$order=$q->fetch();
        if(!$order || (empty($_SESSION['order_access'][$id]) && (!is_logged_in() || (int)$order['user_id']!==(int)$_SESSION['user']['id']))){http_response_code(404);exit('Không tìm thấy đơn.');}
        require __DIR__.'/../views/checkout/receipt.php';
    }
}

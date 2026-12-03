<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../config/helpers.php';

class AccountController
{
    private User $users;
    private Order $orders;

    public function __construct(PDO $db)
    {
        $this->users = new User($db);
        $this->orders = new Order($db);
    }

    public function index(): void
    {
        AuthController::requireLogin();
        $user = $this->users->find((int)$_SESSION['user']['id']);
        $recentOrders = $this->orders->byUser((int)$user['id'], 5);
        require __DIR__ . '/../views/account/index.php';
    }

    public function update(): void
    {
        AuthController::requireLogin();
        verify_csrf();

        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName)>150 || strlen($phone)>30) {
            flash('error', 'Họ tên chưa hợp lệ.');
            redirect('index.php?action=account');
        }

        $this->users->updateProfile((int)$_SESSION['user']['id'], [
            'full_name' => $fullName,
            'phone' => $phone,
        ]);
        $_SESSION['user']['full_name'] = $fullName;
        $_SESSION['user']['phone'] = $phone;
        flash('success', 'Thông tin tài khoản đã được cập nhật.');
        redirect('index.php?action=account');
    }

    public function orders(): void
    {
        AuthController::requireLogin();
        $orders = $this->orders->byUser((int)$_SESSION['user']['id'], 100);
        require __DIR__ . '/../views/account/orders.php';
    }

    public function orderDetail(): void
    {
        AuthController::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $order = $this->orders->findForUser($id, (int)$_SESSION['user']['id']);
        if (!$order) {
            http_response_code(404);
            exit('Không tìm thấy đơn hàng.');
        }
        $items = $this->orders->items($id);
        require __DIR__ . '/../views/account/order_detail.php';
    }
}

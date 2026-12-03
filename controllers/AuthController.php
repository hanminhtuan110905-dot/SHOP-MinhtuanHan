<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/helpers.php';

class AuthController
{
    private User $users;

    public function __construct(PDO $db)
    {
        $this->users = new User($db);
    }

    public function showLogin(): void
    {
        if (is_logged_in()) {
            redirect('index.php?action=account');
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        verify_csrf();

        if (($_SESSION['login_attempts'] ?? 0) >= 10 && time()-($_SESSION['login_time']??0)<900) { http_response_code(429); exit('Vui lòng thử lại sau 15 phút.'); }
        $email = mb_strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        if(!$this->users->loginAllowed($email,$_SERVER['REMOTE_ADDR']??'local')){http_response_code(429);exit('Vui lòng thử lại sau 15 phút.');}
        $user = $this->users->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->users->loginFailed($email,$_SERVER['REMOTE_ADDR']??'local');
            $_SESSION['login_attempts']=($_SESSION['login_attempts']??0)+1; $_SESSION['login_time']=time();
            flash('error', 'Email hoặc mật khẩu chưa đúng.');
            $_SESSION['_old_email'] = $email;
            redirect('index.php?action=login');
        }

        session_regenerate_id(true);
        unset($_SESSION['login_attempts']);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'phone' => $user['phone'] ?? '',
            'role' => $user['role'],
        ];

        flash('success', 'Chào mừng trở lại, ' . $user['full_name'] . '.');
        $next = $_SESSION['_after_login'] ?? 'index.php?action=account';
        unset($_SESSION['_after_login']);
        redirect($next);
    }

    public function showRegister(): void
    {
        if (is_logged_in()) {
            redirect('index.php?action=account');
        }
        require __DIR__ . '/../views/auth/register.php';
    }

    public function register(): void
    {
        verify_csrf();

        $fullName = trim($_POST['full_name'] ?? '');
        $email = mb_strtolower(trim($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        $_SESSION['_register_old'] = compact('fullName', 'email', 'phone');

        if (mb_strlen($fullName) < 2 || mb_strlen($fullName)>150 || strlen($email)>190 || strlen($phone)>30) {
            flash('error', 'Họ tên cần ít nhất 2 ký tự.');
            redirect('index.php?action=register');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Email không hợp lệ.');
            redirect('index.php?action=register');
        }
        if ($this->users->findByEmail($email)) {
            flash('error', 'Email này đã được đăng ký.');
            redirect('index.php?action=register');
        }
        if (strlen($password) < 8 || strlen($password)>72) {
            flash('error', 'Mật khẩu cần ít nhất 8 ký tự.');
            redirect('index.php?action=register');
        }
        if ($password !== $confirm) {
            flash('error', 'Xác nhận mật khẩu chưa khớp.');
            redirect('index.php?action=register');
        }

        // Tiện cho project local: tài khoản đầu tiên là admin, các tài khoản sau là user.
        $role = 'user';
        $id = $this->users->create([
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);

        unset($_SESSION['_register_old'], $_SESSION['_after_login']);
        $user = $this->users->find($id);
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        flash('success', $role === 'admin'
            ? 'Tài khoản đầu tiên đã được tạo với quyền quản trị.'
            : 'Tạo tài khoản thành công.');
        redirect('index.php?action=account');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
        }
        unset($_SESSION['user'], $_SESSION['cart'], $_SESSION['order_access']);
        session_regenerate_id(true);
        flash('success', 'Bạn đã đăng xuất.');
        redirect('index.php');
    }

    public static function requireLogin(): void
    {
        if (!is_logged_in()) {
            $_SESSION['_after_login'] = 'index.php?action='.(in_array($_GET['action']??'', ['checkout','my-orders','account'],true)?$_GET['action']:'account');
            flash('error', 'Hãy đăng nhập để tiếp tục.');
            redirect('index.php?action=login');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!is_admin()) {
            http_response_code(403);
            require __DIR__ . '/../views/auth/forbidden.php';
            exit;
        }
    }
}

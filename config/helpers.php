<?php

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function product_image_url(?string $image): string
{
    if (!$image || str_contains($image, '..') || str_contains($image, '\\')) {
        return '';
    }

    /*
    |--------------------------------------------------------------------------
    | Ảnh nằm trong bộ sản phẩm local
    |--------------------------------------------------------------------------
    */

    if (str_starts_with($image, 'public/images/products/')) {

        $absolute = __DIR__ . '/../' . $image;

        // File hiện tại tồn tại và không bị rỗng
        if (
            is_file($absolute)
            &&
            filesize($absolute) > 0
        ) {
            return $image;
        }


        /*
        |--------------------------------------------------------------------------
        | File DB bị hỏng / không tồn tại
        | Tự tìm ảnh khác trong cùng folder
        |--------------------------------------------------------------------------
        */

        $folder = dirname($image);

        $fallbacks = [
            'cover.webp',
            'detail_01.webp',
            'detail_02.webp',
            'detail_03.webp',
            'detail_04.webp'
        ];


        foreach ($fallbacks as $filename) {

            $relative =
                $folder . '/' . $filename;

            $fallbackAbsolute =
                __DIR__ . '/../' . $relative;


            if (
                is_file($fallbackAbsolute)
                &&
                filesize($fallbackAbsolute) > 0
            ) {
                return $relative;
            }
        }


        return '';
    }


    /*
    |--------------------------------------------------------------------------
    | Ảnh upload từ Admin
    |--------------------------------------------------------------------------
    */

    $uploadPath =
        __DIR__
        . '/../uploads/'
        . basename($image);


    if (
        is_file($uploadPath)
        &&
        filesize($uploadPath) > 0
    ) {
        return 'uploads/' . rawurlencode(
            basename($image)
        );
    }


    return '';
}



function product_gallery_images(?string $image): array
{
    if (!$image || str_contains($image, '..') || str_contains($image, '\\')) {
        return [];
    }


    /*
    |--------------------------------------------------------------------------
    | Ảnh upload bình thường
    |--------------------------------------------------------------------------
    */

    if (!str_starts_with(
        $image,
        'public/images/products/'
    )) {

        $url = product_image_url($image);

        return $url ? [$url] : [];
    }


    /*
    |--------------------------------------------------------------------------
    | Gallery bundled
    |--------------------------------------------------------------------------
    */

    $folder = dirname($image);

    $images = [];


    foreach (
        [
            'cover.webp',
            'detail_01.webp',
            'detail_02.webp',
            'detail_03.webp',
            'detail_04.webp'
        ]
        as $filename
    ) {

        $relative =
            $folder . '/' . $filename;

        $absolute =
            __DIR__ . '/../' . $relative;


        /*
        | Chỉ lấy ảnh thật sự có dữ liệu
        | File 0 byte sẽ bị bỏ qua
        */

        if (
            is_file($absolute)
            &&
            filesize($absolute) > 0
        ) {

            $images[] = $relative;
        }
    }


    return $images;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']['id']);
}

function is_admin(): bool
{
    return ($_SESSION['user']['role'] ?? null) === 'admin';
}

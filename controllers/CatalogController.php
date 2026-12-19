<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../config/helpers.php';

class CatalogController
{
    private Product $products; private PDO $db;

    public function __construct(PDO $db)
    {
        $this->products = new Product($db); $this->db=$db;
    }

    public function men(): void
    {
        $this->render(['gender' => 'men']);
    }

    public function women(): void
    {
        $this->render(['gender' => 'women']);
    }

    public function newArrivals(): void
    {
        $this->render(['new' => 1]);
    }

    public function index(): void
    {
        $this->render();
    }

    public function wishlist(): void
    {
        if (!isset($_GET['ids'])) {
            require __DIR__ . '/../views/catalog/wishlist.php';
            return;
        }

        // The browser sends saved product IDs in batches of at most 50.
        if (!preg_match('/^[1-9][0-9]{0,9}(?:,[1-9][0-9]{0,9}){0,49}$/D', $_GET['ids'])) {
            http_response_code(422);
            return;
        }
        $ids = array_unique(array_map('intval', explode(',', $_GET['ids'])));
        foreach ($this->products->savedProducts($ids) as $product) {
            require __DIR__ . '/../views/partials/product_card.php';
        }
    }

    public function detail(): void
{
    $id = (int)($_GET['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(404);
        exit('Sản phẩm không tồn tại.');
    }

    $product = $this->products->find($id);

    if (!$product || !$product['is_active']) {
        http_response_code(404);
        exit('Sản phẩm không tồn tại.');
    }

    require_once __DIR__.'/../models/Commerce.php';
    $variants=(new Commerce($this->db))->variants($id);
    $relatedProducts = $this->products->related(
        (int)$product['category_id'],
        (int)$product['id'],
        4
    );

    require __DIR__ . '/../views/products/detail.php';
}

    private function render(array $forced = []): void
    {
        $allowedGenders = ['men', 'women'];
        $allowedTypes = ['ready-to-wear', 'shoes', 'bags', 'accessories'];
        $allowedSorts = ['newest', 'price_asc', 'price_desc', 'name'];

        $gender = $forced['gender'] ?? ($_GET['gender'] ?? '');
        $type = $_GET['type'] ?? '';
        $sort = $_GET['sort'] ?? 'newest';

        if ($gender !== '' && !in_array($gender, $allowedGenders, true)) {
            $gender = '';
        }
        if ($type !== '' && !in_array($type, $allowedTypes, true)) {
            $type = '';
        }
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        $filters = [
            'gender' => $gender,
            'type' => $type,
            'new' => $forced['new'] ?? (!empty($_GET['new']) ? 1 : 0),
            'sort' => $sort,
            'q' => trim($_GET['q'] ?? ''),
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'in_stock' => !empty($_GET['in_stock']) ? 1 : 0,
        ];

        $products = $this->products->catalog($filters);
        $page = $this->pageMeta($filters);
        require __DIR__ . '/../views/catalog/index.php';
    }

    private function pageMeta(array $filters): array
    {
        $gender = $filters['gender'] ?? '';
        $type = $filters['type'] ?? '';
        $isNew = !empty($filters['new']);

        $typeLabels = [
            'ready-to-wear' => 'Trang phục',
            'shoes' => 'Giày',
            'bags' => 'Túi',
            'accessories' => 'Phụ kiện',
        ];

        if ($isNew && !$gender) {
            return [
                'eyebrow' => 'Mới ra mắt',
                'title' => 'Sản phẩm mới',
                'campaign' => 'Bộ sưu tập mới',
                'description' => 'Những thiết kế mới nhất của MinhtuanHan dành cho cả nam và nữ.',
                'theme' => 'new',
            ];
        }

        $genderLabel = $gender === 'women' ? 'Nữ' : ($gender === 'men' ? 'Nam' : 'MinhtuanHan');
        $eyebrow = $gender === 'women' ? 'Nữ 2026' : ($gender === 'men' ? 'Nam 2026' : 'Tuyển chọn');
        $title = $type ? (($typeLabels[$type] ?? 'Bộ sưu tập') . ' ' . mb_strtolower($genderLabel, 'UTF-8')) : 'Trang phục ' . mb_strtolower($genderLabel, 'UTF-8');
        if (!$gender) {
            $title = $typeLabels[$type] ?? 'Bộ sưu tập';
        }

        return [
            'eyebrow' => $eyebrow,
            'title' => ucfirst($title),
            'campaign' => $type ? ($typeLabels[$type] ?? 'Bộ sưu tập') : ($gender === 'women' ? "Bộ sưu tập nữ" : ($gender === 'men' ? "Bộ sưu tập nam" : 'Khám phá MinhtuanHan')),
            'description' => $gender === 'women'
                ? 'Một tuyển chọn dành cho nữ với tinh thần tối giản, hiện đại và thanh lịch.'
                : ($gender === 'men'
                    ? 'Một tuyển chọn dành cho nam với phom dáng đương đại và tinh thần thành thị.'
                    : 'Khám phá những thiết kế nổi bật từ các dòng sản phẩm của MinhtuanHan.'),
            'theme' => ($type && $type !== 'ready-to-wear') ? $type : ($gender ?: ($type ?: 'all')),
        ];
    }
}

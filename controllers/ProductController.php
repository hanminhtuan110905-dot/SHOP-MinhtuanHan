<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private Product $m;

    public function __construct($db)
    {
        $this->m = new Product($db);
    }

    public function index(): void
    {
        $products = $this->m->all();
        require __DIR__ . '/../views/products/index.php';
    }

    public function create(): void
    {
        $categories = $this->m->categories();
        require __DIR__ . '/../views/products/create.php';
    }

    public function store(): void
    {
        verify_csrf();
        $data = $this->validatedInput();
        $data['image'] = $this->upload();
        $this->m->create($data);
        flash('success', 'Đã thêm sản phẩm mới.');
        redirect('index.php?action=admin');
    }

    public function edit(): void
    {
        $product = $this->m->find((int)($_GET['id'] ?? 0));
        if (!$product) {
            http_response_code(404);
            exit('Sản phẩm không tồn tại.');
        }
        $categories = $this->m->categories();
        require __DIR__ . '/../views/products/edit.php';
    }

    public function update(): void
    {
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $old = $this->m->find($id);
        if (!$old) {
            http_response_code(404);
            exit('Sản phẩm không tồn tại.');
        }

        $data = $this->validatedInput();
        $data['quantity']=(int)($old['legacy_quantity']??$old['quantity']);
        $newImage = $this->upload();
        $data['image'] = $newImage ?: ($old['image'] ?? '');
        $this->m->update($id, $data);
        flash('success', 'Đã cập nhật sản phẩm.');
        redirect('index.php?action=admin');
    }

    public function delete(): void
    {
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            flash('error', 'Sản phẩm không hợp lệ.');
            redirect('index.php?action=admin');
        }

        $this->m->delete($id);
        flash('success', 'Đã ngừng bán sản phẩm; dữ liệu được giữ nguyên.');
        redirect('index.php?action=admin');
    }

    private function validatedInput(): array
    {
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($categoryId <= 0 || $name === '' || mb_strlen($name)>255 || $price <= 0 || $price>9999999999 || floor($price)!==$price || $quantity < 0 || (($_POST['sale_price']??'')!=='' && (!ctype_digit((string)$_POST['sale_price']) || (int)$_POST['sale_price']<=0 || (int)$_POST['sale_price']>=$price))) {
            http_response_code(422);
            exit('Dữ liệu sản phẩm không hợp lệ.');
        }

        return [
            'is_active' => isset($_POST['is_active'])?1:0,
            'sale_price' => ($_POST['sale_price']??'')!==''?(int)$_POST['sale_price']:null,
            'category_id' => $categoryId,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'description' => $description,
            'image' => '',
        ];
    }

    private function upload(): string
    {
        if (empty($_FILES['image']['name']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        if (($_FILES['image']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            http_response_code(422);
            exit('Tải ảnh lên thất bại.');
        }

        if ((int)($_FILES['image']['size'] ?? 0) > 5 * 1024 * 1024) {
            http_response_code(422);
            exit('Ảnh sản phẩm tối đa 5 MB.');
        }

        $tmp = $_FILES['image']['tmp_name'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensions[$mime]) || !getimagesize($tmp) || !is_uploaded_file($tmp)) {
            http_response_code(422);
            exit('Chỉ chấp nhận ảnh JPG, PNG hoặc WebP.');
        }

        $uploadDir = __DIR__ . '/../uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $name = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($tmp, $uploadDir . '/' . $name)) {
            http_response_code(500);
            exit('Không thể lưu ảnh sản phẩm.');
        }

        return $name;
    }
}

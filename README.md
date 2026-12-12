# Tuấn Hàn Authentic

Cửa hàng quần áo viết bằng PHP MVC và MySQL. Khách chọn size, đặt hàng và xem lại đơn. Quản trị viên nhập tồn theo size, cập nhật sản phẩm và xử lý đơn hàng.

<p>
  <img src="public/images/products/atelier-wool-jacket/cover.webp" alt="Atelier Wool Jacket" width="30%">
  <img src="public/images/products/atelier-wool-jacket/detail_01.webp" alt="Chi tiết áo khoác" width="30%">
  <img src="public/images/products/atelier-wool-jacket/detail_02.webp" alt="Góc nhìn khác của áo khoác" width="30%">
</p>

[![Kết quả kiểm thử](https://github.com/hanminhtuan110905-dot/SHOP-MinhtuanHan/actions/workflows/shop-tests.yml/badge.svg)](https://github.com/hanminhtuan110905-dot/SHOP-MinhtuanHan/actions/workflows/shop-tests.yml)

## Chạy trên XAMPP

1. Đặt dự án trong `htdocs`. Bật Apache với `mod_rewrite` và MySQL hoặc MariaDB. Cấu hình yêu cầu PHP 8.2+, MySQL 8 hoặc MariaDB 10.6+.
2. Tạo database rồi nhập schema theo [hướng dẫn cài mới hoặc nâng cấp](database/README.md).
3. Sao chép [.env.example](.env.example) thành `.env`, điền thông tin database và đặt `APP_URL` theo tên thư mục trên localhost.
4. Từ thư mục dự án, chạy `php tools/create_admin.php email-cua-ban` rồi nhập mật khẩu. Mở `APP_URL` trong trình duyệt.

Để thử đơn COD đầu tiên, tạo danh mục trong bảng `categories`, thêm sản phẩm và nhập tồn cho một size trên trang quản trị.

## Đặt hàng và tồn kho

Khi khách đặt 2 áo size M, máy chủ lấy giá bán từ database, ghi chi tiết đơn và giảm tồn của đúng size M. Nếu gửi lại cùng yêu cầu checkout, hệ thống trả về đơn đã tạo. Khi đơn được hủy trước lúc giao, số áo đã giữ được cộng lại một lần. Có thể lần theo xử lý từ [OrderController](controllers/OrderController.php) tới [Commerce](models/Commerce.php).

## Kiểm thử và vận hành

Chạy `php tests/integration.php` trên database riêng có tên kết thúc bằng `_test`. [Hướng dẫn chạy test](tests/README.md) · [Kết quả kiểm thử](docs/testing.md) · [Cấu hình hosting và VNPay](docs/deployment.md) · [Bảo mật](docs/security.md).

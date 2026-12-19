# Chạy lại test
Chỉ chạy trên BẢN SAO SOURCE và database riêng tên kết thúc `_test`. Không dùng thông tin production. Test tạo khách, admin, sản phẩm, đơn và file ảnh giả lập trong bản sao đó.

1. Tạo database trống `minhtuanhan_test`; import install_clean.sql, 001_commerce.sql, 002_login_throttle.sql theo thứ tự. Cấu hình DB_* môi trường cho database test, APP_ENV=local, VNPAY_ENABLED=0. CLI test yêu cầu DB_DATABASE kết thúc _test.
2. `php tests/integration.php` — tạo fixture trong thư mục tạm mth-test-fixture.json. Có thể đặt TEST_FIXTURE_PATH để chọn đường dẫn khác. Đây là synthetic IPN với test-secret-not-merchant, không gọi VNPay.
3. `python tests/http_checks.py` — cần Python/Pillow, binary php trong PATH hoặc PHP_BINARY trỏ đến executable PHP. Bật pdo_mysql, mbstring, fileinfo, ctype và session với session.save_path ghi được. HTTP_TEST_PORT mặc định 8088. Chạy từ bản sao source; không có server khác trên port này. Test race_worker chạy 2 process PHP đồng thời.
4. Syntax: chạy php -l cho từng file PHP. Trên PowerShell: `Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }`.

Test HTTP không kiểm Apache .htaccess, HTTPS thật hoặc visual layout. Tự kiểm các mục đó theo [hướng dẫn triển khai](../docs/deployment.md). Sau test có thể bỏ database và source copy TEST theo quy trình nội bộ; test không tự xóa database để bảo toàn bằng chứng.

## Kiểm thử giao diện mua hàng bằng Chromium

Dùng một database riêng kết thúc bằng `_test`, đã chạy ba migration ở bước 1 và nhập `database/seed_san_pham_tuanhan.sql`. Cần giữ giá và số lượng mẫu ban đầu cho Áo thun nam. Chạy trong thư mục gốc của bản sao dự án.

1. Cài Playwright bằng `python -m pip install playwright`. Chạy `python -m playwright install chromium` hoặc đặt biến `CHROMIUM_PATH` trỏ tới Chromium đã cài có hỗ trợ video MP4.
2. Khởi động `php -S 127.0.0.1:18089 -t .` với cấu hình database test.
3. Trong cửa sổ khác dùng cùng cấu hình môi trường, chạy `python tests/shopping_ui.py`.

Bài kiểm thử mở trình duyệt mới cho mỗi chiều rộng 320, 390 và 1440 px. Nó kiểm tra video, yêu thích, chọn cỡ, giỏ trượt, giới hạn tồn, lưu số lượng và tóm tắt đơn. Bài kiểm thử dừng trước khi đặt đơn và chạy riêng với bộ kiểm thử HTTP trên GitHub Actions.

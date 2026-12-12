# Chạy lại test
Chỉ chạy trên BẢN SAO SOURCE và database riêng tên kết thúc `_test`. Không dùng thông tin production. Test tạo khách, admin, sản phẩm, đơn và file ảnh giả lập trong bản sao đó.

1. Tạo database trống `minhtuanhan_test`; import install_clean.sql, 001_commerce.sql, 002_login_throttle.sql theo thứ tự. Cấu hình DB_* môi trường cho database test, APP_ENV=local, VNPAY_ENABLED=0. CLI test yêu cầu DB_DATABASE kết thúc _test.
2. `php tests/integration.php` — tạo fixture trong thư mục tạm mth-test-fixture.json. Có thể đặt TEST_FIXTURE_PATH để chọn đường dẫn khác. Đây là synthetic IPN với test-secret-not-merchant, không gọi VNPay.
3. `python tests/http_checks.py` — cần Python/Pillow, binary php trong PATH hoặc PHP_BINARY trỏ đến executable PHP. Bật pdo_mysql, mbstring, fileinfo, ctype và session với session.save_path ghi được. HTTP_TEST_PORT mặc định 8088. Chạy từ bản sao source; không có server khác trên port này. Test race_worker chạy 2 process PHP đồng thời.
4. Syntax: chạy php -l cho từng file PHP. Trên PowerShell: `Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }`.

Test HTTP không kiểm Apache .htaccess, HTTPS thật hoặc visual layout. Tự kiểm các mục đó theo [hướng dẫn triển khai](../docs/deployment.md). Sau test có thể bỏ database và source copy TEST theo quy trình nội bộ; test không tự xóa database để bảo toàn bằng chứng.

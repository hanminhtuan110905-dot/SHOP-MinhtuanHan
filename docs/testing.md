# Kết quả kiểm thử — 11/11/2026

## Môi trường và phạm vi
PHP 8.4.24, PDO MySQL native prepared statements, MariaDB 11.8.6, InnoDB; HTTP bằng PHP development server trên loopback. Database cô lập `mth_test`, không dùng DB của chủ shop. Không gọi giao dịch production. SQL sạch + migration 001 đã chạy thành công bằng MariaDB bootstrap; migration 002 được thực thi qua PDO. Không coi đây là thử nghiệm Apache/cPanel.

## Pass
- 52 file PHP qua `php -l` (sau sửa cuối).
- 51 assertion PASS trong vòng integration/HTTP gần nhất (16 integration và phần còn lại HTTP/concurrency).
- Giá server/khuyến mãi, COD pending, giữ tồn, chống quá tồn, rollback, idempotent checkout, hoàn tồn một lần, chuỗi xử lý COD đến paid/consumed.
- Synthetic IPN: chữ ký thiếu, amount sai, thành công, lặp, thất bại, lặp thất bại, hết hạn giữ tồn, thanh toán đến sau hủy chờ đối soát.
- Hai process PHP thực sự tranh cùng size chỉ đủ một đơn: một CREATED, một REJECTED.
- HTTP thật: render trang, đăng ký/login/logout, cập nhật tài khoản, user không vào admin, truy cập đơn người khác 404, POST/CSRF, giỏ/checkout COD giả amount, admin render, create/edit/upload ảnh thật/giả, nhập tồn size, ngừng bán, sitemap, rate limit DB tồn tại qua session mới.
- Log HTTP vòng cuối không có PHP Warning/Fatal/Application error.

## Fail phát hiện và đã sửa
- Ban đầu race có deadlock làm rollback che mất lỗi gốc: kiểm tra transaction còn active trước rollback, retry deadlock giới hạn; race chạy lại đạt.
- Detail thiếu lưu kết nối PDO trong CatalogController: đã sửa, HTTP detail đạt.
- Đăng nhập bị giữ đường dẫn admin từ phiên trước: sửa đích chuyển hướng thành danh sách route nội bộ phù hợp, chạy lại login đạt.
- Session path của PHP portable không tồn tại: cấu hình riêng trong harness; không thay đường dẫn session của hosting.
- Không còn assertion nghiệp vụ thất bại ở vòng cuối. Điều này không có nghĩa toàn ứng dụng không còn lỗi.

## Chưa thể kiểm thử / điều kiện thiếu
- VNPay sandbox thật, merchant portal và IPN public: cần tài khoản sandbox cấp lại + domain/HTTPS. Synthetic IPN ở đây không thay thế chứng nhận sandbox.
- Production/payment/refund API thật: không có merchant và chưa được kích hoạt.
- Visual mobile/desktop/gallery interaction: Chromium khởi chạy thất bại do môi trường không cho Unix socket. Không có ảnh chụp xác nhận layout. CSS gốc được giữ, chỉ sửa đường dẫn ảnh cố định.
- Apache .htaccess, cPanel, SSL/cookie Secure, cron hosting, backup/restore đích, Windows XAMPP và PHP/MySQL khác runtime test.
- Database/data live, dữ liệu legacy bất thường, full pen-test/XSS/SQLi automation, tải lớn, SMTP và các mục [các mục triển khai còn mở](deployment.md).

## Log assertion vòng cuối
```text
PASS server price and COD pending
PASS reserve variant stock
PASS checkout idempotency
PASS oversell rollback
PASS cancel restores stock
PASS duplicate cancellation no restock
PASS COD complete and consume once
PASS reject unsigned IPN
PASS reject signed wrong amount
PASS synthetic signed IPN accepted
PASS duplicate IPN does not change stock
PASS failed IPN releases stock
PASS failed IPN repeated no duplicate restock
1 checked
PASS expired VNPay reservation released
PASS late paid IPN remains cancelled for reconciliation
PASS hidden product rejected
TOTAL 16 PASS; synthetic IPN is NOT a real sandbox transaction.
PASS concurrent last-stock checkout: one accepted, one rejected
PASS render index.php
PASS render index.php?action=catalog
PASS render index.php?action=product&id=8
PASS render index.php?action=login
PASS render index.php?action=register
PASS render index.php?action=cart
PASS unknown route 404
PASS GET cart mutation denied
PASS checkout forged CSRF denied
PASS anonymous admin redirected to login
PASS registration and authenticated account
PASS regular user cannot access admin
PASS other customer order denied
PASS profile update
PASS GET logout denied
PASS POST logout
PASS login after logout
PASS HTTP add selected size to cart
PASS HTTP update cart
PASS HTTP COD checkout with forged amount ignored
PASS admin render dashboard
PASS admin render admin-orders
PASS admin render admin-customers
PASS admin render admin
PASS admin render edit&id=8
PASS unsafe upload rejected
PASS portable CSS asset
PASS valid image and admin create product
PASS admin edit product
PASS admin add actual size stock
PASS invalid size rejected
PASS admin stop sale preserves product and hides storefront
PASS sitemap response
PASS DB login limiter survives new sessions
UNTESTED browser visual/mobile: Chromium launch blocked by environment Unix socket restrictions
```

Các lần lỗi được dùng sửa code rồi chạy lại, không đổi kết quả test thành công giả. Chưa đạt đầy đủ tiêu chí mở bán trong master prompt.

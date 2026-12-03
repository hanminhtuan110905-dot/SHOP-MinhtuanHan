# Tuấn Hàn Authentic — bản nâng cấp MVC

Giữ PHP MVC, giao diện CSS/thương hiệu hiện có; không MiniPOS/framework mới. Bắt đầu với DEPLOYMENT_GUIDE.md. Cập nhật DB theo database/README.md. Không import SQL trong legacy_examples vào production.

Đọc AUDIT_REPORT.md, SECURITY_REPORT.md, TEST_REPORT.md và REMAINING_WORK.md trước khi triển khai. Chưa đủ điều kiện mở bán tới khi hoàn tất QA hosting, dữ liệu thật, policy và merchant.

Công cụ CLI: tools/create_admin.php, tools/expire_orders.php. Không có admin/mật khẩu/merchant production mặc định. Unit/integration tests chỉ chạy DB tên kết thúc _test; không chạy trên database bán thật.

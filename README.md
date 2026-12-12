# Tuấn Hàn Authentic

Website bán quần áo viết bằng PHP theo mô hình MVC. Cửa hàng quản lý tồn kho theo từng size. Trang quản trị hỗ trợ cập nhật sản phẩm, theo dõi khách hàng và xử lý đơn từ xác nhận đến giao hàng.

## Chạy trên XAMPP

1. Dùng PHP 8.2 trở lên, Apache có `mod_rewrite` và MySQL 8 hoặc MariaDB 10.6 trở lên. Đặt dự án trong `htdocs` rồi bật Apache và dịch vụ cơ sở dữ liệu.
2. Tạo database riêng cho dự án. Làm theo [hướng dẫn database](database/README.md) tương ứng với cài mới hoặc nâng cấp dữ liệu hiện có. Các file trong `legacy_examples` chỉ dùng để tham khảo.
3. Sao chép `.env.example` thành `.env`. Đặt `APP_ENV=local`, điền thông tin kết nối database và đặt `APP_URL` theo địa chỉ thư mục dự án trên localhost.
4. Mở địa chỉ vừa đặt trong trình duyệt. Để quản trị cửa hàng, chạy `php tools/create_admin.php email-cua-ban` trong terminal tại thư mục dự án rồi nhập mật khẩu khi được hỏi.

## Kiểm thử và triển khai

Dùng database có tên kết thúc bằng `_test` cho unit test và integration test. Xem [báo cáo kiểm thử](TEST_REPORT.md) để biết phạm vi đã kiểm tra.

Trước khi mở bán, hoàn tất kiểm thử trên hosting, nhập tồn kho thực, chuẩn bị chính sách bán hàng và nghiệm thu cấu hình merchant trước khi bật VNPay. [Hướng dẫn triển khai](DEPLOYMENT_GUIDE.md) gồm cấu hình cPanel, HTTPS và lịch chạy `tools/expire_orders.php`. Các việc còn lại được theo dõi trong [danh sách công việc](REMAINING_WORK.md), [báo cáo rà soát](AUDIT_REPORT.md) và [báo cáo bảo mật](SECURITY_REPORT.md).

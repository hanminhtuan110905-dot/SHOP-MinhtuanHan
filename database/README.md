# Cập nhật dữ liệu

## Database mới
Tạo database trống và user trong cPanel; chọn database đó trong phpMyAdmin. Import `install_clean.sql`, sau đó `001_commerce.sql` đúng một lần, rồi `002_login_throttle.sql`. Không có sản phẩm, khách, doanh thu hoặc tồn kho mẫu trong hai file này. Tạo danh mục thực tế bằng phpMyAdmin (bảng categories); dùng admin thêm sản phẩm, nhập tồn theo size sau kiểm kê.

## Database đang sử dụng
1. Bật bảo trì, dừng checkout và cron. Export SQL đầy đủ (cấu trúc + dữ liệu); sao lưu uploads và .env riêng.
2. Thử trên bản sao staging trước. Chọn đúng database; chạy preflight.sql và kiểm tra SHOW CREATE TABLE từng bảng.
3. Nếu thiếu bảng users/cột tài khoản, chạy account_upgrade.sql. File đã bỏ tên database cố định.
4. Tất cả bảng nghiệp vụ phải InnoDB. Không tự đổi kiểu hoặc xóa bản ghi bất thường. Xử lý khóa trùng/orphan với người quản lý dữ liệu trước.
5. `002_login_throttle.sql` bổ sung giới hạn đăng nhập theo tài khoản/IP. `001_commerce.sql` chỉ chạy một lần; không có DROP/DELETE hoặc tạo tồn giả. ALTER TABLE tự commit; nếu lỗi giữa chừng, dừng và xác định phần đã áp dụng, không chạy mù lần nữa.
6. Đơn cũ nhận stock_state=legacy; không tự động trừ/hoàn tồn những đơn này. Đối soát riêng trước khi xử lý tiếp. Tên sản phẩm cũ được snapshot từ tên hiện có; không thể phục hồi tên lịch sử đã mất.
7. product_variants ban đầu rỗng. Không suy diễn size từ products.quantity. Nhập tồn khả dụng thực tế, có tính đến đơn cũ đang giữ hàng. ONE dành cho sản phẩm thực sự không cần size.
8. Giữ nguyên products.quantity làm dữ liệu tổng cũ tham khảo. Nguồn tồn bán mới là product_variants.stock; giá/size/tên được chụp vào order_details.

## Khôi phục
Ưu tiên restore TOÀN BỘ bản export trước nâng cấp vào database mới và trỏ .env về bản đó, đồng thời phục hồi source/uploads cùng thời điểm. Không DROP bảng lịch sử/biến thể để rollback khi đã có đơn mới. Đối soát đơn/thanh toán phát sinh kể từ lúc backup trước khi mở lại. Chưa cung cấp rollback phá dữ liệu tự động.

`legacy_examples/` là SQL mẫu gốc, chỉ lưu tham khảo; TUYỆT ĐỐI không import lên cửa hàng bán thật. Bản source gốc chưa sửa có bản sao lưu riêng trong phiên và file RAR người dùng đã gửi.

# Chưa hoàn thành / điều kiện bên ngoài

**Chưa đủ cơ sở tuyên bố sẵn sàng bán thật.** Đã triển khai và kiểm tra nhiều luồng cốt lõi, nhưng chưa nghiệm thu trên database thực và hosting.

1. VNPay sandbox end-to-end thật: cần merchant mới, credential và domain HTTPS public cho IPN. Production tuyệt đối chưa kích hoạt.
2. Database hiện dùng tại XAMPP không nằm trong archive như bản export live. Cần backup và chạy preflight/migration staging; xử lý đơn stock_state=legacy và tồn thực theo size thủ công có đối soát. Không tự tạo/đoán tồn.
3. Apache/cPanel/SSL/AllowOverride, cron và restore thực tế chưa kiểm thử. Cần domain/hosting và quyền quản trị để nghiệm thu.
4. Đã có giới hạn đăng nhập theo DB account/IP; cần kiểm tra IP thực nếu hosting dùng proxy và cấu hình WAF cho lưu lượng tấn công. Password reset, email verification, MFA và SMTP chưa triển khai.
5. Quản lý danh mục qua UI chưa có (dùng bảng categories); thêm/sửa bộ ảnh gallery upload nhiều ảnh chưa có (giữ gallery bundled + ảnh upload chính); quản lý khách hàng mới chỉ xem/tra đơn, không có UI đổi role. Tạo admin dùng CLI.
6. Chính sách đổi trả/bảo mật/liên hệ/phí giao hàng cần chủ shop cung cấp. Chưa tính phí ship tự động; tổng online là tiền hàng, phí ship shop xác nhận riêng trước giao. Không tự thêm phụ phí vào VNPay.
7. Chưa có quy trình trả hàng/hoàn tồn sau shipping, hoàn tiền từng phần, nhiều lần thanh toán hoặc API refund/query production. Dùng merchant portal và ghi nhận hoàn tiền thực tế; xử lý hàng trả phải có kiểm kê riêng.
8. Tìm kiếm/lọc hiện kế thừa xử lý trên tập sản phẩm; cần pagination/server-side filtering khi catalog lớn. Chưa benchmark tải lớn hoặc audit độc lập toàn bộ XSS/SQLi.
9. Yêu thích chỉ lưu thiết bị, không đồng bộ tài khoản. Giỏ được giữ khi đăng nhập trong cùng session và xóa khi logout để tránh lẫn khách; chưa lưu giỏ dài hạn database.
10. Phiên bản runtime thực test: PHP 8.4/MariaDB 11.8. Cần chạy lại trên PHP/MySQL của hosting đích. Chưa kiểm tra trực quan mobile/desktop: Chromium bị môi trường chặn Unix socket khi khởi chạy. Cần thử iPhone/Safari/Chrome thật.

Tên gói Completed là tên bàn giao theo yêu cầu, không có nghĩa mọi tiêu chí go-live đã đạt. Xem TEST_REPORT.md để phân biệt code đã làm với kiểm thử thực.

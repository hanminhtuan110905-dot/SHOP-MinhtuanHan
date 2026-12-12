# Bảo mật

## Đã triển khai
- MySQL/VNPay lấy từ .env; .env.example không có khóa thật. Sandbox và production có biến riêng; mặc định tắt VNPay.
- Không trả exception database/stack trace ra HTTP. Log ứng dụng chỉ loại lỗi và mã hỗ trợ; IPN không ghi payload/khóa/địa chỉ vào log.
- POST + CSRF cho thay đổi tài khoản, giỏ, admin, checkout và logout. IPN miễn CSRF nhưng kiểm HMAC-SHA512, merchant, đơn, amount, trạng thái; khóa hàng đơn và chống xử lý lặp.
- Session strict, regenerate sau xác thực, HttpOnly/SameSite Lax; Secure khi production/HTTPS. Kiểm lại quyền từ DB mỗi request, đăng ký công khai chỉ role=user. Tạo admin bằng CLI.
- Kiểm chủ sở hữu đơn; khách vãng lai dùng quyền theo session khi xem/khởi tạo thanh toán. Không dùng order_id làm quyền truy cập.
- Tính giá server, transaction InnoDB, FOR UPDATE theo biến thể, retry deadlock giới hạn, snapshot dữ liệu đơn; soft-delete sản phẩm.
- Upload giới hạn dung lượng, MIME + getimagesize + is_uploaded_file, tên ngẫu nhiên và hạn chế thực thi qua Apache. Escape dữ liệu tại view; chặn traversal đường dẫn ảnh.
- .htaccess ngăn truy cập config/model/controller/view/SQL/backup/dotfiles; uploads ngăn script. Phải xác nhận Apache AllowOverride trên hosting.

## Khóa cần thay
Secret VNPay sandbox đã xuất hiện trong source gốc: yêu cầu cấp lại trước khi dùng. Không lặp lại giá trị khóa trong báo cáo. DB gốc dùng root không mật khẩu: tạo user riêng, mật khẩu mạnh, chỉ cấp quyền trên database cửa hàng. Nếu đã dùng lại mật khẩu/khóa ở nơi khác, thay tại đó. Không dùng root production. Khóa production không được cung cấp và chưa kích hoạt.

## Giới hạn còn lại
Đây không phải chứng nhận pentest. Chưa thử cấu hình Apache/cPanel thật, WAF, SMTP, sao lưu tự động hay bảo mật máy chủ. Đã thêm giới hạn DB theo IP và tài khoản (10 lần/15 phút), ngoài session. IP lấy REMOTE_ADDR, không tin X-Forwarded-For tùy ý; nếu dùng reverse proxy cần cấu hình IP thật tin cậy tại máy chủ. WAF vẫn hữu ích chống tấn công phân tán. Chưa có reset mật khẩu/email verification/MFA. Không có API hoàn tiền thật tự động; admin chỉ ghi nhận khi đã đối soát bên ngoài. Chưa có security scan độc lập toàn diện.

Cần kiểm tra cookie Secure qua HTTPS thật, giới hạn PHP upload/post, file permissions, ngăn truy cập .env/SQL và thực thi trong uploads trước mở bán. Không được phục vụ thư mục dự án qua server bỏ qua .htaccess mà không có rule tương đương.

Nguồn VNPay: https://sandbox.vnpayment.vn/apis/docs/thanh-toan-pay/pay.html và https://sandbox.vnpayment.vn/apis/docs/chuyen-doi-thuat-toan/changeTypeHash.html . Tra cứu tài liệu chính thức trong phiên; cần merchant xác nhận thông số production và IPN trước go-live. Synthetic IPN trong test không chứng minh kết nối sandbox thật.

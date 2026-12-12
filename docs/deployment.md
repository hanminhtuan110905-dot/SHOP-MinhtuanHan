# Triển khai XAMPP / Linux cPanel

## 1. Chuẩn bị
Chưa được coi bản này là sẵn sàng mở bán cho đến khi checklist cuối đạt. PHP 8.2+ với PDO, pdo_mysql, mbstring, fileinfo, ctype, session; Apache 2.4, mod_rewrite, AllowOverride; MySQL 8 hoặc MariaDB 10.6+ InnoDB. Đã test PHP 8.4/MariaDB 11.8, chưa test PHP 8.2 và MySQL 8. Chọn hosting có SSL, cron, backup và Terminal/SSH nếu dùng công cụ CLI.

## 2. Tạo database
Trong cPanel > MySQL Databases: tạo database và user riêng, gắn user với quyền cần thiết trong database đó. Dùng tên có prefix cPanel. Import theo database/README.md; không import legacy_examples vào production. Database hiện có: backup + preflight + staging + migration; không import schema đè dữ liệu.

## 3. Source và cấu hình
Giải nén thư mục dự án vào document root domain hoặc thư mục con. Không upload original_backup.rar hay database test. Copy .env.example thành .env, điền DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD; APP_URL là URL HTTPS thực, không dấu / cuối. APP_ENV=production, VNPAY_ENABLED=0 đến khi nghiệm thu. Không commit/gửi .env cho người khác.

Cấu trúc hiện giữ root index.php để tương thích MVC. .htaccess chỉ cho truy cập phần công khai và chặn thư mục nội bộ; đặt file nhạy cảm ngoài document root là bước hardening có thể thực hiện cùng kỹ thuật viên hosting. Bắt buộc thử truy cập /.env, /config/database.php, /database/install_clean.sql, /models/User.php: phải 403/404. Không dùng PHP development server cho production.

Trên XAMPP đặt thư mục trong htdocs, bật Apache/MySQL, chọn database thực, cấu hình .env APP_ENV=local. Đường dẫn ảnh/CSS đã dùng relative, hỗ trợ tên folder khác và domain root.

## 4. HTTPS, quyền và upload
Bật AutoSSL và Force HTTPS Redirect trong cPanel. Kiểm cookie Secure/HttpOnly/SameSite. File 644, thư mục 755, .env 600/640 tùy user PHP; chỉ uploads cần ghi. Không dùng 777. Thử upload ảnh đúng, file giả ảnh và .php; file script phải bị từ chối. php.ini: display_errors=Off, log_errors=On, upload_max_filesize=5M, post_max_size=8M hoặc hơn một chút, memory_limit phù hợp. Log PHP để ngoài public_html; quyền truy cập chỉ chủ tài khoản.

## 5. Admin, sản phẩm và tồn
Terminal: `php tools/create_admin.php email-cua-ban` rồi nhập mật khẩu >=12 ký tự qua stdin (private terminal; không đưa vào lệnh/history). Không có admin mặc định. Tạo categories thực tế trong phpMyAdmin. Admin > thêm sản phẩm > sửa > nhập từng size và tồn khả dụng thực tế. Các size S/M/L/XL/XXL, giày 20–59 hoặc .5, ONE; cần size khác phải điều chỉnh validation trước khi bán. Không tự chuyển total cũ sang size. Giá VND nguyên; khuyến mãi phải >0 và <giá gốc.

## 6. Đơn hàng
Admin menu Dashboard / Đơn hàng / Khách hàng. COD: pending → confirmed → packing → shipping → completed. Hoàn tất COD chỉ khi đã thu tiền, sẽ ghi paid. Hủy trước shipping hoàn tồn đúng một lần. Đơn đã shipping không tự hủy để tránh hoàn hàng chưa nhận. Return/refund sau giao hàng phải xử lý vận hành riêng; chưa có module trả hàng.

VNPay: đặt giữ tồn 15 phút, khách chuyển qua cổng. Cấu hình cron mỗi phút: `php /home/CPANEL_USER/public_html/tools/expire_orders.php` (sửa đường dẫn và binary PHP của hosting). Cron chỉ CLI; bảo vệ log ngoài public root. Thanh toán đến sau hủy vẫn ghi paid và giữ cancelled, có lịch sử yêu cầu đối soát; không tự xuất hàng/trừ tồn lại. Theo dõi đơn cancelled + paid hằng ngày. COD giữ tồn tới khi admin xử lý; không tự hết hạn.

## 7. VNPay sandbox rồi production
Xin merchant sandbox mới và cấu hình VNPAY_SANDBOX_TMN_CODE/HASH_SECRET; VNPAY_ENV=sandbox; VNPAY_ENABLED=1. Đăng ký IPN URL `https://DOMAIN/vnpay_php/vnpay_ipn.php` và Return URL `https://DOMAIN/vnpay_php/vnpay_return.php` (thêm subfolder nếu có). APP_URL phải khớp. Thử giao dịch thành công, hủy, thất bại, thiếu IPN và IPN lặp; xác nhận trên merchant portal và database. Return không cập nhật paid. Chưa chạy giao dịch sandbox thật trong phiên này.

Production chỉ sau hợp đồng merchant và chủ shop cho phép: điền bộ PRODUCTION riêng, VNPAY_ENV=production, HTTPS, IPN reachable, đối soát và thử nghiệm được merchant chấp thuận. Không có production key trong gói. Các endpoint query/refund mẫu cũ trả 410 vì chưa đủ bảo mật; dùng merchant portal đối soát/hoàn tiền, rồi admin ghi nhận refunded kèm mã chứng từ.

## 8. SMTP, chính sách, SEO
Chưa có dịch vụ gửi email: không giả vờ đã gửi mail. Cần bổ sung SMTP qua thư viện được duy trì, cấu hình credential ngoài source, SPF/DKIM trước khi bật thông báo/reset password. Điền liên hệ, đổi trả, giao hàng, bảo mật tại views/pages/services.php; không để placeholder khi mở bán. Sitemap: index.php?action=sitemap, dùng APP_URL; gửi URL này tới công cụ tìm kiếm. robots.txt không phải biện pháp bảo mật.

## 9. Backup / restore
Trước mỗi upgrade: export SQL + source + uploads + .env riêng, lưu mã hóa ngoài hosting. Thiết lập backup hàng ngày trong cPanel, giữ nhiều phiên bản; dữ liệu đơn đang bán cần tần suất phù hợp hơn. Thử restore vào DB/thư mục staging; kiểm tra đăng nhập, đơn, ảnh, đối soát. Dừng nhận đơn khi restore; khớp thanh toán từ merchant từ mốc backup, tránh mất đơn mới. Hướng dẫn phục hồi DB ở database/README.md.

## Checklist bắt buộc trước mở bán
- [ ] Staging chạy migration trên bản sao database thực, không mất dữ liệu.
- [ ] Kiểm kê tồn từng size, xác minh giá và ảnh, xóa/ẩn dữ liệu mẫu sau xác nhận của chủ shop.
- [ ] COD đầy đủ + đồng thời đặt tồn cuối + hủy + lịch sử đơn qua QA trên hosting.
- [ ] VNPay sandbox thật, IPN public và đối soát merchant đạt.
- [ ] Domain/SSL/secret rotation/admin và rate limit persistent hoặc WAF.
- [ ] .env/SQL/source bị chặn; upload không thực thi; log không lộ lỗi.
- [ ] Chính sách, thông tin liên hệ và phí giao hàng được chủ shop duyệt.
- [ ] Mobile/browser, ảnh, checkout, backup/restore và cron trên hosting đạt.
- [ ] Merchant production và chủ shop xác nhận trước kích hoạt thanh toán thật.

## Các mục còn mở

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

# Tuấn Hàn Authentic

Website bán quần áo viết bằng PHP theo mô hình MVC. Cửa hàng quản lý tồn kho theo từng size. Trang quản trị hỗ trợ cập nhật sản phẩm, theo dõi khách hàng và xử lý đơn từ xác nhận đến giao hàng.

## Từ giỏ hàng đến đơn hàng

Khách chọn sản phẩm và size, thêm vào giỏ rồi đặt hàng. Khi nhận đơn, máy chủ đọc giá bán từ database và kiểm tra tồn của đúng biến thể. Chi tiết đơn lưu tên, size và giá tại thời điểm mua để lịch sử vẫn đúng khi cửa hàng đổi giá.

| Khi khách hoặc quản trị viên thao tác | Mã nguồn cần đọc |
| --- | --- |
| Gửi yêu cầu đặt hàng | [Điểm vào và định tuyến](index.php) chuyển `place-order` tới [OrderController](controllers/OrderController.php). |
| Giữ hàng, chuyển trạng thái hoặc hủy đơn | [Commerce](models/Commerce.php) xử lý đơn và số lượng còn bán trong `product_variants.stock`. |
| Mở lại đơn đã mua | [Order](models/Order.php) đọc đơn theo cả mã đơn và mã khách, lấy từng dòng hàng từ `order_details`. |

**Ví dụ với áo size M.** Trong bài kiểm thử, kho có 5 áo, khách đặt 2, tồn còn 3. Gửi lại cùng yêu cầu checkout trả về cùng mã đơn và tồn vẫn là 3. Khi hủy đơn, tồn trở lại 5. Yêu cầu hủy lần hai bị từ chối và tồn vẫn là 5. [Xem dữ liệu và các phép kiểm tra](tests/integration.php).

## Chạy trên XAMPP

1. Dùng PHP 8.2 trở lên, Apache có `mod_rewrite` và MySQL 8 hoặc MariaDB 10.6 trở lên. Đặt dự án trong `htdocs` rồi bật Apache và dịch vụ cơ sở dữ liệu.
2. Với database trống, nhập lần lượt `install_clean.sql`, `001_commerce.sql`, `002_login_throttle.sql` trong thư mục `database`. Với database đã có dữ liệu, sao lưu và làm theo mục nâng cấp. Làm theo [hướng dẫn database](database/README.md) tương ứng với cài mới hoặc nâng cấp dữ liệu hiện có. Các file trong `legacy_examples` chỉ dùng để tham khảo.
3. Sao chép `.env.example` thành `.env`. Đặt `APP_ENV=local`, điền thông tin kết nối database và đặt `APP_URL` theo địa chỉ thư mục dự án trên localhost.
4. Mở địa chỉ vừa đặt trong trình duyệt. Để quản trị cửa hàng, chạy `php tools/create_admin.php email-cua-ban` trong terminal tại thư mục dự án rồi nhập mật khẩu khi được hỏi.

Sau khi cấu hình, mở địa chỉ đã đặt ở `APP_URL`. Database mới chưa có sản phẩm. Để thử một đơn COD, tạo danh mục trong bảng `categories`, thêm sản phẩm từ trang quản trị, nhập tồn cho một size rồi chọn đúng size đó ở cửa hàng. [Mẫu cấu hình](.env.example).

## Kiểm thử và triển khai

Để chạy bài kiểm tra đặt và hủy đơn, chuẩn bị database riêng có tên kết thúc bằng `_test`, nhập schema như bước 2, trỏ cấu hình test tới database đó rồi chạy `php tests/integration.php` từ thư mục gốc. Script tạo dữ liệu đơn hàng để kiểm tra. Xem [báo cáo kiểm thử](TEST_REPORT.md) để biết phạm vi đã kiểm tra.

Trước khi mở bán, hoàn tất kiểm thử trên hosting, nhập tồn kho thực, chuẩn bị chính sách bán hàng và nghiệm thu cấu hình merchant trước khi bật VNPay. [Hướng dẫn triển khai](DEPLOYMENT_GUIDE.md) gồm cấu hình cPanel, HTTPS và lịch chạy `tools/expire_orders.php`. Các việc còn lại được theo dõi trong [danh sách công việc](REMAINING_WORK.md) và [báo cáo bảo mật](SECURITY_REPORT.md).

FLEUR KNOWS ATELIER - Website bán mỹ phẩm (PHP & MySQL PDO)
Lấy ý tưởng giao diện và thiết kế Rococo cổ tích từ Flower Knows, giữ nguyên cấu trúc bố cục & mẫu câu lệnh từ TX07_23DH201065.

1. Cấu hình chạy trên XAMPP:
   - Đặt thư mục dự án vào htdocs (hoặc trỏ VirtualHost tới E:\WEBMYPHAM).
   - Bật Apache và MySQL trong XAMPP Control Panel.
   - Mở phpMyAdmin, nhập file database.sql để tạo CSDL `webmypham` cùng toàn bộ bảng và dữ liệu mẫu.
   - Truy cập: http://localhost/WEBMYPHAM/index.php

2. Tài khoản mẫu (tất cả dùng mật khẩu: 123456):
   - Admin: admin / admin@fleurknows.local (toàn quyền & đăng nhập admin/login.php)
   - Khách hàng: khachhang / customer@fleurknows.local
   - Nhân viên: nhanvien / staff@fleurknows.local
   - Quản lý: quanly / manager@fleurknows.local

3. Các tính năng chính:
   - Giao diện cửa hàng pastel Rococo: Trang chủ Hero Banner, Bộ sưu tập (Swan Ballet, Strawberry Rococo, Moonlight Mermaid, Butterfly Cloud Collar, Little Angel), Danh sách mỹ phẩm có lọc theo bộ sưu tập & danh mục, Chi tiết sản phẩm kèm bảng màu swatch, Set quà tặng All-In.
   - Giỏ hàng & Đặt hàng lưu trực tiếp vào MySQL (orders, order_items) dùng PDO Transaction.
   - Menu động nhiều cấp từ bảng `menu` (functions/menu_functions.php) và form thêm menu (pages/menu_add.php -> actions/menu_save.php).
   - Hệ thống phân quyền RBAC: permission.php, permissions.php (3 bảng quyền), permission_manage.php, permission_save.php, search.php, report.php, product.php.
   - Khu vực quản trị độc lập (admin/index.php): CRUD sản phẩm mỹ phẩm, quản lý đơn hàng, quản lý người dùng.

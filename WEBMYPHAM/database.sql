CREATE DATABASE IF NOT EXISTS `webmypham` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `webmypham`;
SET NAMES utf8mb4;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- 1. Bảng `collections` (Bộ sưu tập lấy cảm hứng từ Flower Knows)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `collections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(60) NOT NULL UNIQUE,
  `name` varchar(150) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `lore` text NOT NULL,
  `accent_color` varchar(20) NOT NULL DEFAULT '#c97b8e',
  `bg_tint` varchar(20) NOT NULL DEFAULT '#fdf0f3',
  `image_path` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `collections` (`id`, `slug`, `name`, `subtitle`, `lore`, `accent_color`, `bg_tint`, `image_path`) VALUES
(1, 'swan-ballet', 'Swan Ballet', 'Vũ Điệu Thiên Nga · Bạc & Hồng Phấn', 'Lấy cảm hứng từ vở ba-lê Hồ Thiên Nga cổ điển với họa tiết chạm nổi ruy băng lụa, ánh ngọc trai và sắc hồng sương mai.', '#b56e85', '#fbeff3', 'assets/images/swan-ballet.jpg'),
(2, 'strawberry-rococo', 'Strawberry Rococo', 'Dâu Tây Rococo · Vàng Cổ & Đỏ Dâu', 'Tái hiện cung điện Rococo thế kỷ 18 với đường viền vàng chạm trổ tinh xảo, nơ dâu ngọt ngào và chất son nhung mịn.', '#b84b62', '#fdecef', 'assets/images/strawberry-rococo.jpg'),
(3, 'moonlight-mermaid', 'Moonlight Mermaid', 'Nàng Tiên Cá Ánh Trăng · Xanh Ngọc & Vàng', 'Khám phá đại dương mộng mơ qua hộp phấn vỏ sò chạm nổi, ánh nhũ ngọc trai và sắc xanh dương dịu nhẹ.', '#557ba5', '#ecf3fb', 'assets/images/moonlight-mermaid.jpg'),
(4, 'butterfly-cloud', 'Butterfly Cloud Collar', 'Vân Kiên Hồ Điệp · Ngọc Bích & Mơ Hồng', 'Cảm hứng từ hoa văn vân kiên phương Đông kết hợp cánh bướm thanh thoát và sắc phấn pastel trong veo.', '#5e8878', '#edf6f1', 'assets/images/swan-ballet.jpg'),
(5, 'little-angel', 'Little Angel', 'Tiểu Thiên Thần · Tím Oải Hương & Đồng Cổ', 'Phiên bản giới hạn mang dấu ấn thiên thần cổ điển, chạm khắc nổi 3D cùng hương hoa hồng trắng thanh lịch.', '#7c659d', '#f3effb', 'assets/images/strawberry-rococo.jpg')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `subtitle` = VALUES(`subtitle`),
  `lore` = VALUES(`lore`),
  `accent_color` = VALUES(`accent_color`),
  `bg_tint` = VALUES(`bg_tint`),
  `image_path` = VALUES(`image_path`);

-- --------------------------------------------------------
-- 2. Bảng `products` (Sản phẩm mỹ phẩm)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `collection_id` int(11) NOT NULL,
  `sku` varchar(40) NOT NULL UNIQUE,
  `name` varchar(255) NOT NULL,
  `category` varchar(80) NOT NULL,
  `shade` varchar(120) NOT NULL DEFAULT '01 Rose Petal',
  `swatch_colors` varchar(120) NOT NULL DEFAULT '#d46b7a,#e5989b,#b5485b',
  `price` int(11) NOT NULL,
  `old_price` int(11) DEFAULT NULL,
  `badge` varchar(40) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL DEFAULT 'assets/images/swan-ballet.jpg',
  `description` text NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 25,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_collection` (`collection_id`),
  CONSTRAINT `fk_products_collection` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `collection_id`, `sku`, `name`, `category`, `shade`, `swatch_colors`, `price`, `old_price`, `badge`, `image_path`, `description`, `stock`, `created_at`) VALUES
(1, 1, 'FK-SB-001', 'Bảng Phấn Mắt 6 Ô Swan Ballet Six-Color Eyeshadow', 'Phấn mắt', '01 White Swan · Nâu Khói & Ngọc Trai', '#ead8d7,#c49a9d,#94737b,#6a4e57', 780000, 890000, 'BESTSELLER', 'assets/images/swan-ballet.jpg', 'Bảng phấn mắt 6 ô chạm nổi họa tiết thiên nga ba-lê, kết hợp chất phấn lì mịn và nhũ ngọc trai bắt sáng rực rỡ.', 32, '2026-11-20 09:00:00'),
(2, 1, 'FK-SB-002', 'Son Thỏi Bóng Swan Ballet Shine Lipstick', 'Son môi', 'B02 Mary Jane · Hồng Trà Sữa', '#d87a82,#c25967,#e8a5aa', 460000, 520000, 'NEW', 'assets/images/swan-ballet.jpg', 'Son thỏi thân bạc chạm khắc ruy băng cổ điển, giàu tinh dầu dưỡng giúp môi căng mọng như sương mai.', 45, '2026-11-20 09:10:00'),
(3, 1, 'FK-SB-003', 'Phấn Má Hồng Dập Nổi Swan Ballet Embossed Blush', 'Phấn má', '03 Silky Ribbon · Hồng Đào Sương', '#f2b8c0,#e3919e,#d27485', 590000, 650000, 'HOT', 'assets/images/swan-ballet.jpg', 'Hộp phấn má thiết kế hộp nhạc ba-lê, hạt phấn siêu mịn tệp vào da mang lại gò má ửng hồng tự nhiên.', 28, '2026-11-20 09:20:00'),
(4, 2, 'FK-SR-001', 'Kem Má & Son Nhung Strawberry Rococo Cloud Lip Cream', 'Son môi', 'S04 Strawberry Moon · Đỏ Dâu Nhung', '#c94356,#a62b3d,#df6c7b', 450000, 510000, 'BESTSELLER', 'assets/images/strawberry-rococo.jpg', 'Chất son kem bùn mịn như mây, che phủ vân môi hoàn hảo với thân son chạm trổ Rococo mạ vàng tinh xảo.', 50, '2026-11-20 09:30:00'),
(5, 2, 'FK-SR-002', 'Phấn Má Dâu Tây Strawberry Rococo Embossed Blush', 'Phấn má', '01 Angel Cherie · Hồng Baby Dâu', '#f6c1ca,#ec9aa8,#d96b7e', 580000, 640000, 'LIMITED', 'assets/images/strawberry-rococo.jpg', 'Họa tiết dâu tây dập nổi 3D siêu sắc nét, hương dâu nhẹ nhàng cùng độ bám màu suốt 8 giờ.', 19, '2026-11-20 09:40:00'),
(6, 2, 'FK-SR-003', 'Bảng Mắt 5 Ô Strawberry Rococo Eyeshadow Palette', 'Phấn mắt', '02 Sweet Cacao · Hồng Nâu Ngọt', '#f0d3d5,#c98c92,#8f535a,#5c3339', 760000, 860000, NULL, 'assets/images/strawberry-rococo.jpg', 'Bảng 5 ô hình khung gương hoàng gia, phối màu ngọt ngào phù hợp trang điểm hằng ngày lẫn dự tiệc.', 22, '2026-11-20 09:50:00'),
(7, 3, 'FK-MM-001', 'Son Bóng Ngọc Trai Moonlight Mermaid Lip Gloss', 'Son môi', 'GE03 Coral Jellyfish · Cam Đào Thạch', '#eb8a7c,#dc6b63,#f4b2a8', 470000, 530000, 'NEW', 'assets/images/moonlight-mermaid.jpg', 'Vỏ son chạm nổi nàng tiên cá ánh xanh ngọc trai, hiệu ứng môi căng bóng như mặt nước dưới ánh trăng.', 38, '2026-11-20 10:00:00'),
(8, 3, 'FK-MM-002', 'Bảng Mắt Vỏ Sò Moonlight Mermaid Jewelry Palette', 'Phấn mắt', '01 Stellar Sand · Xanh Ngọc & Cát Vàng', '#dbe7f3,#a2c2de,#e5cfa7,#6f8fb3', 820000, 920000, 'BESTSELLER', 'assets/images/moonlight-mermaid.jpg', 'Hộp phấn hình vỏ sò đính đá lấp lánh, chứa các ô nhũ duochrome chuyển sắc kỳ ảo.', 16, '2026-11-20 10:10:00'),
(9, 3, 'FK-MM-003', 'Phấn Phủ Ngọc Trai Moonlight Setting Powder', 'Phấn phủ', '01 Fair Ivory · Trắng Ngọc Trai', '#fdf3ee,#f5e3da,#ebd0c4', 690000, 770000, NULL, 'assets/images/moonlight-mermaid.jpg', 'Phấn phủ nén kiềm dầu dịu nhẹ, làm mờ lỗ chân lông tức thì mà vẫn giữ độ ẩm mượt cho làn da.', 24, '2026-11-20 10:20:00'),
(10, 4, 'FK-BC-001', 'Gương Cầm Tay Hoàng Gia Butterfly Cloud Hand Mirror', 'Phụ kiện', 'Misty Jade · Xanh Ngọc Bích', '#9ec5b6,#d9ebe3,#c9a25d', 420000, 480000, 'LIMITED', 'assets/images/swan-ballet.jpg', 'Gương cầm tay chạm khắc cánh bướm và vân kiên cổ điển, phụ kiện trang điểm biểu tượng của Flower Muse.', 40, '2026-11-20 10:30:00'),
(11, 5, 'FK-LA-001', 'Nước Hoa Thiên Thần Little Angel Eau De Parfum 50ml', 'Nước hoa', 'White Rose & Vanilla · Hoa Hồng Trắng', '#e4d8f2,#c5b0de,#c9a25d', 1290000, 1450000, 'LUXURY', 'assets/images/strawberry-rococo.jpg', 'Chai thủy tinh điêu khắc thiên thần cổ điển, tầng hương đầu lê trắng thanh mát hòa quyện hoa hồng và xạ hương.', 12, '2026-11-20 10:40:00'),
(12, 2, 'FK-SET-001', 'Set Quà Tặng All-In Fairytale Collector Box', 'Set quà tặng', 'Full 6 Món + Hộp Nhạc Cổ Tích', '#f5cad3,#e295a7,#c9a25d', 2950000, 3490000, 'ALL-IN SET', 'assets/images/hero-banner.jpg', 'Trọn bộ sưu tập gồm bảng mắt, 2 son nhung, phấn má, gương cầm tay và hộp đựng trang sức chạm trổ sang trọng.', 8, '2026-11-20 10:50:00')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `price` = VALUES(`price`),
  `stock` = VALUES(`stock`);

-- --------------------------------------------------------
-- 3. Bảng `menu` (Menu đa cấp động từ MySQL)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idcha` int(11) NOT NULL DEFAULT 0,
  `ten_menu` varchar(150) NOT NULL,
  `mo_ta` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idcha` (`idcha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `menu` (`id`, `idcha`, `ten_menu`, `mo_ta`, `url`) VALUES
(1, 0, 'Bộ sưu tập Cổ Tích', 'Các bộ sưu tập chủ đề Flower Knows', 'index.php?page=collections'),
(2, 1, 'Swan Ballet', 'Vũ điệu thiên nga', 'index.php?page=products&collection=swan-ballet'),
(3, 1, 'Strawberry Rococo', 'Dâu tây hoàng gia Rococo', 'index.php?page=products&collection=strawberry-rococo'),
(4, 1, 'Moonlight Mermaid', 'Nàng tiên cá ánh trăng', 'index.php?page=products&collection=moonlight-mermaid'),
(5, 0, 'Danh mục Mỹ phẩm', 'Phân loại sản phẩm trang điểm', 'index.php?page=products'),
(6, 5, 'Son môi', 'Son thỏi & Son kem nhung', 'index.php?page=products&category=Son%20m%C3%B4i'),
(7, 5, 'Phấn má & Phấn mắt', 'Phấn dập nổi 3D', 'index.php?page=products&category=Ph%E1%BA%A5n%20m%E1%BA%AFt'),
(8, 5, 'Phụ kiện & Set quà', 'Gương cầm tay & Hộp quà All-In', 'index.php?page=gift_sets')
ON DUPLICATE KEY UPDATE `ten_menu` = VALUES(`ten_menu`);

-- --------------------------------------------------------
-- 4. Bảng `orders` & `order_items` (Đơn hàng giỏ hàng)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` varchar(255) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `total_amount` int(11) NOT NULL,
  `status` varchar(40) NOT NULL DEFAULT 'Chờ xác nhận',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `unit_price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Hệ thống phân quyền RBAC (`roles`, `permissions`, `role_permissions`, `users`)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `roles` (
  `code` varchar(30) NOT NULL PRIMARY KEY,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
  `code` varchar(60) NOT NULL PRIMARY KEY,
  `name` varchar(120) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
  `role_code` varchar(30) NOT NULL,
  `permission_code` varchar(60) NOT NULL,
  PRIMARY KEY (`role_code`, `permission_code`),
  KEY `idx_permission_code` (`permission_code`),
  FOREIGN KEY (`role_code`) REFERENCES `roles`(`code`),
  FOREIGN KEY (`permission_code`) REFERENCES `permissions`(`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`code`, `name`) VALUES
('admin', 'Admin (Chủ cửa hàng)'),
('guest', 'Khách vãng lai'),
('customer', 'Khách hàng thành viên'),
('staff', 'Nhân viên bán hàng'),
('manager', 'Quản lý cửa hàng')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `permissions` (`code`, `name`, `description`) VALUES
('product.view', 'Xem sản phẩm', 'Xem danh sách và chi tiết mỹ phẩm'),
('product.create', 'Thêm sản phẩm', 'Tạo sản phẩm mỹ phẩm mới'),
('product.update', 'Sửa sản phẩm', 'Cập nhật giá, tồn kho, mô tả sản phẩm'),
('product.delete', 'Xóa sản phẩm', 'Xóa sản phẩm khỏi hệ thống'),
('product.search', 'Tìm kiếm sản phẩm', 'Tìm kiếm mỹ phẩm theo tên, bộ sưu tập'),
('product.report', 'Thống kê doanh thu', 'Xem báo cáo thống kê sản phẩm & đơn hàng'),
('order.manage', 'Quản lý đơn hàng', 'Xem và cập nhật trạng thái đơn hàng'),
('menu.manage', 'Quản lý menu', 'Thêm danh mục vào thanh điều hướng động'),
('permission.manage', 'Quản lý phân quyền', 'Gán quyền cho vai trò'),
('user.manage', 'Quản lý người dùng', 'Xem và đổi vai trò tài khoản')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `description` = VALUES(`description`);

INSERT IGNORE INTO `role_permissions` (`role_code`, `permission_code`) VALUES
('guest', 'product.view'),
('guest', 'product.search'),
('customer', 'product.view'),
('customer', 'product.search'),
('staff', 'product.view'),
('staff', 'product.create'),
('staff', 'product.update'),
('staff', 'product.search'),
('staff', 'order.manage'),
('manager', 'product.view'),
('manager', 'product.create'),
('manager', 'product.update'),
('manager', 'product.delete'),
('manager', 'product.search'),
('manager', 'product.report'),
('manager', 'order.manage'),
('manager', 'menu.manage');

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL UNIQUE,
  `password_hash` varchar(255) NOT NULL,
  `role_code` varchar(30) NOT NULL,
  `username` varchar(100) NULL UNIQUE,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`role_code`) REFERENCES `roles`(`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mật khẩu mặc định cho tất cả tài khoản mẫu là: 123456
INSERT IGNORE INTO `users` (`username`, `full_name`, `email`, `password_hash`, `role_code`) VALUES
('admin', 'Admin Fleur Muse', 'admin@fleurknows.local', '$2y$10$4aIQwsRVqKIAD/iVIwwpme4JvpY03YJlnhjW.rZiE2hwEoQYFjL0W', 'admin'),
('khachhang', 'Ngọc Lan (Thành viên)', 'customer@fleurknows.local', '$2y$10$4aIQwsRVqKIAD/iVIwwpme4JvpY03YJlnhjW.rZiE2hwEoQYFjL0W', 'customer'),
('nhanvien', 'Minh Anh (Nhân viên)', 'staff@fleurknows.local', '$2y$10$4aIQwsRVqKIAD/iVIwwpme4JvpY03YJlnhjW.rZiE2hwEoQYFjL0W', 'staff'),
('quanly', 'Thảo Vy (Quản lý)', 'manager@fleurknows.local', '$2y$10$4aIQwsRVqKIAD/iVIwwpme4JvpY03YJlnhjW.rZiE2hwEoQYFjL0W', 'manager');

COMMIT;

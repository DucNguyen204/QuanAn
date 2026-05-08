

CREATE DATABASE IF NOT EXISTS quanan_huongviet
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE quanan_huongviet;


CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  description VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) DEFAULT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  avatar VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) DEFAULT 1,
  last_login DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
) ENGINE=InnoDB;


CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  icon VARCHAR(50) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  sort_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  description TEXT DEFAULT NULL,
  price DECIMAL(12,0) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  badge VARCHAR(20) DEFAULT NULL COMMENT 'hot, new, popular',
  badge_text VARCHAR(50) DEFAULT NULL,
  is_available TINYINT(1) DEFAULT 1,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;


CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(100) DEFAULT NULL,
  customer_type ENUM('vang_lai', 'quen', 'vip') DEFAULT 'vang_lai',
  total_visits INT DEFAULT 0,
  total_spent DECIMAL(15,0) DEFAULT 0,
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE tables (
  id INT AUTO_INCREMENT PRIMARY KEY,
  table_number VARCHAR(10) NOT NULL UNIQUE,
  capacity INT NOT NULL DEFAULT 4,
  location VARCHAR(50) DEFAULT NULL COMMENT 'trong nhà, ngoài sân, VIP',
  status ENUM('trong', 'dang_su_dung', 'da_dat', 'bao_tri') DEFAULT 'trong',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT DEFAULT NULL,
  table_id INT DEFAULT NULL,
  guest_name VARCHAR(100) NOT NULL,
  guest_phone VARCHAR(20) NOT NULL,
  guest_count INT NOT NULL DEFAULT 1,
  reservation_date DATE NOT NULL,
  reservation_time TIME NOT NULL,
  note TEXT DEFAULT NULL,
  status ENUM('cho_xac_nhan', 'da_xac_nhan', 'hoan_thanh', 'da_huy') DEFAULT 'cho_xac_nhan',
  confirmed_by INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
  FOREIGN KEY (table_id) REFERENCES tables(id) ON DELETE SET NULL,
  FOREIGN KEY (confirmed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  table_id INT DEFAULT NULL,
  customer_id INT DEFAULT NULL,
  user_id INT DEFAULT NULL COMMENT 'Nhân viên phục vụ',
  order_code VARCHAR(20) NOT NULL UNIQUE,
  subtotal DECIMAL(15,0) DEFAULT 0,
  discount DECIMAL(15,0) DEFAULT 0,
  total DECIMAL(15,0) DEFAULT 0,
  payment_method ENUM('tien_mat', 'chuyen_khoan', 'the') DEFAULT 'tien_mat',
  status ENUM('dang_cho', 'dang_nau', 'hoan_thanh', 'da_thanh_toan', 'da_huy') DEFAULT 'dang_cho',
  note TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (table_id) REFERENCES tables(id) ON DELETE SET NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_item_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  unit_price DECIMAL(12,0) NOT NULL,
  total_price DECIMAL(12,0) NOT NULL,
  note VARCHAR(255) DEFAULT NULL,
  status ENUM('dang_cho', 'dang_nau', 'da_xong', 'da_huy') DEFAULT 'dang_cho',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE RESTRICT
) ENGINE=InnoDB;


CREATE TABLE inventory (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  unit VARCHAR(20) NOT NULL COMMENT 'kg, lít, gói, con...',
  quantity DECIMAL(10,2) DEFAULT 0,
  min_quantity DECIMAL(10,2) DEFAULT 0 COMMENT 'Mức tồn kho tối thiểu',
  unit_price DECIMAL(12,0) DEFAULT 0,
  category VARCHAR(50) DEFAULT NULL COMMENT 'thịt, rau, gia vị, đồ uống...',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE inventory_imports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  inventory_id INT NOT NULL,
  user_id INT DEFAULT NULL COMMENT 'Người nhập',
  quantity DECIMAL(10,2) NOT NULL,
  unit_price DECIMAL(12,0) NOT NULL,
  total_price DECIMAL(15,0) NOT NULL,
  supplier VARCHAR(150) DEFAULT NULL,
  note TEXT DEFAULT NULL,
  import_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (inventory_id) REFERENCES inventory(id) ON DELETE RESTRICT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  excerpt TEXT DEFAULT NULL,
  content LONGTEXT DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL,
  views INT DEFAULT 0,
  is_published TINYINT(1) DEFAULT 1,
  published_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  location VARCHAR(100) DEFAULT NULL,
  rating TINYINT NOT NULL DEFAULT 5,
  content TEXT NOT NULL,
  is_visible TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;




-- Vai trò
INSERT INTO roles (name, description) VALUES
('giam_doc', 'Giám đốc - Toàn quyền quản lý'),
('truong_phong_ke_toan', 'Trưởng phòng kế toán - Quản lý tài chính, báo cáo'),
('truong_phong_am_thuc', 'Trưởng phòng ẩm thực - Quản lý thực đơn, kho'),
('thu_ngan', 'Thu ngân - Thanh toán, quản lý đơn hàng'),
('phuc_vu', 'Phục vụ - Gọi món, phục vụ khách'),
('lao_cong', 'Lao công - Xem thông tin cơ bản');

-- Tài khoản mẫu (password: 123456 - đã hash bằng password_hash)
INSERT INTO users (role_id, username, password, full_name, email, phone) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguyễn Văn Admin', 'admin@huongviet.vn', '0901000001'),
(2, 'ketoan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trần Thị Kế Toán', 'ketoan@huongviet.vn', '0901000002'),
(3, 'beptruong', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lê Văn Bếp Trưởng', 'bep@huongviet.vn', '0901000003'),
(4, 'thungan01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Phạm Thị Thu Ngân', 'thungan@huongviet.vn', '0901000004'),
(5, 'phucvu01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hoàng Văn Phục Vụ', 'phucvu@huongviet.vn', '0901000005'),
(6, 'laocong01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Đỗ Thị Lao Công', 'laocong@huongviet.vn', '0901000006');

-- Nhóm món ăn
INSERT INTO categories (name, slug, icon, description, sort_order) VALUES
('Món xào', 'mon-xao', 'fa-fire-flame-curved', 'Các món xào với lửa lớn, giữ nguyên hương vị', 1),
('Món chiên', 'mon-chien', 'fa-drumstick-bite', 'Chiên giòn rụm, thơm ngon', 2),
('Món nướng', 'mon-nuong', 'fa-fire', 'Nướng than hoa, đậm đà gia vị', 3),
('Món hấp', 'mon-hap', 'fa-cloud', 'Hấp giữ trọn dinh dưỡng', 4),
('Món nước', 'mon-nuoc', 'fa-bowl-food', 'Phở, bún, hủ tiếu, cháo...', 5),
('Món nguội', 'mon-nguoi', 'fa-leaf', 'Gỏi cuốn, salad, khai vị', 6),
('Lẩu', 'lau', 'fa-fire-burner', 'Lẩu các loại cho nhóm', 7),
('Cơm', 'com', 'fa-utensils', 'Cơm tấm, cơm chiên, cơm phần', 8),
('Đồ uống', 'do-uong', 'fa-mug-hot', 'Nước ngọt, bia, trà, cà phê', 9);

-- Món ăn mẫu
INSERT INTO menu_items (category_id, name, slug, description, price, image, badge, badge_text) VALUES
(5, 'Phở Bò Đặc Biệt', 'pho-bo-dac-biet', 'Phở bò truyền thống với nước dùng hầm 12 giờ, thịt bò tươi và gia vị đặc trưng.', 75000, 'dish_pho.png', 'hot', '🔥 Hot'),
(5, 'Bún Bò Huế', 'bun-bo-hue', 'Bún bò Huế cay nồng đặc trưng, với chả, giò heo và sả thơm lừng.', 65000, 'dish_bun_bo.png', 'popular', '⭐ Phổ Biến'),
(2, 'Bánh Mì Đặc Biệt', 'banh-mi-dac-biet', 'Bánh mì giòn rụm với đủ loại nhân: pâté, thịt nướng, dưa cải, rau thơm.', 35000, 'dish_banh_mi.png', 'new', '✨ Mới'),
(8, 'Cơm Tấm Sườn Bì', 'com-tam-suon-bi', 'Cơm tấm sườn nướng thơm ngon, kèm bì, chả trứng và nước mắm đặc chế.', 70000, 'dish_com_tam.png', 'hot', '🔥 Hot'),
(6, 'Gỏi Cuốn Tôm Thịt', 'goi-cuon-tom-thit', 'Gỏi cuốn tươi với tôm luộc, thịt heo, bún, rau sống bọc trong bánh tráng.', 45000, 'dish_goi_cuon.png', 'popular', '⭐ Phổ Biến'),
(5, 'Phở Gà Truyền Thống', 'pho-ga-truyen-thong', 'Phở gà nước dùng thanh ngọt tự nhiên, thịt gà thả vườn mềm thơm đặc biệt.', 65000, 'dish_pho.png', NULL, NULL),
(1, 'Bò Xào Lúc Lắc', 'bo-xao-luc-lac', 'Thịt bò Úc xào với tiêu đen, tỏi, hành tây trên lửa lớn.', 120000, 'dish_pho.png', 'hot', '🔥 Hot'),
(3, 'Sườn Heo Nướng Muối Ớt', 'suon-heo-nuong-muoi-ot', 'Sườn heo nướng muối ớt sa tế thơm lừng, ăn kèm rau sống.', 95000, 'dish_com_tam.png', NULL, NULL),
(4, 'Gà Hấp Lá Chanh', 'ga-hap-la-chanh', 'Gà ta hấp lá chanh thơm ngon, giữ trọn vị ngọt tự nhiên.', 150000, 'dish_goi_cuon.png', 'new', '✨ Mới'),
(7, 'Lẩu Thái Hải Sản', 'lau-thai-hai-san', 'Lẩu Thái chua cay với tôm, mực, cá, nghêu và rau tươi.', 280000, 'dish_bun_bo.png', 'popular', '⭐ Phổ Biến');

-- Bàn ăn
INSERT INTO tables (table_number, capacity, location) VALUES
('B01', 4, 'Trong nhà'), ('B02', 4, 'Trong nhà'),
('B03', 6, 'Trong nhà'), ('B04', 6, 'Trong nhà'),
('B05', 2, 'Trong nhà'), ('B06', 2, 'Trong nhà'),
('B07', 8, 'Ngoài sân'), ('B08', 8, 'Ngoài sân'),
('B09', 10, 'Phòng VIP'), ('B10', 12, 'Phòng VIP');

-- Khách hàng mẫu
INSERT INTO customers (full_name, phone, email, customer_type, total_visits) VALUES
('Nguyễn Minh Tuấn', '0912345678', 'tuan@gmail.com', 'vip', 25),
('Trần Thị Lan Anh', '0923456789', 'lananh@gmail.com', 'quen', 12),
('Phạm Văn Đức', '0934567890', NULL, 'vang_lai', 1),
('Lê Thị Hồng', '0945678901', 'hong@gmail.com', 'quen', 8);

-- Đánh giá mẫu
INSERT INTO testimonials (customer_name, location, rating, content) VALUES
('Nguyễn Minh Tuấn', 'TP. Hồ Chí Minh', 5, 'Phở bò ở đây cực kỳ ngon! Nước dùng ngọt tự nhiên, thịt bò tươi. Không gian nhà hàng cũng rất ấm cúng và sạch sẽ.'),
('Trần Thị Lan Anh', 'Hà Nội', 5, 'Lần đầu đến thử và đã trở thành khách quen. Gỏi cuốn tươi, cơm tấm thơm ngon. Nhân viên phục vụ nhiệt tình!'),
('Phạm Văn Đức', 'Đà Nẵng', 5, 'Bún bò Huế đúng vị miền Trung, cay vừa phải, thơm lừng sả. Giá cả hợp lý, phần ăn đầy đặn. Rất hài lòng!');

-- Tin tức mẫu
INSERT INTO blog_posts (user_id, title, slug, excerpt, image, views, is_published, published_at) VALUES
(1, 'Bí Quyết Nấu Phở Bò Đúng Vị Hà Nội', 'bi-quyet-nau-pho-bo', 'Khám phá những bí quyết nấu phở bò truyền thống với nước dùng trong vắt, ngọt thanh và hương vị khó quên.', 'dish_pho.png', 1200, 1, '2026-04-18 10:00:00'),
(1, '5 Món Ăn Đường Phố Việt Nam Được Thế Giới Yêu Thích', '5-mon-an-duong-pho', 'Ẩm thực đường phố Việt Nam luôn là điểm đến của nhiều du khách quốc tế.', 'dish_banh_mi.png', 2400, 1, '2026-04-15 08:00:00'),
(1, 'Nghệ Thuật Cuốn Gỏi Cuốn Chuẩn Vị Nam Bộ', 'nghe-thuat-goi-cuon', 'Gỏi cuốn không chỉ là món ăn mà còn là nghệ thuật. Tìm hiểu cách chọn nguyên liệu tươi ngon.', 'dish_goi_cuon.png', 980, 1, '2026-04-12 14:00:00');

-- Kho nguyên liệu mẫu
INSERT INTO inventory (name, unit, quantity, min_quantity, unit_price, category) VALUES
('Thịt bò Úc', 'kg', 25.00, 5.00, 350000, 'Thịt'),
('Thịt heo', 'kg', 30.00, 10.00, 120000, 'Thịt'),
('Gà ta', 'con', 15.00, 5.00, 180000, 'Thịt'),
('Tôm sú', 'kg', 10.00, 3.00, 280000, 'Hải sản'),
('Mực ống', 'kg', 8.00, 2.00, 200000, 'Hải sản'),
('Bánh phở', 'kg', 20.00, 5.00, 25000, 'Tinh bột'),
('Bún tươi', 'kg', 15.00, 5.00, 20000, 'Tinh bột'),
('Gạo tấm', 'kg', 50.00, 10.00, 18000, 'Tinh bột'),
('Rau xà lách', 'kg', 10.00, 3.00, 15000, 'Rau củ'),
('Hành lá', 'kg', 5.00, 2.00, 25000, 'Rau củ'),
('Nước mắm', 'lít', 20.00, 5.00, 45000, 'Gia vị'),
('Dầu ăn', 'lít', 30.00, 10.00, 35000, 'Gia vị'),
('Coca Cola', 'lon', 120.00, 24.00, 8000, 'Đồ uống'),
('Bia Tiger', 'lon', 100.00, 24.00, 12000, 'Đồ uống');

-- Bài viết blog
INSERT INTO blog_posts (user_id, title, slug, excerpt, content, image, is_published, published_at, views) VALUES
(1, 'Bí Quyết Nấu Phở Bò Đúng Vị Hà Nội', 'bi-quyet-nau-pho-bo',
 'Khám phá những bí quyết nấu phở bò truyền thống với nước dùng trong vắt, ngọt thanh và hương vị khó quên của người Hà Nội.',
 'Phở bò Hà Nội là một trong những món ăn biểu tượng của ẩm thực Việt Nam. Bí quyết nằm ở nước dùng được hầm từ xương bò trong ít nhất 12 giờ, kết hợp cùng các loại gia vị truyền thống như hoa hồi, quế, thảo quả. Bánh phở phải mỏng, dai và mềm vừa phải.',
 'dish_pho.png', 1, '2026-04-18 10:00:00', 1200),

(1, '5 Món Ăn Đường Phố Việt Nam Được Thế Giới Yêu Thích', '5-mon-an-duong-pho',
 'Ẩm thực đường phố Việt Nam luôn là điểm đến của nhiều du khách quốc tế. Cùng khám phá 5 món nổi tiếng toàn cầu.',
 'Từ phở, bánh mì đến bún chả, gỏi cuốn và cà phê sữa đá — ẩm thực đường phố Việt Nam đã chinh phục thực khách khắp thế giới. Các tạp chí ẩm thực hàng đầu như Lonely Planet, CNN Travel đều đánh giá Việt Nam là thiên đường street food.',
 'dish_banh_mi.png', 1, '2026-04-15 14:30:00', 2400),

(1, 'Nghệ Thuật Cuốn Gỏi Cuốn Chuẩn Vị Nam Bộ', 'nghe-thuat-goi-cuon',
 'Gỏi cuốn không chỉ là món ăn mà còn là nghệ thuật. Tìm hiểu cách chọn nguyên liệu tươi ngon và kỹ thuật cuốn đẹp mắt.',
 'Gỏi cuốn là sự kết hợp hoàn hảo giữa tôm luộc, thịt heo, bún, rau sống trong lớp bánh tráng mỏng. Bí quyết là chọn bánh tráng vừa mềm, nhúng nước vừa đủ, sắp xếp nguyên liệu đều tay để cuốn đẹp và chắc.',
 'dish_goi_cuon.png', 1, '2026-04-12 09:00:00', 980);

CREATE DATABASE IF NOT EXISTS vf_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vf_website;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  body_type VARCHAR(100) NOT NULL,
  seats TINYINT UNSIGNED NOT NULL,
  price DECIMAL(15,0) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(15) NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS quote_requests (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(15) NOT NULL,
  price DECIMAL(15,0) NOT NULL,
  status ENUM('pending','contacted','completed') NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_quote_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_quote_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Giá minh họa cho đồ án, không phải báo giá niêm yết hiện hành.
INSERT INTO products (id, name, body_type, seats, price, description, image) VALUES
(1, 'VinFast VF 3', 'SUV đô thị cỡ nhỏ', 4, 299000000, 'VinFast VF 3 là mẫu ô tô điện đô thị nhỏ gọn, thiết kế vuông vắn và dễ di chuyển trong phố. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/vf3.jpg'),
(2, 'VinFast VF 5', 'SUV điện đô thị', 5, 529000000, 'VinFast VF 5 là dòng xe điện 5 chỗ hướng đến nhu cầu đi lại hằng ngày của gia đình. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/vf5.jpg'),
(3, 'VinFast VF 6', 'SUV điện', 5, 689000000, 'VinFast VF 6 là mẫu SUV điện 5 chỗ với kiểu dáng hiện đại, phù hợp di chuyển trong đô thị và trên các chuyến đi xa. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/vf6.jpg'),
(4, 'VinFast VF 7', 'SUV điện', 5, 799000000, 'VinFast VF 7 có thiết kế thể thao và không gian 5 chỗ. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/vf7.jpg'),
(5, 'VinFast VF 8', 'SUV điện', 5, 1019000000, 'VinFast VF 8 là dòng SUV điện 5 chỗ dành cho gia đình, có thiết kế hiện đại. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/vf8.jpg'),
(6, 'VinFast VF 9', 'SUV điện', 7, 1499000000, 'VinFast VF 9 là dòng SUV điện 7 chỗ, hướng đến nhu cầu di chuyển của gia đình đông người. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/vf9.jpg'),
(7, 'VinFast VF e34', 'SUV điện', 5, 710000000, 'VinFast VF e34 là một trong những mẫu SUV điện đầu tiên của VinFast tại Việt Nam. Giá hiển thị chỉ để minh họa cho đồ án; tình trạng kinh doanh cần kiểm tra với hãng.', 'images/cars/vfe34.jpg'),
(8, 'VinFast Fadil', 'Hatchback', 5, 425000000, 'VinFast Fadil là mẫu xe hatchback 5 chỗ đã từng được phân phối tại Việt Nam. Giá hiển thị là giá minh họa, không phải báo giá hiện hành.', 'images/cars/fadil.jpg'),
(9, 'VinFast Lux A2.0', 'Sedan', 5, 881000000, 'VinFast Lux A2.0 là mẫu sedan 5 chỗ đã từng được phân phối tại Việt Nam. Giá hiển thị là giá minh họa, không phải báo giá hiện hành.', 'images/cars/lux-a20.jpg'),
(10, 'VinFast Lux SA2.0', 'SUV', 7, 1552000000, 'VinFast Lux SA2.0 là mẫu SUV 7 chỗ đã từng được phân phối tại Việt Nam. Giá hiển thị là giá minh họa, không phải báo giá hiện hành.', 'images/cars/lux-sa20.jpg'),
(11, 'VinFast President', 'SUV', 5, 4600000000, 'VinFast President là mẫu SUV cao cấp từng được VinFast giới thiệu tại Việt Nam. Giá hiển thị là giá minh họa, không phải báo giá hiện hành.', 'images/cars/president.jpg'),
(12, 'VinFast Minio Green', 'Xe điện đô thị', 4, 269000000, 'VinFast Minio Green là mẫu xe điện nhỏ gọn dành cho đô thị. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/minio-green.jpg'),
(13, 'VinFast Limo Green', 'MPV điện', 7, 749000000, 'VinFast Limo Green là mẫu MPV điện 7 chỗ phục vụ nhu cầu di chuyển gia đình và dịch vụ. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/limo-green.jpg'),
(14, 'VinFast EC Van', 'Xe van điện', 2, 285000000, 'VinFast EC Van là mẫu xe van điện dành cho việc vận chuyển hàng hóa trong đô thị. Giá hiển thị chỉ để minh họa cho đồ án.', 'images/cars/ec-van.jpg');

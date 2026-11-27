# Website bán ô tô V-F

Đồ án PHP thuần, MySQL/MariaDB, HTML, CSS và JavaScript thuần. Website hiển thị 14 mẫu xe VinFast, cho phép đăng ký, đăng nhập và gửi yêu cầu báo giá. **Giá trong dữ liệu mẫu chỉ để minh họa; một số xe đã ngừng kinh doanh.**

## Cài đặt trên XAMPP

1. Cài XAMPP có PHP 8.x, Apache và MySQL/MariaDB.
2. Chép thư mục project vào `C:\xampp\htdocs\VF-Website` nếu muốn dùng địa chỉ theo đề bài. Thư mục hiện tại là `D:\xampp\htdocs\WebsiteBanXeVF` và vẫn chạy được tại `http://localhost/WebsiteBanXeVF/`.
3. Khởi động Apache và MySQL trong XAMPP Control Panel.
4. Mở `http://localhost/phpmyadmin`, chọn **Import** và nhập `database/vf_website.sql`. File tự tạo database `vf_website` và 3 bảng. Chỉ import một lần vào database trống vì 14 sản phẩm có ID cố định.
5. Kiểm tra thông tin kết nối ở `includes/db.php`: mặc định host `localhost`, database `vf_website`, user `root`, mật khẩu rỗng. Chỉ dùng cấu hình này trên localhost.
6. Mở `http://localhost/WebsiteBanXeVF/` hoặc `http://localhost/VF-Website/` theo tên thư mục đã chép.

Nếu XAMPP dùng cổng Apache khác 80, thêm cổng vào địa chỉ, ví dụ `http://localhost:8080/WebsiteBanXeVF/`.

## Cấu trúc

```text
index.php                  Trang chủ, slider và phân trang 9 xe
products.php               Toàn bộ sản phẩm
detail.php                 Chi tiết xe theo ID
contact.php                Thông tin liên hệ
auth.php                   Đăng ký và đăng nhập
logout.php                 Đăng xuất bằng POST và CSRF
offer.php                  Form báo giá và màn hình xác nhận
includes/db.php            Cấu hình và kết nối PDO
includes/functions.php     Session, CSRF, validate và hàm dùng chung
includes/header.php        Header, menu xe lấy từ database
includes/footer.php        Footer dùng chung
includes/product-card.php  Thẻ xe dùng chung
css/style.css              Toàn bộ giao diện
js/main.js                 Slider, menu và validate trình duyệt
images/placeholder.svg     Ảnh dự phòng cục bộ
database/vf_website.sql    Cấu trúc 3 bảng và 14 xe mẫu
```

## Quản lý dữ liệu và tùy chỉnh

- `products`: chứa tên xe, kiểu dáng, số chỗ, giá, mô tả và đường dẫn ảnh. Có thể thêm, sửa, xóa trong tab **Browse** của phpMyAdmin. Xóa xe đã có yêu cầu báo giá sẽ bị khóa ngoại từ chối để giữ lịch sử.
- `users`: xem danh sách tài khoản. Mật khẩu chỉ được lưu dưới dạng hash, không xem được mật khẩu gốc.
- `quote_requests`: xem các yêu cầu báo giá; sửa cột `status` thành `pending` (chờ liên hệ), `contacted` (đã liên hệ), hoặc `completed` (hoàn thành). Giá ở đây là giá xe trong database tại thời điểm gửi yêu cầu.
- Đổi số sản phẩm mỗi trang: sửa số `9` trong `index.php` ở phép tính số trang và câu truy vấn `LIMIT`.
- Đổi màu chính: sửa các biến `--blue`, `--dark`, `--soft` ở đầu `css/style.css`.
- Đổi thông tin liên hệ: sửa số điện thoại, email và địa chỉ trong `includes/header.php`, `includes/footer.php`, `contact.php`.
- Logo hiện là chữ V-F trong Header/Footer. Có thể thay phần tử `.brand-mark` bằng `<img src="images/logo.png" alt="V-F">` và đặt ảnh logo trong `images/`. Điều chỉnh kích thước trong CSS.

## Hình ảnh

Do trang VinFast chính thức trả HTTP 403 khi tải ảnh trực tiếp trong môi trường tạo project, project hiện dùng `images/placeholder.svg` khi file ảnh chưa tồn tại. **Chưa có ảnh xe thật hoặc banner thật trong project.** Không dùng ảnh AI hay ảnh hãng khác để thay thế. Để hoàn thiện:

1. Lấy ảnh đúng mẫu xe từ [trang ô tô chính thức của VinFast](https://vinfastauto.com/vn_vi/vinfast-car) hoặc tài liệu truyền thông chính thức được phép dùng cho đồ án; kiểm tra quyền sử dụng ảnh trước khi công bố website.
2. Tạo thư mục `images/cars/`, lưu đúng các tên: `vf3.jpg`, `vf5.jpg`, `vf6.jpg`, `vf7.jpg`, `vf8.jpg`, `vf9.jpg`, `vfe34.jpg`, `fadil.jpg`, `lux-a20.jpg`, `lux-sa20.jpg`, `president.jpg`, `minio-green.jpg`, `limo-green.jpg`, `ec-van.jpg`. Đây là các đường dẫn đã khai báo trong database. Nên chọn ảnh tỷ lệ gần 16:10, định dạng JPG.
3. Tạo `images/banners/`, thêm `banner-1.jpg`, `banner-2.jpg`, `banner-3.jpg` cho VF 3, VF 6, VF 9. Đường dẫn được khai báo trong `index.php`.
4. Khi file có mặt, website tự dùng ảnh thật thay ảnh dự phòng. Ảnh sản phẩm dùng `object-fit: contain`; banner dùng `object-fit: cover`.

Tên và số chỗ các xe được đối chiếu từ [danh sách xe VinFast](https://vinfastauto.com/vn_vi/vinfast-car). Giá của các xe điện mới được tham khảo từ [thông báo giá VinFast tháng 5/2026](https://static-cms-prod.vinfastauto.com/202600522_thong-bao-chinh-sach-gia-ban-cac-dong-xe-vinfast-thang-05.2026_1.pdf); các mẫu cũ dùng giá minh họa không được xem là giá bán hiện tại.

## Luồng sử dụng

Chọn xe trên trang chủ, trang sản phẩm hoặc menu Header để xem chi tiết. Bấm **Nhận ưu đãi** khi chưa đăng nhập sẽ mở trang đăng nhập; sau khi đăng ký/đăng nhập thành công sẽ về trang chủ. Khi đã đăng nhập, bấm nút này sẽ mở form báo giá. Sau khi lưu thành công, `offer.php` chuyển hướng sang màn hình xác nhận để tránh gửi lại khi tải trang.

Các form dùng CSRF token và kiểm tra dữ liệu ở PHP; JavaScript chỉ hỗ trợ hiển thị lỗi sớm. Dữ liệu hiển thị được escape bằng `htmlspecialchars`, truy vấn có tham số dùng PDO prepared statements, mật khẩu được băm bằng `password_hash`.

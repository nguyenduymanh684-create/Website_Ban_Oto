<footer class="site-footer">
    <div class="container footer-grid">
        <div><a class="brand brand-footer" href="index.php"><span
                    class="brand-mark">V<span>·</span>F</span><small>AUTOMOTIVE</small></a>
            <p>Khám phá các dòng ô tô VinFast và gửi yêu cầu báo giá thuận tiện tại V-F.</p>
        </div>
        <div>
            <h3>Liên kết nhanh</h3><a href="index.php">Home</a><a href="products.php">Sản phẩm</a><a
                href="contact.php">Liên hệ</a><?php if (!signed_in()): ?><a href="auth.php">Đăng nhập/Đăng
                ký</a><?php else: ?><span>Tài khoản: <?= e($_SESSION['full_name']) ?></span><?php endif; ?>
        </div>
        <div>
            <h3>Liên hệ</h3>
            <p>Mễ Trị Hạ, Hà Nội</p><a href="tel:0369520006">0369520006</a><a
                href="mailto:vfmetri@gmail.com">vfmetri@gmail.com</a>
        </div>
    </div>
    <div class="container footer-bottom"><span>© <?= date('Y') ?> V-F. Website phục vụ mục đích học tập và đồ
            án.</span><span>Giá xe chỉ mang tính tham khảo.</span></div>
</footer>
<script src="js/main.js" defer></script>
</body>

</html>
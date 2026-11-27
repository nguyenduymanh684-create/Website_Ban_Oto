<?php
require_once __DIR__ . '/includes/functions.php';
try { $products = all_products(); } catch (Throwable $exception) { page_error('Vui lòng kiểm tra MySQL và import tệp database/vf_website.sql.'); }
$pageTitle = 'Sản phẩm | V-F'; $activePage = 'products';
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="page-intro">
        <div class="container"><span class="eyebrow">BỘ SƯU TẬP V-F</span>
            <h1>TẤT CẢ CÁC DÒNG XE V-F</h1>
            <p>Khám phá các mẫu xe VinFast trong bộ dữ liệu của đồ án.</p>
        </div>
    </section>
    <section class="container section">
        <p class="price-note">Giá xe chỉ mang tính tham khảo; một số mẫu đã ngừng kinh doanh.</p>
        <?php if ($products): ?><div class="product-grid">
            <?php foreach ($products as $product) require __DIR__ . '/includes/product-card.php'; ?></div><?php else: ?>
        <p>Chưa có sản phẩm.</p><?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/functions.php';
try {
    $product = find_product(product_id());
} catch (Throwable $exception) {
    page_error('Không thể tải thông tin xe. Vui lòng thử lại sau.');
}
$pageTitle = $product ? $product['name'] . ' | V-F' : 'Không tìm thấy sản phẩm | V-F';
$activePage = 'products';
if (!$product) http_response_code(404);
require __DIR__ . '/includes/header.php';
?>
<main class="container section">
    <nav class="breadcrumb" aria-label="Đường dẫn"><a href="index.php">Home</a><span>›</span><a href="products.php">Sản
            phẩm</a><span>›</span><span><?= e($product['name'] ?? 'Không tìm thấy') ?></span></nav>
    <?php if (!$product): ?><div class="empty-state">
        <h1>Không tìm thấy sản phẩm</h1>
        <p>Mã xe không hợp lệ hoặc sản phẩm không tồn tại.</p><a class="btn" href="products.php">Quay lại trang sản
            phẩm</a>
    </div><?php else: ?>
    <div class="detail-layout">
        <div class="detail-image"><img src="<?= e(image_path($product['image'])) ?>" alt="<?= e($product['name']) ?>">
        </div>
        <div class="detail-info"><span class="eyebrow">KHÁM PHÁ DÒNG XE</span>
            <h1><?= e($product['name']) ?></h1>
            <p class="detail-lead">Thiết kế cho những hành trình của bạn.</p>
            <div class="detail-specs">
                <div><span>Kiểu dáng</span><strong><?= e($product['body_type']) ?></strong></div>
                <div><span>Số chỗ ngồi</span><strong><?= (int) $product['seats'] ?> chỗ</strong></div>
            </div>
            <div class="detail-price"><span>Giá tham khảo</span><strong><?= price_vnd($product['price']) ?></strong>
            </div><a class="btn" href="<?= e(offer_url((int) $product['id'])) ?>">Nhận ưu đãi →</a>
            <p class="price-note">Giá chỉ phục vụ mục đích minh họa đồ án.</p>
        </div>
    </div>
    <section class="description"><span class="eyebrow">THÔNG TIN DÒNG XE</span>
        <h2>Giới thiệu sản phẩm</h2>
        <p><?= nl2br(e($product['description'])) ?></p>
    </section><?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
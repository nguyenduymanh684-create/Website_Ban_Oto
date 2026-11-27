<?php
require_once __DIR__ . '/includes/functions.php';
try {
  $total = (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
  $pageCount = max(1, (int) ceil($total / 9));
  $requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
  $page = $requestedPage === false || $requestedPage === null ? 1 : min($requestedPage, $pageCount);
  $query = db()->prepare('SELECT * FROM products ORDER BY id ASC LIMIT :limit OFFSET :offset');
  $query->bindValue(':limit', 9, PDO::PARAM_INT);
  $query->bindValue(':offset', ($page - 1) * 9, PDO::PARAM_INT);
  $query->execute();
  $products = $query->fetchAll();
} catch (Throwable $exception) {
  page_error('Vui lòng kiểm tra MySQL và import tệp database/vf_website.sql.');
}
$pageTitle = 'V-F | Khám phá các dòng xe VinFast';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="hero-slider" aria-label="Xe nổi bật" data-slider>
        <?php $slides = [
      ['VinFast VF 3', 'Dáng nhỏ, cá tính lớn', 1, 'images/banners/banner-1.jpg'],
      ['VinFast VF 6', 'Chuyển động cùng tương lai', 3, 'images/banners/banner-2.jpg'],
      ['VinFast VF 9', 'Rộng mở mọi hành trình', 6, 'images/banners/banner-3.jpg'],
    ];
    foreach ($slides as $i => $slide): ?>
        <article class="hero-slide hero-tone-<?= $i + 1 ?> <?= $i === 0 ? 'is-active' : '' ?>"
            aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>"><img src="<?= e(image_path($slide[3])) ?>"
                alt="<?= e($slide[0]) ?>" <?= $i > 0 ? 'loading="lazy"' : '' ?>>
            <div class="container hero-content"><span class="eyebrow">V-F AUTOMOTIVE · KHÁM PHÁ DÒNG XE</span>
                <h1><?= e($slide[0]) ?></h1>
                <p><?= e($slide[1]) ?></p><a class="btn btn-light" href="detail.php?id=<?= $slide[2] ?>">Khám phá ngay
                    <span aria-hidden="true">↗</span></a>
            </div>
        </article>
        <?php endforeach; ?>
        <button class="slide-arrow slide-prev" type="button" aria-label="Banner trước">‹</button><button
            class="slide-arrow slide-next" type="button" aria-label="Banner sau">›</button>
        <div class="slide-dots" aria-label="Chọn banner"><?php foreach ($slides as $i => $_): ?><button type="button"
                class="<?= $i === 0 ? 'is-active' : '' ?>" aria-label="Banner <?= $i + 1 ?>"
                aria-current="<?= $i === 0 ? 'true' : 'false' ?>"></button><?php endforeach; ?></div>
    </section>
    <section class="container section products-section">
        <div class="section-heading">
            <div><span class="eyebrow">BỘ SƯU TẬP XE VINFAST</span>
                <h2>KHÁM PHÁ CÁC DÒNG XE V-F</h2>
            </div><a class="text-link" href="products.php">Xem tất cả sản phẩm →</a>
        </div>
        <p class="price-note">Giá xe chỉ mang tính tham khảo cho đồ án, vui lòng liên hệ để biết thông tin thực tế.</p>
        <?php if ($products): ?><div class="product-grid">
            <?php foreach ($products as $product) require __DIR__ . '/includes/product-card.php'; ?></div><?php else: ?>
        <p>Chưa có sản phẩm.</p><?php endif; ?>
        <?php if ($pageCount > 1): ?><nav class="pagination" aria-label="Phân trang sản phẩm"><?php if ($page > 1): ?><a
                href="index.php?page=<?= $page - 1 ?>">← Trang
                trước</a><?php endif; ?><?php for ($n = 1; $n <= $pageCount; $n++): ?><a href="index.php?page=<?= $n ?>"
                class="<?= $n === $page ? 'current' : '' ?>"
                <?= $n === $page ? 'aria-current="page"' : '' ?>><?= $n ?></a><?php endfor; ?><?php if ($page < $pageCount): ?><a
                href="index.php?page=<?= $page + 1 ?>">Trang sau →</a><?php endif; ?></nav><?php endif; ?>
    </section>
    <section class="cta-band">
        <div class="container cta-inner">
            <div><span class="eyebrow">KẾT NỐI CÙNG V-F</span>
                <h2>Chọn chiếc xe phù hợp với bạn</h2>
                <p>Khám phá 14 dòng xe và gửi yêu cầu báo giá nhanh chóng.</p>
            </div><a class="btn btn-light" href="products.php">Xem các dòng xe →</a>
        </div>
    </section>
</main><?php require __DIR__ . '/includes/footer.php'; ?>
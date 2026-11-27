<?php /** @var array $product */ ?>
<article class="product-card">
    <a class="card-image" href="detail.php?id=<?= (int) $product['id'] ?>"><img
            src="<?= e(image_path($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy"></a>
    <div class="card-content">
        <span class="eyebrow">DÒNG XE V-F</span>
        <h3><a href="detail.php?id=<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a></h3>
        <p class="specs"><span><?= e($product['body_type']) ?></span><span><?= (int) $product['seats'] ?> chỗ</span></p>
        <p class="price"><?= price_vnd($product['price']) ?></p>
        <a class="btn btn-outline" href="<?= e(offer_url((int) $product['id'])) ?>">Nhận ưu đãi <span
                aria-hidden="true">↗</span></a>
    </div>
</article>
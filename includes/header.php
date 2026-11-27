<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'V-F | Khám phá các dòng xe';
$activePage = $activePage ?? '';
try { $menuProducts = all_products(); } catch (Throwable $exception) { $menuProducts = []; }
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Khám phá các dòng xe VinFast tại V-F và gửi yêu cầu báo giá.">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="index.php" aria-label="V-F, về trang chủ"><span
                    class="brand-mark">V<span>·</span>F</span><small>AUTOMOTIVE</small></a>
            <button class="menu-toggle" type="button" aria-label="Mở menu" aria-expanded="false"
                aria-controls="main-nav">☰</button>
            <nav class="main-nav" id="main-nav" aria-label="Điều hướng chính"><a
                    class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
                <div class="nav-products">
                    <div class="nav-products-head"><a class="nav-link <?= $activePage === 'products' ? 'active' : '' ?>"
                            href="products.php">Sản phẩm</a><button type="button" class="dropdown-toggle"
                            aria-expanded="false" aria-label="Mở danh sách xe">⌄</button></div>
                    <div class="mega-menu">
                        <div class="mega-head"><strong>Khám phá dòng xe</strong><a href="products.php">Xem tất cả →</a>
                        </div>
                        <div class="mega-grid">
                            <?php foreach ($menuProducts as $menuProduct): ?><a class="mega-item"
                                href="detail.php?id=<?= (int) $menuProduct['id'] ?>"><img
                                    src="<?= e(image_path($menuProduct['image'])) ?>" alt=""
                                    loading="lazy"><span><?= e($menuProduct['name']) ?></span></a><?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <a class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?>" href="contact.php">Liên hệ</a>
                <?php if (signed_in()): ?><div class="account-menu"><button class="nav-link account-toggle"
                        type="button" aria-expanded="false"><?= e($_SESSION['full_name']) ?> ⌄</button>
                    <div class="account-dropdown">
                        <form method="post" action="logout.php"><input type="hidden" name="csrf_token"
                                value="<?= e(csrf_token()) ?>"><button type="submit">Đăng xuất</button></form>
                    </div>
                </div><?php else: ?><a class="nav-link <?= $activePage === 'auth' ? 'active' : '' ?>"
                    href="auth.php">Đăng nhập/Đăng ký</a><?php endif; ?>
            </nav><a class="header-phone" href="tel:0369520006"><span aria-hidden="true">☎</span><span>0369 520
                    006</span></a>
        </div>
    </header>
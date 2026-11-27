<?php
require_once __DIR__ . '/includes/functions.php';
if (!signed_in()) { header('Location: auth.php'); exit; }
try { $product = find_product(product_id()); } catch (Throwable $exception) { page_error('Không thể tải thông tin xe. Vui lòng thử lại sau.'); }
$errors = [];
$values = ['full_name' => $_SESSION['full_name'] ?? '', 'phone' => ''];
if ($product) {
    try {
        $userQuery = db()->prepare('SELECT full_name, phone FROM users WHERE id = ?');
        $userQuery->execute([$_SESSION['user_id']]);
        $userData = $userQuery->fetch();
        if (!$userData) { $_SESSION = []; header('Location: auth.php'); exit; }
        $values = ['full_name' => $userData['full_name'], 'phone' => $userData['phone']];
    } catch (Throwable $exception) { page_error('Không thể tải thông tin tài khoản. Vui lòng thử lại sau.'); }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product) {
    $values = ['full_name' => post_string('full_name'), 'phone' => post_string('phone')];
    if (!valid_csrf()) $errors['general'] = 'Phiên gửi biểu mẫu không hợp lệ. Vui lòng tải lại trang.';
    if (!valid_name($values['full_name'])) $errors['full_name'] = 'Họ tên phải có 2–100 ký tự và chỉ gồm chữ cái.';
    if (!valid_phone($values['phone'])) $errors['phone'] = 'Số di động phải gồm 10 chữ số và bắt đầu bằng 03, 05, 07, 08 hoặc 09.';
    if (!$errors) {
        try {
            // Giá xe và ID tài khoản luôn lấy ở server, không lấy từ biểu mẫu.
            $insert = db()->prepare('INSERT INTO quote_requests (user_id, product_id, full_name, phone, price) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([$_SESSION['user_id'], $product['id'], $values['full_name'], $values['phone'], $product['price']]);
            $_SESSION['quote_success_product'] = (int) $product['id'];
            header('Location: offer.php?id=' . (int) $product['id'] . '&sent=1'); exit;
        } catch (Throwable $exception) { $errors['general'] = 'Không thể lưu yêu cầu lúc này. Vui lòng thử lại sau.'; }
    }
}
$success = $product && ($_GET['sent'] ?? '') === '1' && ($_SESSION['quote_success_product'] ?? null) === (int) $product['id'];
$pageTitle = 'Nhận ưu đãi | V-F'; $activePage = 'products';
if (!$product) http_response_code(404);
require __DIR__ . '/includes/header.php';
?>
<main class="container section">
    <nav class="breadcrumb" aria-label="Đường dẫn"><a href="index.php">Home</a><span>›</span><a href="products.php">Sản
            phẩm</a><span>›</span><span>Nhận ưu đãi</span></nav>
    <?php if (!$product): ?><div class="empty-state">
        <h1>Không tìm thấy sản phẩm</h1>
        <p>Mã xe không hợp lệ hoặc sản phẩm không tồn tại.</p><a class="btn" href="products.php">Quay lại trang sản
            phẩm</a>
    </div>
    <?php elseif ($success): ?><div class="success-state">
        <div class="success-check" aria-hidden="true">✓</div><span class="eyebrow">YÊU CẦU ĐÃ ĐƯỢC GHI NHẬN</span>
        <h1>Gửi yêu cầu báo giá thành công!</h1>
        <p>Chúng tôi sẽ liên hệ bạn trong thời gian sớm nhất.</p>
        <p>Dòng xe: <strong><?= e($product['name']) ?></strong></p><a class="btn" href="index.php">Quay lại trang chủ
            →</a>
    </div>
    <?php else: ?><div class="section-heading">
        <div><span class="eyebrow">ƯU ĐÃI DÀNH CHO BẠN</span>
            <h1>ĐĂNG KÝ NHẬN ƯU ĐÃI</h1>
        </div>
    </div>
    <div class="offer-layout">
        <article class="offer-car"><img src="<?= e(image_path($product['image'])) ?>" alt="<?= e($product['name']) ?>">
            <div><span class="eyebrow">DÒNG XE BẠN ĐÃ CHỌN</span>
                <h2><?= e($product['name']) ?></h2>
                <p><?= e($product['body_type']) ?> · <?= (int) $product['seats'] ?> chỗ</p>
                <strong><?= price_vnd($product['price']) ?></strong><small>Giá chỉ mang tính tham khảo.</small>
            </div>
        </article>
        <div class="offer-form">
            <h2>Yêu cầu báo giá</h2>
            <p>Để lại thông tin và chúng tôi sẽ liên hệ bạn.</p><?php if (isset($errors['general'])): ?><p
                class="form-alert" role="alert"><?= e($errors['general']) ?></p><?php endif; ?><form method="post"
                action="offer.php?id=<?= (int) $product['id'] ?>" data-validate="offer" novalidate><input type="hidden"
                    name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-field"><label for="full_name">Họ và tên</label><input id="full_name" name="full_name"
                        value="<?= e($values['full_name']) ?>" maxlength="100" autocomplete="name" required
                        class="<?= isset($errors['full_name']) ? 'invalid' : '' ?>"><small
                        class="field-error"><?= e($errors['full_name'] ?? '') ?></small></div>
                <div class="form-field"><label for="phone">Số điện thoại</label><input id="phone" name="phone"
                        type="tel" inputmode="numeric" value="<?= e($values['phone']) ?>" maxlength="10"
                        autocomplete="tel" required class="<?= isset($errors['phone']) ? 'invalid' : '' ?>"><small
                        class="field-error"><?= e($errors['phone'] ?? '') ?></small></div><button class="btn btn-block"
                    type="submit">Yêu cầu báo giá →</button>
            </form>
        </div>
    </div><?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/functions.php';
if (signed_in()) {
    header('Location: index.php');
    exit;
}
$mode = ($_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$errors = [];
$values = ['full_name' => '', 'phone' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = post_string('mode') === 'register' ? 'register' : 'login';
    foreach ($values as $field => $_) $values[$field] = post_string($field);
    $email = $values['email'];
    $password = post_string('password');
    if (!valid_csrf()) $errors['general'] = 'Phiên gửi biểu mẫu không hợp lệ. Vui lòng tải lại trang.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) $errors['email'] = 'Vui lòng nhập email hợp lệ.';
    if ($password === '') $errors['password'] = 'Vui lòng nhập mật khẩu.';
    if ($mode === 'register') {
        if (!valid_name($values['full_name'])) $errors['full_name'] = 'Họ tên phải có 2–100 ký tự và chỉ gồm chữ cái.';
        if (!valid_phone($values['phone'])) $errors['phone'] = 'Số di động phải gồm 10 chữ số và bắt đầu bằng 03, 05, 07, 08 hoặc 09.';
        if (strlen($password) < 8 || strlen($password) > 72 || !preg_match('/\p{L}/u', $password) || !preg_match('/[0-9]/', $password)) $errors['password'] = 'Mật khẩu cần 8–72 byte, có ít nhất một chữ cái và một chữ số.';
        if (post_string('confirm_password') !== $password || $password === '') $errors['confirm_password'] = 'Xác nhận mật khẩu chưa khớp.';
    }
    if (!$errors) {
        try {
            if ($mode === 'register') {
                $check = db()->prepare('SELECT email, phone FROM users WHERE email = ? OR phone = ?');
                $check->execute([$email, $values['phone']]);
                foreach ($check->fetchAll() as $user) {
                    if (strcasecmp($user['email'], $email) === 0) $errors['email'] = 'Email này đã được đăng ký.';
                    if ($user['phone'] === $values['phone']) $errors['phone'] = 'Số điện thoại này đã được đăng ký.';
                }
                if (!$errors) {
                    $insert = db()->prepare('INSERT INTO users (full_name, phone, email, password) VALUES (?, ?, ?, ?)');
                    $insert->execute([$values['full_name'], $values['phone'], $email, password_hash($password, PASSWORD_DEFAULT)]);
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) db()->lastInsertId();
                    $_SESSION['full_name'] = $values['full_name'];
                    $_SESSION['email'] = $email;
                    header('Location: index.php');
                    exit;
                }
            } else {
                $query = db()->prepare('SELECT id, full_name, email, password FROM users WHERE email = ? LIMIT 1');
                $query->execute([$email]);
                $user = $query->fetch();
                if (!$user || !password_verify($password, $user['password'])) {
                    $errors['general'] = 'Email hoặc mật khẩu không chính xác.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $user['id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['email'] = $user['email'];
                    header('Location: index.php');
                    exit;
                }
            }
        } catch (PDOException $exception) {
            if ($mode === 'register' && $exception->getCode() === '23000') {
                $errors['general'] = 'Email hoặc số điện thoại đã được đăng ký.';
            } else {
                $errors['general'] = 'Không thể xử lý lúc này. Vui lòng thử lại sau.';
            }
        }
    }
}
$pageTitle = ($mode === 'register' ? 'Đăng ký' : 'Đăng nhập') . ' | V-F';
$activePage = 'auth';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
    <div class="auth-art">
        <div><span class="eyebrow">V-F AUTOMOTIVE</span>
            <h1>Chào mừng đến với thế giới xe VinFast.</h1>
            <p>Đăng nhập để gửi yêu cầu báo giá cho dòng xe bạn yêu thích.</p>
        </div>
    </div>
    <div class="auth-panel">
        <div class="auth-box"><span class="eyebrow">TÀI KHOẢN V-F</span>
            <h1><?= $mode === 'register' ? 'Tạo tài khoản' : 'Chào mừng trở lại' ?></h1>
            <p><?= $mode === 'register' ? 'Điền thông tin để bắt đầu.' : 'Đăng nhập để tiếp tục hành trình.' ?></p>
            <div class="auth-tabs"><a class="<?= $mode === 'login' ? 'selected' : '' ?>" href="auth.php?mode=login">Đăng
                    nhập</a><a class="<?= $mode === 'register' ? 'selected' : '' ?>" href="auth.php?mode=register">Đăng
                    ký</a></div>
            <?php if (isset($errors['general'])): ?><p class="form-alert" role="alert"><?= e($errors['general']) ?></p>
            <?php endif; ?>
            <form method="post" action="auth.php?mode=<?= $mode ?>" data-validate="<?= $mode ?>" novalidate><input
                    type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="mode"
                    value="<?= $mode ?>">
                <?php if ($mode === 'register'): ?><div class="form-field"><label for="full_name">Họ và
                        tên</label><input id="full_name" name="full_name" value="<?= e($values['full_name']) ?>"
                        autocomplete="name" maxlength="100" required
                        class="<?= isset($errors['full_name']) ? 'invalid' : '' ?>"><small
                        class="field-error"><?= e($errors['full_name'] ?? '') ?></small></div>
                <div class="form-field"><label for="phone">Số điện thoại</label><input id="phone" name="phone"
                        type="tel" inputmode="numeric" value="<?= e($values['phone']) ?>" autocomplete="tel"
                        maxlength="10" required class="<?= isset($errors['phone']) ? 'invalid' : '' ?>"><small
                        class="field-error"><?= e($errors['phone'] ?? '') ?></small></div><?php endif; ?>
                <div class="form-field"><label for="email">Email</label><input id="email" name="email" type="email"
                        value="<?= e($values['email']) ?>" autocomplete="email" maxlength="255" required
                        class="<?= isset($errors['email']) ? 'invalid' : '' ?>"><small
                        class="field-error"><?= e($errors['email'] ?? '') ?></small></div>
                <div class="form-field"><label for="password">Mật khẩu</label>
                    <div class="password-wrap"><input id="password" name="password" type="password"
                            autocomplete="<?= $mode === 'register' ? 'new-password' : 'current-password' ?>" required
                            class="<?= isset($errors['password']) ? 'invalid' : '' ?>"><button type="button"
                            class="password-toggle" aria-label="Hiện mật khẩu">Hiện</button></div><small
                        class="field-error"><?= e($errors['password'] ?? '') ?></small>
                </div>
                <?php if ($mode === 'register'): ?><div class="form-field"><label for="confirm_password">Xác nhận mật
                        khẩu</label>
                    <div class="password-wrap"><input id="confirm_password" name="confirm_password" type="password"
                            autocomplete="new-password" required
                            class="<?= isset($errors['confirm_password']) ? 'invalid' : '' ?>"><button type="button"
                            class="password-toggle" aria-label="Hiện mật khẩu">Hiện</button></div><small
                        class="field-error"><?= e($errors['confirm_password'] ?? '') ?></small>
                </div><?php endif; ?>
                <button class="btn btn-block" type="submit"><?= $mode === 'register' ? 'Đăng ký' : 'Đăng nhập' ?>
                    →</button>
            </form>
            <p class="auth-switch"><?= $mode === 'register' ? 'Đã có tài khoản?' : 'Chưa có tài khoản?' ?> <a
                    href="auth.php?mode=<?= $mode === 'register' ? 'login' : 'register' ?>"><?= $mode === 'register' ? 'Đăng nhập' : 'Đăng ký ngay' ?></a>
            </p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
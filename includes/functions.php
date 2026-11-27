<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function price_vnd(string|int|float $price): string
{
    return number_format((float) $price, 0, ',', '.') . ' VNĐ';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function valid_csrf(): bool
{
    return isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        && hash_equals(csrf_token(), $_POST['csrf_token']);
}

function signed_in(): bool
{
    return isset($_SESSION['user_id']) && is_int($_SESSION['user_id']);
}

function offer_url(int $id): string
{
    return (signed_in() ? 'offer.php?id=' : 'auth.php') . (signed_in() ? $id : '');
}

function product_id(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false || $id === null ? null : $id;
}

function find_product(?int $id): ?array
{
    if ($id === null) return null;
    $query = db()->prepare('SELECT * FROM products WHERE id = ?');
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

function all_products(): array
{
    return db()->query('SELECT * FROM products ORDER BY id ASC')->fetchAll();
}

function valid_name(string $name): bool
{
    $length = mb_strlen($name, 'UTF-8');
    return $length >= 2 && $length <= 100 && (bool) preg_match('/^[\p{L}]+(?:[ \x{00A0}][\p{L}]+)*$/u', $name);
}

function valid_phone(string $phone): bool
{
    return (bool) preg_match('/^0[35789][0-9]{8}$/D', $phone);
}

function post_string(string $field): string
{
    return isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
}

function image_path(string $path): string
{
    // Ảnh dự phòng được dùng khi chưa bổ sung ảnh xe thật vào project.
    return is_file(dirname(__DIR__) . '/' . $path) ? $path : 'images/placeholder.svg';
}

function page_error(string $message): void
{
    http_response_code(503);
    $pageTitle = 'Tạm thời không thể tải dữ liệu';
    require __DIR__ . '/header.php';
    echo '<main class="container empty-state"><h1>Không thể tải dữ liệu</h1><p>' . e($message) . '</p><a class="btn" href="index.php">Về trang chủ</a></main>';
    require __DIR__ . '/footer.php';
    exit;
}

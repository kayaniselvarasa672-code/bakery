<?php
declare(strict_types=1);

function sanitize_text(string $value): string
{
    return trim(filter_var($value, FILTER_SANITIZE_SPECIAL_CHARS));
}

function sanitize_email(string $value): string
{
    return filter_var(trim($value), FILTER_SANITIZE_EMAIL);
}

function validate_email(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function json_response(array $payload, int $code = 200): void
{
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode($payload);
    exit;
}

function wants_json(): bool
{
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    return str_contains($accept, 'application/json');
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }
}

function prevent_duplicate_submission(string $hashKey): bool
{
    session_start();
    $currentHash = hash('sha256', $hashKey);
    if (!empty($_SESSION['last_submission_hash']) && $_SESSION['last_submission_hash'] === $currentHash) {
        return false;
    }
    $_SESSION['last_submission_hash'] = $currentHash;
    return true;
}

function render_feedback_page(string $title, string $message, bool $success = true, string $returnPath = '../public/order.html'): void
{
    header('Content-Type: text/html; charset=utf-8');
    $statusClass = $success ? 'success' : 'error';
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{$title}</title>
  <style>
    body {font-family: Arial, sans-serif; background-color: #f2e9e4; color: #2c1b17; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0;}
    .card {background:#fff; border-radius:16px; padding:2rem; max-width:480px; box-shadow:0 20px 40px rgba(0,0,0,0.1);}
    .card h1 {margin-top:0; color:#4a2c2a;}
    .card p {line-height:1.5;}
    .card a {display:inline-block; margin-top:1.5rem; color:#fff; background:#4a2c2a; padding:0.75rem 1.5rem; border-radius:999px; text-decoration:none;}
    .card.error a {background:#a33a3a;}
  </style>
</head>
<body>
  <div class="card {$statusClass}">
    <h1>{$title}</h1>
    <p>{$message}</p>
    <a href="{$returnPath}">Go back</a>
  </div>
</body>
</html>
HTML;
    exit;
}

function render_receipt_page(string $message, array $data): void
{
    header('Content-Type: text/html; charset=utf-8');
    $orderId = htmlspecialchars((string) ($data['order_id'] ?? ''), ENT_QUOTES, 'UTF-8');
    $customer = htmlspecialchars((string) ($data['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars((string) ($data['email'] ?? ''), ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars((string) ($data['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
    $address = htmlspecialchars((string) ($data['address'] ?? 'Pickup at bakery'), ENT_QUOTES, 'UTF-8');
    $pickupTime = htmlspecialchars((string) ($data['pickup_time'] ?? ''), ENT_QUOTES, 'UTF-8');
    $total = number_format((float) ($data['total'] ?? 0), 2);
    $items = $data['items'] ?? [];
    $itemsRows = '';
    foreach ($items as $item) {
        $itemName = htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8');
        $qty = (int) $item['quantity'];
        $linePrice = number_format((float) $item['price'], 2);
        $lineTotal = number_format((float) $item['line_total'], 2);
        $itemsRows .= "<tr><td>{$itemName}</td><td>{$qty}</td><td>\${$linePrice}</td><td>\${$lineTotal}</td></tr>";
    }
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Baker Best Receipt</title>
  <style>
    body {font-family: 'Source Sans 3', Arial, sans-serif; background:#f2e9e4; color:#2c1b17; margin:0; padding:2rem;}
    .receipt {max-width:640px; margin:0 auto; background:#fff; border-radius:18px; padding:2rem; box-shadow:0 25px 45px rgba(0,0,0,0.08);}
    h1 {margin-top:0; color:#4a2c2a;}
    table {width:100%; border-collapse:collapse; margin-top:1rem;}
    th, td {text-align:left; padding:0.5rem 0; border-bottom:1px solid #eee;}
    tfoot td {font-weight:700;}
    .meta {display:grid; gap:0.35rem; margin-top:1rem;}
    .actions {margin-top:1.5rem; display:flex; gap:1rem;}
    button, a {padding:0.75rem 1.5rem; border-radius:999px; border:none; cursor:pointer; font-weight:600; text-decoration:none; text-align:center;}
    .btn-print {background:#4a2c2a; color:#fff;}
    .btn-back {border:2px solid #4a2c2a; color:#4a2c2a; background:transparent;}
  </style>
</head>
<body>
  <div class="receipt">
    <h1>Order #{$orderId}</h1>
    <p>{$message}</p>
    <div class="meta">
      <strong>Customer:</strong> {$customer}
      <strong>Email:</strong> {$email}
      <strong>Phone:</strong> {$phone}
      <strong>Delivery / Pickup:</strong> {$address}
      <strong>Time window:</strong> {$pickupTime}
    </div>
    <table aria-label="Order items">
      <thead>
        <tr><th>Item</th><th>Qty</th><th>Price</th><th>Line total</th></tr>
      </thead>
      <tbody>
        {$itemsRows}
      </tbody>
      <tfoot>
        <tr><td colspan="3">Total</td><td>\${$total}</td></tr>
      </tfoot>
    </table>
    <div class="actions">
      <button class="btn-print" onclick="window.print()">Print receipt</button>
      <a class="btn-back" href="../public/index.html">Back to home</a>
    </div>
  </div>
</body>
</html>
HTML;
    exit;
}


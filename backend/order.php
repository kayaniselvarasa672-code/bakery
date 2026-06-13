<?php
declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/mailer.php';

require_post();

$config = $GLOBALS['config'];

$priceList = [
    'sourdough' => ['label' => 'Wildflower sourdough', 'price' => 8.50],
    'croissant' => ['label' => 'Butter croissant', 'price' => 4.25],
    'galette'   => ['label' => 'Seasonal galette', 'price' => 6.00],
    'cake'      => ['label' => 'Latte layer cake', 'price' => 42.00],
];

$customerName = sanitize_text($_POST['customer_name'] ?? '');
$email = sanitize_email($_POST['email'] ?? '');
$phone = sanitize_text($_POST['phone'] ?? '');
$address = sanitize_text($_POST['address'] ?? '');
$pickupTime = sanitize_text($_POST['pickup_time'] ?? 'any');
$isPickup = isset($_POST['pickup']) ? 1 : 0;
$specialNotes = sanitize_text($_POST['special_notes'] ?? '');

$itemsInput = $_POST['items'] ?? [];
$orderItems = [];
$orderTotal = 0.0;

foreach ($itemsInput as $key => $rawQuantity) {
    if (!isset($priceList[$key])) {
        continue;
    }
    $quantity = max(0, (int) $rawQuantity);
    if ($quantity === 0) {
        continue;
    }
    $linePrice = $priceList[$key]['price'];
    $lineTotal = $linePrice * $quantity;
    $orderTotal += $lineTotal;
    $orderItems[] = [
        'sku' => $key,
        'name' => $priceList[$key]['label'],
        'quantity' => $quantity,
        'price' => $linePrice,
        'line_total' => $lineTotal
    ];
}

$errors = [];

if ($customerName === '') {
    $errors[] = 'Full name is required.';
}
if ($email === '' || !validate_email($email)) {
    $errors[] = 'Valid email is required.';
}
if ($phone === '') {
    $errors[] = 'Phone number is required.';
}
if (empty($orderItems)) {
    $errors[] = 'Please select at least one item.';
}

if (!empty($errors)) {
    handle_order_response(false, implode(' ', $errors));
}

$hashSource = $customerName . $email . json_encode($orderItems, JSON_THROW_ON_ERROR) . $specialNotes;
if (!prevent_duplicate_submission($hashSource)) {
    handle_order_response(false, 'This order looks like a duplicate. Please wait a moment before resubmitting.');
}

$conn = get_db();

$orderJson = json_encode($orderItems, JSON_THROW_ON_ERROR);
$status = 'pending';
$stmt = $conn->prepare('INSERT INTO orders (customer_name, email, phone, address, pickup, pickup_time, order_items, special_notes, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

if (!$stmt) {
    handle_order_response(false, 'Unexpected error preparing your order.');
}

$stmt->bind_param(
    'ssssisssds',
    $customerName,
    $email,
    $phone,
    $address,
    $isPickup,
    $pickupTime,
    $orderJson,
    $specialNotes,
    $orderTotal,
    $status
);

if (!$stmt->execute()) {
    handle_order_response(false, 'Failed to save your order. Please try again.');
}

$orderId = $stmt->insert_id;
$stmt->close();

$lines = ["New order #{$orderId}"];
$lines[] = "Customer: {$customerName}";
$lines[] = "Email: {$email}";
$lines[] = "Phone: {$phone}";
$lines[] = $isPickup ? 'Pickup order' : "Delivery address: {$address}";
$lines[] = "Time window: {$pickupTime}";
$lines[] = "Special notes: {$specialNotes}";
$lines[] = "Items:";
foreach ($orderItems as $item) {
    $lines[] = "- {$item['name']} x {$item['quantity']} = $" . number_format($item['line_total'], 2);
}
$lines[] = 'Total: $' . number_format($orderTotal, 2);

send_notification_email(
    $config,
    'New order received',
    implode(PHP_EOL, $lines)
);

handle_order_response(true, 'Thank you! Your order is on its way to our bakers.', [
    'order_id' => $orderId,
    'total' => $orderTotal,
    'customer_name' => $customerName,
    'email' => $email,
    'phone' => $phone,
    'address' => $isPickup ? 'Pickup at bakery' : $address,
    'pickup_time' => $pickupTime,
    'items' => $orderItems
]);

function handle_order_response(bool $success, string $message, array $data = []): void
{
    if (wants_json()) {
        $status = $success ? 200 : 422;
        json_response(['success' => $success, 'message' => $message, 'data' => $data], $status);
    }

    if ($success) {
        render_receipt_page($message, $data);
    } else {
        $title = 'Order issue';
        render_feedback_page($title, $message, $success);
    }
}


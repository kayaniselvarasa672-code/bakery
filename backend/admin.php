<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/db.php';

$config = $GLOBALS['config'];
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$error = '';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (!$isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (
        hash_equals($config['root']['username'], $username) &&
        hash_equals($config['123']['password'], $password)
    ) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    }
    $error = 'Invalid credentials.';
}

if (!$isLoggedIn) {
    render_login($error);
    exit;
}

$conn = get_db();

$orders = $conn->query('SELECT id, customer_name, email, phone, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 10');
$messages = $conn->query('SELECT id, name, email, message, created_at FROM contact_messages ORDER BY created_at DESC LIMIT 10');

render_dashboard($orders, $messages);

function render_login(string $error): void
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Baker Best Admin Login</title>
        <style>
            body {font-family: Arial, sans-serif; background:#f2e9e4; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0;}
            form {background:#fff; padding:2rem; border-radius:12px; width:320px; box-shadow:0 15px 35px rgba(0,0,0,0.1);}
            label {display:block; margin-bottom:0.5rem; font-weight:600;}
            input {width:100%; padding:0.75rem; margin-bottom:1rem; border-radius:8px; border:1px solid #ccc;}
            button {width:100%; padding:0.9rem; border:none; border-radius:999px; background:#4a2c2a; color:#fff; font-weight:600;}
            .error {color:#a33a3a; margin-bottom:1rem;}
        </style>
    </head>
    <body>
        <form method="POST">
            <h1>Admin Access</h1>
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Sign in</button>
        </form>
    </body>
    </html>
    <?php
}

function render_dashboard(mysqli_result $orders = null, mysqli_result $messages = null): void
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Baker Best Admin</title>
        <style>
            body {font-family: 'Source Sans 3', Arial, sans-serif; margin:0; background:#f8f4f0; color:#2c1b17;}
            header {background:#4a2c2a; color:#fff; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center;}
            main {padding:2rem;}
            h2 {margin-top:2rem;}
            table {width:100%; border-collapse:collapse; margin-top:1rem; background:#fff; border-radius:12px; overflow:hidden;}
            th, td {padding:0.75rem 1rem; border-bottom:1px solid #eee; text-align:left;}
            tr:last-child td {border-bottom:none;}
            a.logout {color:#fff; text-decoration:none; font-weight:600;}
            .empty {padding:1rem; background:#fff; border-radius:12px;}
        </style>
    </head>
    <body>
        <header>
            <h1>Baker Best Admin</h1>
            <a class="logout" href="?logout=1">Log out</a>
        </header>
        <main>
            <section>
                <h2>Recent Orders</h2>
                <?php if ($orders && $orders->num_rows > 0): ?>
                    <table aria-label="Latest orders">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Received</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int) $order['id']; ?></td>
                                <td><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($order['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>$<?= number_format((float) $order['total'], 2); ?></td>
                                <td><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($order['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="empty">No orders yet.</p>
                <?php endif; ?>
            </section>

            <section>
                <h2>Recent Messages</h2>
                <?php if ($messages && $messages->num_rows > 0): ?>
                    <table aria-label="Latest contact messages">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Received</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($message = $messages->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int) $message['id']; ?></td>
                                <td><?= htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= nl2br(htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8')); ?></td>
                                <td><?= htmlspecialchars($message['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="empty">No messages yet.</p>
                <?php endif; ?>
            </section>
        </main>
    </body>
    </html>
    <?php
}


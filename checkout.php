<?php
require_once 'config/db.php';
$basePath = "";
$pageTitle = "Checkout";

// Must be logged in to checkout
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    if ($fullName === '' || $address === '' || $phone === '') {
        $error = "Please fill all delivery details.";
    } else {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO orders (user_id, full_name, address, phone, total) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isssd", $_SESSION['user_id'], $fullName, $address, $phone, $total);
            $stmt->execute();
            $orderId = $conn->insert_id;

            $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart as $productId => $item) {
                $itemStmt->bind_param("iisid", $orderId, $productId, $item['name'], $item['qty'], $item['price']);
                $itemStmt->execute();

                // reduce stock
                $conn->query("UPDATE products SET stock = stock - {$item['qty']} WHERE id = {$productId} AND stock >= {$item['qty']}");
            }

            $conn->commit();
            unset($_SESSION['cart']);
            header("Location: order_success.php?order_id=" . $orderId);
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Something went wrong placing your order. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<div class="form-page">
    <h1>Checkout</h1>
    <p class="sub">Total payable: <strong>₹<?php echo number_format($total, 2); ?></strong> (Cash on Delivery)</p>

    <?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="POST">
        <div class="field">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required>
        </div>
        <div class="field">
            <label>Delivery Address</label>
            <textarea name="address" required></textarea>
        </div>
        <div class="field">
            <label>Phone Number</label>
            <input type="text" name="phone" required>
        </div>
        <button type="submit" class="btn">Place Order</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>

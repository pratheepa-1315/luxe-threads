<?php
require_once 'config/db.php';
$basePath = "";

// Remove item
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = max(1, (int)$qty);
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

$pageTitle = "Your Bag";
$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

include 'includes/header.php';
?>

<div class="container">
    <div class="section-title">
        <h2>Your Bag</h2>
    </div>

    <?php if (empty($cart)): ?>
        <div class="empty-state">
            <h2>Your bag is empty</h2>
            <p>Looks like you haven't added anything yet.</p>
            <a href="index.php" class="btn" style="margin-top:20px;">Continue Shopping</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <table class="cart-table">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
                <?php foreach ($cart as $id => $item): ?>
                    <tr>
                        <td>
                            <div class="cart-item-info">
                                <div class="mini-thumb">
                                    <?php if (file_exists('images/' . $item['image'])): ?>
                                        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" style="width:100%;height:100%;object-fit:cover;">
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    <?php endif; ?>
                                </div>
                                <span><?php echo htmlspecialchars($item['name']); ?></span>
                            </div>
                        </td>
                        <td>₹<?php echo number_format($item['price'], 2); ?></td>
                        <td><input type="number" class="qty-input" name="qty[<?php echo $id; ?>]" value="<?php echo $item['qty']; ?>" min="1"></td>
                        <td>₹<?php echo number_format($item['price'] * $item['qty'], 2); ?></td>
                        <td><a href="cart.php?remove=<?php echo $id; ?>" class="remove-link">Remove</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <button type="submit" name="update" class="btn btn-outline btn-small">Update Bag</button>
        </form>

        <div class="cart-summary">
            <div class="row"><span>Subtotal</span><span>₹<?php echo number_format($total, 2); ?></span></div>
            <div class="row"><span>Shipping</span><span>Free</span></div>
            <div class="row total"><span>Total</span><span>₹<?php echo number_format($total, 2); ?></span></div>
            <a href="checkout.php" class="btn" style="width:100%;text-align:center;display:block;margin-top:20px;">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

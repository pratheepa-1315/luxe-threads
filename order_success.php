<?php
require_once 'config/db.php';
$basePath = "";
$pageTitle = "Order Confirmed";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

include 'includes/header.php';
?>

<div class="container">
    <div class="empty-state">
        <h2>Thank you! Your order has been placed.</h2>
        <p>Order Reference: <strong>#LT<?php echo str_pad($orderId, 5, '0', STR_PAD_LEFT); ?></strong></p>
        <p>We'll deliver your pieces soon. Pay by cash on delivery.</p>
        <a href="index.php" class="btn" style="margin-top:20px;">Continue Shopping</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

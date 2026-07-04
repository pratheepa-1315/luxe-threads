<?php
require_once 'config/db.php';
$basePath = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: index.php");
    exit;
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, (int)$_POST['quantity']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'qty' => $qty
        ];
    }
    header("Location: cart.php");
    exit;
}

$pageTitle = $product['name'];
include 'includes/header.php';
?>

<div class="container">
    <div class="product-detail">
        <div class="thumb-large">
            <?php if (file_exists('images/' . $product['image'])): ?>
                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
                <div class="placeholder-art"><?php echo htmlspecialchars($product['name']); ?></div>
            <?php endif; ?>
        </div>
        <div>
            <div class="cat"><?php echo htmlspecialchars($product['category']); ?></div>
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="price">₹<?php echo number_format($product['price'], 2); ?></div>
            <p class="desc"><?php echo htmlspecialchars($product['description']); ?></p>

            <?php if ($product['stock'] > 0): ?>
                <form method="POST">
                    <div class="qty-row">
                        <label for="quantity" style="font-size:12px;text-transform:uppercase;letter-spacing:.06em;">Qty</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    </div>
                    <button type="submit" class="btn">Add to Bag</button>
                </form>
                <div class="stock-note"><?php echo $product['stock']; ?> in stock</div>
            <?php else: ?>
                <p class="alert">Currently out of stock</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

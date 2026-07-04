<?php
require_once 'config/db.php';
$pageTitle = "Shop";
$basePath = "";

$category = isset($_GET['category']) ? $_GET['category'] : 'All';

if ($category !== 'All') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
}

$catResult = $conn->query("SELECT DISTINCT category FROM products");
$categories = [];
while ($row = $catResult->fetch_assoc()) {
    $categories[] = $row['category'];
}

include 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="eyebrow">New Season Arrivals</div>
        <h1>Wardrobe staples, tailored for the way you actually live.</h1>
        <p>Considered pieces in natural fabrics — cut for comfort, styled for everywhere you're headed next.</p>
        <a href="#products" class="btn">Shop the Edit</a>
    </div>
</section>

<div class="container" id="products">
    <div class="section-title">
        <h2><?php echo $category === 'All' ? 'All Products' : htmlspecialchars($category); ?></h2>
        <div class="filter-tags">
            <a href="index.php" class="<?php echo $category === 'All' ? 'active' : ''; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?category=<?php echo urlencode($cat); ?>" class="<?php echo $category === $cat ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="product-grid">
        <?php if ($result->num_rows === 0): ?>
            <p>No products found in this category.</p>
        <?php endif; ?>
        <?php $i = 1; while ($product = $result->fetch_assoc()): ?>
            <a href="product.php?id=<?php echo $product['id']; ?>" class="product-card">
                <div class="thumb">
                    <span class="look-tag">Look <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></span>
                    <?php if (file_exists('images/' . $product['image'])): ?>
                        <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                        <div class="placeholder-art"><?php echo htmlspecialchars($product['name']); ?></div>
                    <?php endif; ?>
                </div>
                <div class="cat"><?php echo htmlspecialchars($product['category']); ?></div>
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <div class="price">₹<?php echo number_format($product['price'], 2); ?></div>
            </a>
        <?php $i++; endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

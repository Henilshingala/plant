<?php
require_once 'includes/header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: products.php");
    exit();
}

// Get product details
$query = "SELECT p.*, c.name as category_name
          FROM products p
          LEFT JOIN categories c ON p.category_id = c.id
          WHERE p.id = $product_id";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    header("Location: products.php");
    exit();
}

$product = $result->fetch_assoc();

// Get related products (products from the same category)
$related_query = "SELECT * FROM products
                WHERE category_id = {$product['category_id']}
                AND id != $product_id
                AND stock > 0
                LIMIT 4";
$related_result = $conn->query($related_query);

$related_products = [];
if ($related_result) {
    while ($related = $related_result->fetch_assoc()) {
        $related_products[] = $related;
    }
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }

    $quantity = (int)$_POST['quantity'];
    if ($quantity > 0 && $quantity <= $product['stock']) {
        $user_id = $_SESSION['user_id'];

        // Check if product already in cart
        $check_query = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
        $check_result = $conn->query($check_query);

        if ($check_result->num_rows > 0) {
            $cart_item = $check_result->fetch_assoc();
            $new_quantity = $cart_item['quantity'] + $quantity;

            if ($new_quantity <= $product['stock']) {
                $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = {$cart_item['id']}";
                $conn->query($update_query);
            }
        } else {
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
            $conn->query($insert_query);
        }

        header("Location: cart.php");
        exit();
    }
}
?>

<section class="page-header animate-in mb-4">
    <span class="eyebrow pill"><i class="fas fa-leaf"></i> <?php echo htmlspecialchars($product['category_name'] ?? 'Product'); ?></span>
    <h1 class="mt-3"><?php echo htmlspecialchars($product['name']); ?></h1>
    <p>₹<?php echo number_format($product['price'], 2); ?></p>
</section>

<div class="container my-4">
    <div class="row g-4 align-items-start">
        <!-- Product Image -->
        <div class="col-md-5 reveal reveal--left">
            <div class="product-image-container glass p-3 reveal--scale is-visible" style="border-radius:var(--ps-radius);">
                <img src="<?php echo htmlspecialchars(product_image($product['name'], null, $product['image'] ?? ''), ENT_QUOTES); ?>" decoding="async"
                     alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>"
                     class="img-fluid product-detail-image" style="border-radius:var(--ps-radius-sm);width:100%;">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-7 reveal reveal--right">
            <div class="card form-card p-4">
                <h1 class="mb-2"><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="text-success h3 mb-3">₹<?php echo number_format($product['price'], 2); ?></p>
                <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

                <?php if ($product['stock'] > 0): ?>
                    <form action="add_to_cart.php" method="POST" class="mb-4">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                        <div class="mb-3">
                            <label for="quantity" class="form-label fw-semibold">Quantity:</label>
                            <input type="number" class="form-control rounded-pill" id="quantity" name="quantity" value="1" min="1" max="<?php echo (int)$product['stock']; ?>" style="width:110px;">
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-success btn-lg rounded-pill"><i class="fas fa-cart-plus me-1"></i> Add to Cart</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning rounded-3">This product is currently out of stock.</div>
                <?php endif; ?>

                <div class="product-details mt-4 pt-3 border-top">
                    <h4 class="h5"><i class="fas fa-info-circle me-1"></i> Product Details</h4>
                    <ul class="list-unstyled mb-0">
                        <li><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name'] ?? ''); ?></li>
                        <li><strong>Stock:</strong> <?php echo (int)$product['stock']; ?> available</li>
                        <?php if (isset($product['care_level']) && !empty($product['care_level'])): ?>
                            <li><strong>Care Level:</strong> <?php echo htmlspecialchars($product['care_level']); ?></li>
                        <?php endif; ?>
                        <?php if (isset($product['light_requirements']) && !empty($product['light_requirements'])): ?>
                            <li><strong>Light Requirements:</strong> <?php echo htmlspecialchars($product['light_requirements']); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="related-products mt-5">
        <div class="section-head">
            <span class="eyebrow pill pill--soft"><i class="fas fa-th-large"></i> More like this</span>
            <h2 class="section-title">Related Products</h2>
        </div>
        <div class="row g-4">
            <?php $j = 0; foreach ($related_products as $related): $j++; ?>
                <?php if ($related['id'] != $product['id']): ?>
                <div class="col-md-3 col-sm-6 reveal reveal--scale reveal--delay-<?php echo min(3, $j); ?>">
                    <div class="card product-card h-100">
                        <img src="<?php echo htmlspecialchars(product_image($related['name'], null, $related['image'] ?? ''), ENT_QUOTES); ?>" decoding="async"
                             class="card-img-top"
                             alt="<?php echo htmlspecialchars($related['name'], ENT_QUOTES); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($related['name']); ?></h5>
                            <p class="card-text text-success price">₹<?php echo number_format($related['price'], 2); ?></p>
                            <a href="product.php?id=<?php echo (int)$related['id']; ?>"
                               class="btn btn-outline-success rounded-pill w-100">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

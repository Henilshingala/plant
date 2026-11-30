<?php
require_once 'includes/header.php';

// Get category filter
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Build query
$query = "SELECT p.*, c.name as category_name
          FROM products p
          LEFT JOIN categories c ON p.category_id = c.id
          WHERE p.stock > 0";

if ($category_id > 0) {
    $query .= " AND p.category_id = $category_id";
}

$query .= " ORDER BY p.created_at DESC";
$result = $conn->query($query);

// Get categories for filter
$categories_query = "SELECT * FROM categories ORDER BY id";
$categories_result = $conn->query($categories_query);

// total count for header
$total = $result ? $result->num_rows : 0;
$activeCategoryName = 'All Categories';
if ($category_id > 0) {
    $cn = $conn->query("SELECT name FROM categories WHERE id = " . (int)$category_id);
    if ($cn && $cn->num_rows > 0) { $activeCategoryName = $cn->fetch_assoc()['name']; }
}
?>

<!-- Page Header -->
<section class="page-header animate-in">
    <span class="eyebrow pill"><i class="fas fa-store"></i> Shop</span>
    <h1 class="mt-3"><?php echo htmlspecialchars($activeCategoryName); ?></h1>
    <p><?php echo (int)$total; ?> product<?php echo $total === 1 ? '' : 's'; ?> available</p>
</section>

<!-- Filter Section -->
<div class="row mb-4 g-3 align-items-center reveal">
    <div class="col-md-5 col-lg-4">
        <div class="glass p-3">
            <form method="GET" class="d-flex align-items-center gap-2">
                <label class="form-label mb-0 text-nowrap small fw-semibold">Category</label>
                <select name="category" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php $categories_result->data_seek(0); while($category = $categories_result->fetch_assoc()): ?>
                        <option value="<?php echo (int)$category['id']; ?>" <?php echo $category_id == $category['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>
        </div>
    </div>
</div>

<!-- Products Grid -->
<div class="row g-4">
    <?php if ($total > 0): ?>
        <?php $i = 0; $result->data_seek(0); while($product = $result->fetch_assoc()): $i++; ?>
            <div class="col-md-3 col-sm-6 reveal reveal--scale reveal--delay-<?php echo min(3, ($i % 3) + 1); ?>">
                <div class="card product-card h-100">
                    <img src="<?php echo htmlspecialchars(product_image($product['name'], null, $product['image'] ?? ''), ENT_QUOTES); ?>" decoding="async"
                         class="card-img-top product-image"
                         alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text text-muted mb-1"><?php echo htmlspecialchars($product['category_name'] ?? ''); ?></p>
                        <p class="card-text price mb-1">₹<?php echo number_format($product['price'], 2); ?></p>
                        <p class="card-text mb-3"><small class="text-muted">Stock: <?php echo (int)$product['stock']; ?></small></p>
                        <a href="product.php?id=<?php echo (int)$product['id']; ?>"
                           class="btn btn-success rounded-pill mt-auto w-100">View Details</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info rounded-3">
                No products found in this category.
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

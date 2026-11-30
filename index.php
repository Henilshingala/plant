<?php
require_once 'includes/header.php';

// Get one product from each category, using date to rotate products
$current_day = date('z'); // Day of the year (0-365)

$query = "SELECT p.*, c.name as category_name,
          ROW_NUMBER() OVER (PARTITION BY c.id ORDER BY p.id) as product_num,
          COUNT(*) OVER (PARTITION BY c.id) as total_products
          FROM products p
          JOIN categories c ON p.category_id = c.id
          WHERE p.stock > 0";

$result = $conn->query($query);
$featured_products = [];

while ($row = $result->fetch_assoc()) {
    $category_id = $row['category_id'];
    $total_products = $row['total_products'];

    // Use current day to rotate products, wrapping around if needed
    $featured_product_num = ($current_day % $total_products) + 1;

    if ($row['product_num'] == $featured_product_num) {
        $featured_products[] = $row;
    }
}

// All products for the scrolling marquee
$marquee_products = [];
$mq = $conn->query("SELECT * FROM products ORDER BY id");
if ($mq) { while ($r = $mq->fetch_assoc()) { $marquee_products[] = $r; } }

// All categories
$categories = [];
$cq = $conn->query("SELECT * FROM categories ORDER BY id");
if ($cq) { while ($r = $cq->fetch_assoc()) { $categories[] = $r; } }
?>

<!-- ===================== HERO ===================== -->
<section class="hero hero-modern position-relative mb-5">
    <!-- animated shapes -->
    <div class="hero-shapes" aria-hidden="true">
        <span class="shape shape--blob shape--1"></span>
        <span class="shape shape--blob shape--2"></span>
        <span class="shape shape--ring shape--3"></span>
        <span class="shape shape--dot shape--4"></span>
        <span class="shape shape--square shape--5"></span>
        <span class="shape shape--pill shape--6"></span>
    </div>
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>

    <div class="container position-relative py-5" style="z-index:2;">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-7">
                <span class="eyebrow pill"><i class="fas fa-leaf"></i> Plant Shop</span>
                <h1 class="display-4 fw-bold text-white mt-3 mb-3">Welcome to Plant Shop</h1>
                <p class="lead text-white-50 mb-4">Discover a modern collection of <strong class="text-white">7 categories &amp; 70 hand-picked plants</strong> for your home and garden — healthy, real, and ready to ship.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="products.php" class="btn btn-success btn-lg rounded-pill px-4"><i class="fas fa-store me-1"></i> Browse All Products</a>
                    <a href="#categories" class="btn btn-outline-light btn-lg rounded-pill px-4"><i class="fas fa-th-large me-1"></i> Browse Categories</a>
                </div>
                <div class="hero-stats d-flex gap-4 mt-4 flex-wrap">
                    <div class="stat"><span class="stat__num">7</span><span class="stat__label">Categories</span></div>
                    <div class="stat"><span class="stat__num">70</span><span class="stat__label">Products</span></div>
                    <div class="stat"><span class="stat__num">100%</span><span class="stat__label">Real Photos</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== MARQUEE TICKER ===================== -->
<div class="marquee marquee--ticker" aria-label="Store highlights">
    <div class="marquee__track">
        <?php $ticker = ['🌿 7 Categories','🌱 70 Real Plants','📦 Free &amp; Safe Shipping','✅ Real Photos','💚 Healthy Specimens','🚚 Fast Delivery','🌸 Indoor · Outdoor · Succulents · Flowering · Cacti · Herbs · Bonsai','⭐ Professional Care Guides']; ?>
        <?php for ($copy = 0; $copy < 2; $copy++): ?>
            <?php foreach ($ticker as $t): ?><span class="marquee__item"><?php echo $t; ?></span><?php endforeach; ?>
        <?php endfor; ?>
    </div>
</div>

<!-- ===================== FEATURED ===================== -->
<section class="container my-5">
    <div class="section-head">
        <span class="eyebrow pill pill--soft"><i class="fas fa-star"></i> Featured</span>
        <h2 class="section-title">Today's Featured Plants</h2>
        <p class="section-sub">Rotating daily across every category.</p>
    </div>
    <div class="row g-4">
        <?php foreach ($featured_products as $product): ?>
            <div class="col-md-4">
                <div class="card product-card h-100">
                    <div class="badge bg-success position-absolute top-0 end-0 m-2 rounded-pill px-3 py-2 shadow-sm">Featured</div>
                    <img src="<?php echo htmlspecialchars(product_image($product['name'], null, $product['image'] ?? ''), ENT_QUOTES); ?>" decoding="async"
                         class="card-img-top product-image"
                         alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text text-muted mb-1"><?php echo htmlspecialchars($product['category_name']); ?></p>
                        <p class="card-text price mb-1">₹<?php echo number_format($product['price'], 2); ?></p>
                        <p class="card-text mb-3"><small class="text-muted">Stock: <?php echo (int)$product['stock']; ?></small></p>
                        <a href="product.php?id=<?php echo (int)$product['id']; ?>" class="btn btn-success rounded-pill w-100">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ===================== PRODUCT MARQUEE ===================== -->
<?php if (!empty($marquee_products)): ?>
<section class="marquee marquee--products my-5" aria-label="Scrolling products">
    <div class="marquee__track">
        <?php for ($copy = 0; $copy < 2; $copy++): ?>
            <?php foreach ($marquee_products as $p): ?>
                <a class="marquee__card" href="product.php?id=<?php echo (int)$p['id']; ?>" <?php echo $copy === 1 ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
                    <img src="<?php echo htmlspecialchars(product_image($p['name'], null, $p['image'] ?? ''), ENT_QUOTES); ?>" decoding="async" alt="<?php echo htmlspecialchars($p['name'], ENT_QUOTES); ?>">
                    <span class="marquee__name"><?php echo htmlspecialchars($p['name']); ?></span>
                    <span class="marquee__price">₹<?php echo number_format($p['price'], 2); ?></span>
                </a>
            <?php endforeach; ?>
        <?php endfor; ?>
    </div>
</section>
<?php endif; ?>

<!-- ===================== CATEGORIES ===================== -->
<section class="container my-5" id="categories">
    <div class="section-head">
        <span class="eyebrow pill pill--soft"><i class="fas fa-th-large"></i> Explore</span>
        <h2 class="section-title">Browse Categories</h2>
        <p class="section-sub">Seven curated categories, ten products each.</p>
    </div>
    <div class="row g-4">
        <?php foreach ($categories as $category): ?>
            <div class="col-md-4 col-lg-3">
                <div class="card category-card h-100 text-center">
                    <div class="category-media">
                        <img src="assets/images/categories/<?php echo htmlspecialchars($category['image'] ?? '', ENT_QUOTES); ?>"
                             class="category-image" decoding="async"
                             alt="<?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?>">
                    </div>
                    <div class="card-body">
                        <span class="category-icon"><i class="fas fa-leaf"></i></span>
                        <h5 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h5>
                        <a href="products.php?category=<?php echo (int)$category['id']; ?>" class="btn btn-outline-success rounded-pill">View Products</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="container my-5">
    <div class="cta-banner glass text-center p-5">
        <h2 class="fw-bold mb-2">Bring a little green into your space</h2>
        <p class="text-muted mb-4">70 real plants across 7 categories — healthy, photographed, ready to ship.</p>
        <a href="products.php" class="btn btn-success btn-lg rounded-pill px-4">Shop All Products</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

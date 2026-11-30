<?php
session_start();
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Get order details
$query = "SELECT o.*, u.full_name, u.email, u.phone, u.address
          FROM orders o
          JOIN users u ON o.user_id = u.id
          WHERE o.id = $order_id AND o.user_id = $user_id";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Order not found.";
    header("Location: orders.php");
    exit();
}

$order = $result->fetch_assoc();

// Get order items
$items_query = "SELECT oi.*, p.name, p.image
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = $order_id";
$items_result = $conn->query($items_query);

// Include header after all potential redirects
require_once 'includes/header.php';
?>

<section class="page-header animate-in mb-4">
    <span class="eyebrow pill"><i class="fas fa-circle-check"></i> Order Confirmation</span>
    <h1 class="mt-3">Thank You!</h1>
    <p>Your order has been successfully placed · Order #<?php echo (int)$order_id; ?></p>
</section>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card form-card">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0"><i class="fas fa-circle-check me-1"></i> Order Confirmation</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4 reveal">
                        <i class="fas fa-check-circle text-success fa-4x"></i>
                        <h2 class="mt-3">Thank You!</h2>
                        <p class="lead">Your order has been successfully placed.</p>
                        <p>Order ID: <span class="badge bg-success rounded-pill px-3 py-2">#<?php echo (int)$order_id; ?></span></p>
                    </div>

                    <div class="row mb-4 g-4">
                        <div class="col-md-6 reveal reveal--left">
                            <div class="glass p-3 h-100" style="border-radius:var(--ps-radius);">
                                <h5><i class="fas fa-receipt me-1"></i> Order Details</h5>
                                <p class="mb-1"><strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                                <p class="mb-1"><strong>Status:</strong> <span class="badge bg-success rounded-pill"><?php echo ucfirst(htmlspecialchars($order['status'])); ?></span></p>
                                <p class="mb-0"><strong>Total Amount:</strong> <span class="price">₹<?php echo number_format($order['total_amount'], 2); ?></span></p>
                            </div>
                        </div>
                        <div class="col-md-6 reveal reveal--right">
                            <div class="glass p-3 h-100" style="border-radius:var(--ps-radius);">
                                <h5><i class="fas fa-truck me-1"></i> Shipping Information</h5>
                                <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
                                <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                                <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                <p class="mb-0"><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3"><i class="fas fa-box me-1"></i> Order Items</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($item = $items_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars(product_image($item['name'], null, $item['image'] ?? ''), ENT_QUOTES); ?>" decoding="async"
                                                     alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>"
                                                     class="img-fluid me-3"
                                                     style="max-width:100px;border-radius:10px;">
                                                <?php echo htmlspecialchars($item['name']); ?>
                                            </div>
                                        </td>
                                        <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                        <td><?php echo (int)$item['quantity']; ?></td>
                                        <td class="price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td class="price"><strong>₹<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="text-center mt-4 d-flex gap-2 justify-content-center flex-wrap">
                        <a href="products.php" class="btn btn-success rounded-pill">Continue Shopping</a>
                        <a href="orders.php" class="btn btn-secondary rounded-pill">View All Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

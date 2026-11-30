<?php
require_once 'includes/header.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantities'] as $cart_id => $quantity) {
            $cart_id = (int)$cart_id;
            $quantity = (int)$quantity;

            if ($quantity > 0) {
                $update_query = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";
                $conn->query($update_query);
            } else {
                $delete_query = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
                $conn->query($delete_query);
            }
        }
        header("Location: cart.php");
        exit();
    } elseif (isset($_POST['checkout'])) {
        header("Location: checkout.php");
        exit();
    }
}

// Get cart items with product details
$query = "SELECT c.*, p.name, p.price, p.image, p.stock
          FROM cart c
          JOIN products p ON c.product_id = p.id
          WHERE c.user_id = $user_id";
$result = $conn->query($query);

$cart_items = [];
$total = 0;

if ($result) {
    while ($item = $result->fetch_assoc()) {
        $cart_items[] = $item;
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<section class="page-header animate-in">
    <span class="eyebrow pill"><i class="fas fa-shopping-cart"></i> Cart</span>
    <h1 class="mt-3">Shopping Cart</h1>
    <p><?php echo count($cart_items); ?> item<?php echo count($cart_items) === 1 ? '' : 's'; ?></p>
</section>

<div class="container my-4">
    <?php if (empty($cart_items)): ?>
        <div class="alert alert-info rounded-3">
            Your cart is empty. <a href="products.php">Continue shopping</a>
        </div>
    <?php else: ?>
        <div class="card form-card p-3 reveal">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo htmlspecialchars(product_image($item['name'], null, $item['image'] ?? ''), ENT_QUOTES); ?>" decoding="async"
                                             alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>"
                                             class="img-thumbnail me-3"
                                             style="width:80px;height:80px;object-fit:cover;border-radius:12px;">
                                        <div>
                                            <h5 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h5>
                                            <small class="text-muted">Stock: <?php echo (int)$item['stock']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <form action="update_cart_quantity.php" method="POST" class="d-inline">
                                            <input type="hidden" name="cart_id" value="<?php echo (int)$item['id']; ?>">
                                            <input type="hidden" name="action" value="decrease">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-circle">−</button>
                                        </form>
                                        <span class="mx-2 fw-semibold"><?php echo (int)$item['quantity']; ?></span>
                                        <form action="update_cart_quantity.php" method="POST" class="d-inline">
                                            <input type="hidden" name="cart_id" value="<?php echo (int)$item['id']; ?>">
                                            <input type="hidden" name="action" value="increase">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-circle">+</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <a href="remove_from_cart.php?id=<?php echo (int)$item['id']; ?>"
                                       class="btn btn-danger btn-sm rounded-pill"
                                       onclick="return confirm('Are you sure you want to remove this item?')">
                                        Remove
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td class="price"><strong>₹<?php echo number_format($total, 2); ?></strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-4 flex-wrap gap-2">
                <a href="products.php" class="btn btn-outline-secondary rounded-pill">Continue Shopping</a>
                <a href="checkout.php" class="btn btn-success btn-lg rounded-pill"><i class="fas fa-lock me-1"></i> Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

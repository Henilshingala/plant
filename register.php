<?php
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);

    // Validate password match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if email already exists
        $check_query = "SELECT id FROM users WHERE email = '$email'";
        $check_result = $conn->query($check_query);

        if ($check_result && $check_result->num_rows > 0) {
            $error = "Email already registered";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $query = "INSERT INTO users (username, email, password, full_name, phone, address)
                     VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone', '$address')";

            if ($conn->query($query)) {
                $success = "Registration successful! Please login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-9 col-lg-8 reveal reveal--scale">
        <div class="card form-card">
            <div class="card-header bg-success text-white text-center" style="border-radius:var(--ps-radius) var(--ps-radius) 0 0;">
                <span class="eyebrow pill"><i class="fas fa-user-plus"></i> Join us</span>
                <h3 class="mt-2 mb-0 text-white">Register</h3>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger rounded-3"><i class="fas fa-circle-exclamation me-1"></i><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success rounded-3"><i class="fas fa-circle-check me-1"></i><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form id="registerForm" method="POST" action="" onsubmit="return validateForm('registerForm')" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control rounded-pill" id="username" name="username" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control rounded-pill" id="password" name="password" required>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control rounded-pill" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control rounded-pill" id="full_name" name="full_name" required>
                    </div>

                    <div class="mt-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control rounded-pill" id="phone" name="phone" required>
                    </div>

                    <div class="mt-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control rounded-3" id="address" name="address" rows="3" required></textarea>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill"><i class="fas fa-user-plus me-1"></i> Register</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

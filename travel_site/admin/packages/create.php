<?php
/**
 * Admin: Create New Booking
 * 
 * Form to create a new booking (admin or user)
 * If user submits from packages.php, pre-fills package_id
 */

session_start();
require_once('../../config/db.php');

// Allow logged-in users to create bookings
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../pages/login.php');
    exit();
}

// Fetch users and packages for dropdowns
$users_query = "SELECT id, name, email FROM users WHERE role = 'user' ORDER BY name ASC";
$users_result = $conn->query($users_query);
$users = [];
if ($users_result) {
    while ($row = $users_result->fetch_assoc()) {
        $users[] = $row;
    }
}

$packages_query = "SELECT id, title, price FROM packages ORDER BY title ASC";
$packages_result = $conn->query($packages_query);
$packages = [];
if ($packages_result) {
    while ($row = $packages_result->fetch_assoc()) {
        $packages[] = $row;
    }
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = trim($_POST['user_id'] ?? '');
    $package_id = trim($_POST['package_id'] ?? '');
    $booking_date = trim($_POST['booking_date'] ?? '');
    $number_of_people = trim($_POST['number_of_people'] ?? '');
    $total_price = trim($_POST['total_price'] ?? '');
    $status = trim($_POST['status'] ?? 'pending');
    
    // Validation
    if (empty($user_id)) {
        $errors[] = 'Please select a user.';
    }
    
    if (empty($package_id)) {
        $errors[] = 'Please select a package.';
    }
    
    if (empty($booking_date)) {
        $errors[] = 'Booking date is required.';
    }
    
    if (empty($number_of_people) || !is_numeric($number_of_people) || $number_of_people < 1) {
        $errors[] = 'Please enter a valid number of people.';
    }
    
    if (empty($total_price) || !is_numeric($total_price)) {
        $errors[] = 'Please enter a valid total price.';
    }
    
    // Insert if no errors
    if (empty($errors)) {
        $insert_query = "INSERT INTO bookings (user_id, package_id, booking_date, number_of_people, total_price, status) VALUES (
            " . intval($user_id) . ",
            " . intval($package_id) . ",
            '" . $conn->real_escape_string($booking_date) . "',
            " . intval($number_of_people) . ",
            '" . $conn->real_escape_string($total_price) . "',
            '" . $conn->real_escape_string($status) . "'
        )";
        
        if ($conn->query($insert_query)) {
            $success = true;
            header('refresh:2; url=read.php');
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}

include_once('../../includes/header.php');
?>

<?php include_once('../../includes/navbar.php'); ?>

<section style="padding: 4rem 2rem; min-height: 80vh;">
    <div style="max-width: 700px; margin: 0 auto;">
        <h1 style="text-align: center; margin-bottom: 2rem;">Create New Booking</h1>
        
        <?php if ($success): ?>
            <div class="success-message">
                ✓ Booking created successfully! Redirecting...
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid #dc2626;">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 0.5rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="create.php" novalidate>
            <div class="form-group">
                <label for="user_id">Customer *</label>
                <select id="user_id" name="user_id" required aria-label="Select customer">
                    <option value="">-- Select a customer --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo htmlspecialchars($user['id']); ?>" <?php echo isset($_POST['user_id']) && $_POST['user_id'] == $user['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($user['name'] . ' (' . $user['email'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="package_id">Package *</label>
                <select id="package_id" name="package_id" required aria-label="Select package">
                    <option value="">-- Select a package --</option>
                    <?php foreach ($packages as $pkg): ?>
                        <option value="<?php echo htmlspecialchars($pkg['id']); ?>" data-price="<?php echo htmlspecialchars($pkg['price']); ?>" <?php echo isset($_POST['package_id']) && $_POST['package_id'] == $pkg['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($pkg['title'] . ' ($' . number_format($pkg['price'], 2) . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="booking_date">Booking Date *</label>
                <input type="date" id="booking_date" name="booking_date" required aria-label="Booking date"
                       value="<?php echo htmlspecialchars($_POST['booking_date'] ?? date('Y-m-d')); ?>">
            </div>
            
            <div class="form-group">
                <label for="number_of_people">Number of People *</label>
                <input type="number" id="number_of_people" name="number_of_people" min="1" required aria-label="Number of people"
                       value="<?php echo htmlspecialchars($_POST['number_of_people'] ?? '1'); ?>">
            </div>
            
            <div class="form-group">
                <label for="total_price">Total Price ($) *</label>
                <input type="number" id="total_price" name="total_price" step="0.01" required aria-label="Total price"
                       value="<?php echo htmlspecialchars($_POST['total_price'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" aria-label="Booking status">
                    <option value="pending" <?php echo isset($_POST['status']) && $_POST['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo isset($_POST['status']) && $_POST['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="cancelled" <?php echo isset($_POST['status']) && $_POST['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Create Booking</button>
                <a href="read.php" class="btn btn-secondary" style="flex: 1; text-align: center;">Cancel</a>
            </div>
        </form>
    </div>
</section>

<?php include_once('../../includes/footer.php'); ?>
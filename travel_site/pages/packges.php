<?php
/**
 * Packages Page - Browse All Travel Packages
 * 
 * Displays all packages from database
 * Users can book directly (if logged in) by submitting booking form
 * Admin can edit/delete packages
 * 
 * Database: packages, bookings
 * 
 * FIXED: Better error handling and absolute path resolution
 */

session_start();

// Get absolute path to root directory
$root_dir = dirname(dirname(__FILE__));

// Include database connection with error handling
$db_path = $root_dir . '/config/db.php';
if (!file_exists($db_path)) {
    die("ERROR: Database configuration file not found at: " . $db_path);
}
require_once($db_path);

// Check database connection
if (!isset($conn) || $conn->connect_error) {
    die("ERROR: Database connection failed. Check your config/db.php file and ensure MySQL is running.");
}

// Fetch all packages
$packages_query = "SELECT id, title, description, price, image, duration_days, destination FROM packages ORDER BY id ASC";
$packages_result = $conn->query($packages_query);

if (!$packages_result) {
    die("ERROR: Database query failed: " . $conn->error);
}

$packages = [];
if ($packages_result) {
    while ($row = $packages_result->fetch_assoc()) {
        $packages[] = $row;
    }
}

// Include header
$header_path = $root_dir . '/includes/header.php';
if (!file_exists($header_path)) {
    die("ERROR: Header file not found at: " . $header_path);
}
include_once($header_path);
?>

<?php 
$navbar_path = $root_dir . '/includes/navbar.php';
if (file_exists($navbar_path)) {
    include_once($navbar_path);
}
?>

<section class="section" style="min-height: 80vh;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h1 style="text-align: center; margin-bottom: 1rem;">Travel Packages</h1>
        <p style="text-align: center; color: #6b7280; font-size: 1.1rem; margin-bottom: 3rem;">
            Choose from our curated selection of amazing travel packages
        </p>
        
        <?php if (empty($packages)): ?>
            <div style="text-align: center; color: #9ca3af; padding: 2rem; background: white; border-radius: 1rem;">
                <p style="font-size: 1.1rem; margin-bottom: 1rem;">📦 No packages available yet.</p>
                <p style="color: #6b7280; margin-bottom: 1rem;">Check back soon for amazing travel deals!</p>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="/travel_site/admin/packages/create.php" class="btn btn-primary">+ Create First Package</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="packages-grid">
                <?php foreach ($packages as $pkg): ?>
                    <article class="package-card" role="article">
                        <?php 
                        // Check if image exists - use proper path resolution
                        $image_path = $root_dir . '/assets/img/' . $pkg['image'];
                        $image_url = '/travel_site/assets/img/' . htmlspecialchars($pkg['image']);
                        
                        if (!empty($pkg['image']) && file_exists($image_path)): 
                        ?>
                            <img src="<?php echo $image_url; ?>" 
                                 alt="<?php echo htmlspecialchars($pkg['title']); ?>"
                                 class="package-image">
                        <?php else: ?>
                            <div class="package-image" style="background: linear-gradient(135deg, #0EA5A4 0%, #F97316 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                                ✈️
                            </div>
                        <?php endif; ?>
                        
                        <div class="package-body">
                            <h3 class="package-title"><?php echo htmlspecialchars($pkg['title']); ?></h3>
                            
                            <div class="package-price">
                                $<?php echo htmlspecialchars(number_format($pkg['price'], 2)); ?>
                            </div>
                            
                            <div style="color: #6b7280; font-size: 0.9rem; margin-bottom: 1rem;">
                                <?php if (!empty($pkg['destination'])): ?>
                                    <span>📍 <?php echo htmlspecialchars($pkg['destination']); ?></span><br>
                                <?php endif; ?>
                                <?php if (!empty($pkg['duration_days'])): ?>
                                    <span>📅 <?php echo htmlspecialchars($pkg['duration_days']); ?> Days</span>
                                <?php endif; ?>
                            </div>
                            
                            <p class="package-description">
                                <?php echo htmlspecialchars($pkg['description']); ?>
                            </p>
                            
                            <?php if (isset($_SESSION['user'])): ?>
                                <!-- Logged in users can book -->
                                <form method="POST" action="/travel_site/admin/bookings/create.php" style="display: inline;">
                                    <input type="hidden" name="package_id" value="<?php echo htmlspecialchars($pkg['id']); ?>">
                                    <button type="submit" class="btn btn-primary" aria-label="Book <?php echo htmlspecialchars($pkg['title']); ?>">
                                        Book Now
                                    </button>
                                </form>
                            <?php else: ?>
                                <!-- Non-logged in users redirected to login -->
                                <a href="/travel_site/pages/login.php" class="btn btn-primary" aria-label="Login to book package">
                                    Login to Book
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php 
$footer_path = $root_dir . '/includes/footer.php';
if (file_exists($footer_path)) {
    include_once($footer_path);
}
?>
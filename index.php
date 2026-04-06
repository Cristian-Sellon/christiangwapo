<?php include 'config.php'; 
if(!isset($_SESSION['user_id'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Photography Booking</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional image positioning for each package */
        .basic-img {
            object-position: center 25% !important;
        }
        .standard-img {
            object-position: center 45% !important;
        }
        .premium-img {
            object-position: center 30% !important;
        }
    </style>
</head>
<body>
<div class="navbar">
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="my_bookings.php"><i class="fas fa-calendar-alt"></i> My Bookings</a>
    <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin') echo '<a href="admin.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>'; ?>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?php echo $_SESSION['user_name']; ?>)</a>
</div>

<div class="container">
    <div class="hero">
        <h1><i class="fas fa-camera"></i> Capture Your Special Moments</h1>
        <p>Professional event photography for weddings, birthdays, corporate events & more</p>
    </div>
    
    <div class="features">
        <div class="feature">
            <i class="fas fa-camera-retro"></i>
            <h3>Professional Photographers</h3>
            <p>Award-winning photographers with years of experience</p>
        </div>
        <div class="feature">
            <i class="fas fa-edit"></i>
            <h3>High-Quality Editing</h3>
            <p>Professional photo editing and retouching included</p>
        </div>
        <div class="feature">
            <i class="fas fa-clock"></i>
            <h3>Flexible Packages</h3>
            <p>Customizable hours and packages to fit your needs</p>
        </div>
    </div>
    
    <h2><i class="fas fa-tags"></i> Our Photography Packages</h2>
    <div class="packages">
        <?php
        $packages = $conn->query("SELECT * FROM packages");
        $package_index = 0;
        while($pkg = $packages->fetch_assoc()){
            $package_index++;
            // Set different images for different packages
            if($pkg['name'] == 'Basic') {
                $package_img = 'basic.png';
                $icon = 'fas fa-star';
                $badge_color = '#ff6b35';
                $img_class = 'basic-img';
            } elseif($pkg['name'] == 'Standard') {
                $package_img = 'standard.png';
                $icon = 'fas fa-gem';
                $badge_color = '#4facfe';
                $img_class = 'standard-img';
            } else {
                $package_img = 'premium.png';
                $icon = 'fas fa-crown';
                $badge_color = '#f093fb';
                $img_class = 'premium-img';
            }
            
            // Check if image exists
            $img_path = $package_img;
            if(!file_exists($img_path)) {
                $placeholder_color = ($pkg['name'] == 'Basic') ? 'ff6b35' : (($pkg['name'] == 'Standard') ? '4facfe' : 'f093fb');
                $img_path = "https://via.placeholder.com/400x250/{$placeholder_color}/white?text=" . urlencode($pkg['name'] . "+Package");
            }
            
            echo "<div class='package'>
                    <div class='package-badge' style='background: {$badge_color};'>" . strtoupper($pkg['name']) . "</div>
                    <img src='{$img_path}' alt='{$pkg['name']} Package' class='package-image {$img_class}'>
                    <div class='package-content'>
                        <i class='{$icon} package-icon'></i>
                        <h3>{$pkg['name']}</h3>
                        <p>{$pkg['description']}</p>
                        <div class='price'>\${$pkg['price']}<small>/event</small></div>
                        <p><i class='fas fa-clock'></i> {$pkg['hours']} hours coverage</p>
                        <button class='book-btn' onclick='showBookingForm({$pkg['id']}, {$pkg['price']}, {$pkg['hours']})'><i class='fas fa-calendar-check'></i> Book Now</button>
                    </div>
                  </div>";
        }
        ?>
    </div>
    
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-calendar-plus"></i> Complete Your Booking</h3>
            <form method="POST" action="book.php">
                <input type="hidden" name="package_id" id="pkg_id">
                <input type="hidden" name="total_price" id="total_price">
                <input type="hidden" name="hours" id="hours">
                
                <label><i class="fas fa-calendar"></i> Event Date:</label>
                <input type="date" name="event_date" min="<?php echo date('Y-m-d'); ?>" required>
                
                <label><i class="fas fa-tag"></i> Event Type:</label>
                <input type="text" name="event_type" placeholder="Wedding, Birthday, Corporate..." required>
                
                <label><i class="fas fa-map-marker-alt"></i> Location:</label>
                <input type="text" name="location" placeholder="Venue name / address">
                
                <label><i class="fas fa-comment"></i> Special Requests:</label>
                <textarea name="special_requests" rows="3" placeholder="Any special moments you want us to capture?"></textarea>
                
                <p><strong>Total Price: $<span id="price_display"></span></strong></p>
                
                <button type="submit"><i class="fas fa-check-circle"></i> Confirm Booking</button>
                <button type="button" onclick="closeModal()" style="background:#666;"><i class="fas fa-times"></i> Cancel</button>
            </form>
        </div>
    </div>
</div>

<div class="footer">
    <p>&copy; 2026 PhotoFrame Pro - Event Photography. All rights reserved.</p>
</div>

<script>
function showBookingForm(pkg_id, price, hours){
    document.getElementById('pkg_id').value = pkg_id;
    document.getElementById('total_price').value = price;
    document.getElementById('hours').value = hours;
    document.getElementById('price_display').innerText = price;
    document.getElementById('bookingModal').style.display = 'flex';
}
function closeModal(){
    document.getElementById('bookingModal').style.display = 'none';
}
window.onclick = function(event) {
    if(event.target.classList.contains('modal')) closeModal();
}
</script>
</body>
</html>
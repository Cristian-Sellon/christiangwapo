<?php 
include 'config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle package update
if(isset($_POST['update_package'])) {
    $id = $_POST['package_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $hours = $_POST['hours'];
    $description = $_POST['description'];
    
    $sql = "UPDATE packages SET name='$name', price='$price', hours='$hours', description='$description' WHERE id=$id";
    if($conn->query($sql)) {
        echo "<script>alert('Package updated successfully!'); window.location='manage_packages.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Packages</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .package-manager {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .package-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .package-card:hover {
            transform: translateY(-5px);
        }
        .package-card .package-header {
            position: relative;
        }
        .package-card .package-header img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .package-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 15px;
            border-radius: 25px;
            color: white;
            font-weight: bold;
            font-size: 12px;
        }
        .package-card .info {
            padding: 25px;
        }
        .package-card h3 {
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        .package-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
        }
        .current-image {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 10px;
        }
        .current-image img {
            max-width: 150px;
            border-radius: 10px;
            border: 3px solid #ff6b35;
            margin-top: 10px;
        }
        .image-instructions {
            margin-top: 15px;
            padding: 12px;
            background: #e3f2fd;
            border-radius: 10px;
            font-size: 13px;
        }
        .image-instructions code {
            background: #333;
            color: #fff;
            padding: 2px 6px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="navbar">
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="admin.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>
    <a href="manage_packages.php"><i class="fas fa-box"></i> Manage Packages</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="container">
    <h2><i class="fas fa-box"></i> Manage Photography Packages</h2>
    <p>Here you can update package information and view package images.</p>
    
    <div class="package-manager">
        <?php
        $packages = $conn->query("SELECT * FROM packages");
        $colors = ['basic' => '#ff6b35', 'standard' => '#4facfe', 'premium' => '#f093fb'];
        while($pkg = $packages->fetch_assoc()) {
            $img_file = strtolower($pkg['name']) . '.png';
            $color = $colors[strtolower($pkg['name'])] ?? '#ff6b35';
            ?>
            <div class="package-card">
                <div class="package-header">
                    <img src="<?php echo $img_file; ?>" alt="<?php echo $pkg['name']; ?>" onerror="this.src='https://via.placeholder.com/400x220/<?php echo ltrim($color, '#'); ?>/white?text=<?php echo urlencode($pkg['name']); ?>'">
                    <div class="package-badge" style="background: <?php echo $color; ?>;">
                        <?php echo strtoupper($pkg['name']); ?>
                    </div>
                </div>
                <div class="info">
                    <h3><?php echo $pkg['name']; ?> Package</h3>
                    
                    <div class="current-image">
                        <strong><i class="fas fa-image"></i> Current Package Image:</strong>
                        <div>
                            <img src="<?php echo $img_file; ?>" alt="<?php echo $pkg['name']; ?>" onerror="this.src='https://via.placeholder.com/150/<?php echo ltrim($color, '#'); ?>/white?text=<?php echo urlencode($pkg['name']); ?>'">
                        </div>
                        <p><small>File: <code><?php echo $img_file; ?></code></small></p>
                    </div>
                    
                    <form method="POST" class="package-form">
                        <input type="hidden" name="package_id" value="<?php echo $pkg['id']; ?>">
                        <label><i class="fas fa-tag"></i> Package Name:</label>
                        <input type="text" name="name" value="<?php echo $pkg['name']; ?>" required>
                        
                        <label><i class="fas fa-dollar-sign"></i> Price ($):</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $pkg['price']; ?>" required>
                        
                        <label><i class="fas fa-clock"></i> Hours:</label>
                        <input type="number" name="hours" value="<?php echo $pkg['hours']; ?>" required>
                        
                        <label><i class="fas fa-align-left"></i> Description:</label>
                        <textarea name="description" rows="3" required><?php echo $pkg['description']; ?></textarea>
                        
                        <button type="submit" name="update_package"><i class="fas fa-save"></i> Update Package</button>
                    </form>
                    
                    <div class="image-instructions">
                        <strong><i class="fas fa-info-circle"></i> How to change package image:</strong><br>
                        1. Prepare your image (recommended size: 400x220px)<br>
                        2. Save it as <code><?php echo $img_file; ?></code><br>
                        3. Place it in: <code>C:\xampp\htdocs\cristian\</code><br>
                        4. Refresh this page to see the change
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
    
    <div style="margin-top: 40px; padding: 25px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 20px; color: white;">
        <h3 style="color: white;"><i class="fas fa-check-circle"></i> Current Package Images:</h3>
        <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 20px;">
            <div style="text-align: center;">
                <img src="basic.png" width="100" style="border-radius: 10px; border: 2px solid white;" onerror="this.src='https://via.placeholder.com/100'">
                <p><strong>Basic</strong><br><code>basic.png</code></p>
            </div>
            <div style="text-align: center;">
                <img src="standard.png" width="100" style="border-radius: 10px; border: 2px solid white;" onerror="this.src='https://via.placeholder.com/100'">
                <p><strong>Standard</strong><br><code>standard.png</code></p>
            </div>
            <div style="text-align: center;">
                <img src="premium.png" width="100" style="border-radius: 10px; border: 2px solid white;" onerror="this.src='https://via.placeholder.com/100'">
                <p><strong>Premium</strong><br><code>premium.png</code></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
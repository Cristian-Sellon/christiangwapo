<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PhotoFrame Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .register-container {
            max-width: 550px;
            width: 100%;
            background: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo i {
            font-size: 60px;
            color: #ff6b35;
        }
        .logo h1 {
            font-size: 28px;
            margin-top: 10px;
            background: linear-gradient(135deg, #ff6b35, #ffaa00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #333;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .role-selector {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .role-option {
            flex: 1;
            cursor: pointer;
        }
        .role-option input {
            display: none;
        }
        .role-card {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .role-option input:checked + .role-card {
            border-color: #ff6b35;
            background: linear-gradient(135deg, #fff5f0, #fff);
            box-shadow: 0 5px 20px rgba(255,107,53,0.2);
        }
        .role-card i {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .role-card h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .role-card p {
            font-size: 12px;
            color: #666;
        }
        .customer-card i { color: #4facfe; }
        .photographer-card i { color: #f093fb; }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            font-size: 16px;
            transition: all 0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #ff6b35;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .photographer-fields {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .photographer-fields.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ff6b35, #ffaa00);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,107,53,0.3);
        }
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .login-link a {
            color: #ff6b35;
            text-decoration: none;
        }
        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        @media (max-width: 550px) {
            .register-container {
                padding: 25px;
            }
            .role-selector {
                flex-direction: column;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">
            <i class="fas fa-camera-retro"></i>
            <h1>PhotoFrame Pro</h1>
        </div>
        <h2>Create Account</h2>
        <p class="subtitle">Join our photography community</p>
        
        <?php
        if(isset($_POST['register'])){
            $name = mysqli_real_escape_string($conn, $_POST['name']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = mysqli_real_escape_string($conn, $_POST['role']);
            $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
            $specialty = mysqli_real_escape_string($conn, $_POST['specialty'] ?? '');
            $experience = mysqli_real_escape_string($conn, $_POST['experience'] ?? '');
            $portfolio = mysqli_real_escape_string($conn, $_POST['portfolio'] ?? '');
            
            // Check if email exists
            $check = $conn->query("SELECT id FROM users WHERE email='$email'");
            if($check->num_rows > 0){
                echo "<div class='alert alert-error'>❌ Email already registered! <a href='login.php'>Login here</a></div>";
            } else {
                $sql = "INSERT INTO users (name, email, password, role, phone, specialty, experience, portfolio) 
                        VALUES ('$name','$email','$password','$role','$phone','$specialty','$experience','$portfolio')";
                
                if($conn->query($sql)){
                    $user_id = $conn->insert_id;
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_name'] = $name;
                    $_SESSION['role'] = $role;
                    
                    if($role == 'photographer') {
                        echo "<div class='alert alert-success'>✅ Photographer account created! Redirecting to dashboard...</div>";
                        echo "<script>setTimeout(()=>{window.location='photographer_dashboard.php';},1500);</script>";
                    } else {
                        echo "<div class='alert alert-success'>✅ Registration successful! Redirecting to login...</div>";
                        echo "<script>setTimeout(()=>{window.location='login.php';},1500);</script>";
                    }
                } else {
                    echo "<div class='alert alert-error'>❌ Error: " . $conn->error . "</div>";
                }
            }
        }
        ?>
        
        <form method="POST" id="registerForm">
            <!-- Role Selection -->
            <div class="role-selector">
                <label class="role-option">
                    <input type="radio" name="role" value="user" checked onchange="togglePhotographerFields()">
                    <div class="role-card customer-card">
                        <i class="fas fa-user"></i>
                        <h3>Customer</h3>
                        <p>Book photography services for your events</p>
                    </div>
                </label>
                <label class="role-option">
                    <input type="radio" name="role" value="photographer" onchange="togglePhotographerFields()">
                    <div class="role-card photographer-card">
                        <i class="fas fa-camera"></i>
                        <h3>Photographer</h3>
                        <p>Offer your photography services</p>
                    </div>
                </label>
            </div>
            
            <!-- Basic Information -->
            <div class="form-group">
                <input type="text" name="name" placeholder="Full Name" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" placeholder="Phone Number (Optional)">
                </div>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <!-- Photographer Specific Fields -->
            <div id="photographerFields" class="photographer-fields">
                <div class="form-group">
                    <select name="specialty">
                        <option value="">Select Photography Specialty</option>
                        <option value="Wedding Photography">💍 Wedding Photography</option>
                        <option value="Portrait Photography">👤 Portrait Photography</option>
                        <option value="Event Photography">🎉 Event Photography</option>
                        <option value="Corporate Photography">🏢 Corporate Events</option>
                        <option value="Sports Photography">⚽ Sports Photography</option>
                        <option value="Fashion Photography">👗 Fashion Photography</option>
                        <option value="Product Photography">📦 Product Photography</option>
                        <option value="Real Estate">🏠 Real Estate Photography</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <select name="experience">
                        <option value="">Years of Experience</option>
                        <option value="Less than 1 year">Less than 1 year</option>
                        <option value="1-2 years">1-2 years</option>
                        <option value="3-5 years">3-5 years</option>
                        <option value="5-10 years">5-10 years</option>
                        <option value="10+ years">10+ years</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <textarea name="portfolio" rows="3" placeholder="Portfolio link or description of your work (Optional)"></textarea>
                </div>
            </div>
            
            <button type="submit" name="register" class="btn-register">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
    
    <script>
        function togglePhotographerFields() {
            const selectedRole = document.querySelector('input[name="role"]:checked').value;
            const photographerFields = document.getElementById('photographerFields');
            
            if(selectedRole === 'photographer') {
                photographerFields.classList.add('active');
            } else {
                photographerFields.classList.remove('active');
            }
        }
        
        // Call on page load
        togglePhotographerFields();
    </script>
</body>
</html>
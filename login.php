<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PhotoFrame Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-container {
            max-width: 450px;
            width: 100%;
            background: white;
            border-radius: 30px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
        }
        .login-container .logo i {
            font-size: 60px;
            color: #ff6b35;
        }
        .login-container h2 {
            margin-bottom: 10px;
            color: #333;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            font-size: 16px;
        }
        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ff6b35, #ffaa00);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .register-link {
            margin-top: 20px;
        }
        .register-link a {
            color: #ff6b35;
            text-decoration: none;
        }
        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <i class="fas fa-camera"></i>
            <h2>Welcome Back!</h2>
        </div>
        <p style="color:#666; margin-bottom: 30px;">Login to your account</p>
        
        <?php
        if(isset($_POST['login'])){
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $password = $_POST['password'];
            
            $result = $conn->query("SELECT * FROM users WHERE email='$email'");
            if($result->num_rows > 0){
                $user = $result->fetch_assoc();
                if(password_verify($password, $user['password'])){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect based on role
                    if($user['role'] == 'admin'){
                        echo "<div class='alert alert-success'>✅ Admin login! Redirecting...</div>";
                        echo "<script>setTimeout(()=>{window.location='admin.php';},1000);</script>";
                    } elseif($user['role'] == 'photographer'){
                        echo "<div class='alert alert-success'>✅ Photographer login! Redirecting to dashboard...</div>";
                        echo "<script>setTimeout(()=>{window.location='photographer_dashboard.php';},1000);</script>";
                    } else {
                        echo "<div class='alert alert-success'>✅ Login successful! Redirecting...</div>";
                        echo "<script>setTimeout(()=>{window.location='index.php';},1000);</script>";
                    }
                } else {
                    echo "<div class='alert alert-error'>❌ Invalid password!</div>";
                }
            } else {
                echo "<div class='alert alert-error'>❌ Email not found! <a href='register.php'>Register here</a></div>";
            }
        }
        ?>
        
        <form method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn">Login</button>
        </form>
        
        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
        <div style="margin-top: 15px; font-size: 12px; color: #999;">
            <a href="photographer_login.php" style="color:#999;">Photographer Login</a>
        </div>
    </div>
</body>
</html>
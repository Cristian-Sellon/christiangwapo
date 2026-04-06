<?php 
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Handle Accept/Reject Booking
if(isset($_POST['accept_booking'])) {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];
    
    if($action == 'accept') {
        $conn->query("UPDATE bookings SET status='confirmed' WHERE id=$booking_id");
        
        // Mark date as booked in availability
        $booking = $conn->query("SELECT event_date FROM bookings WHERE id=$booking_id")->fetch_assoc();
        $conn->query("UPDATE availability SET status='booked' WHERE date='{$booking['event_date']}'");
        
        echo "<script>alert('Booking accepted!');</script>";
    } elseif($action == 'reject') {
        $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$booking_id");
        echo "<script>alert('Booking rejected!');</script>";
    }
}

// Handle Payment Verification
if(isset($_POST['verify_payment'])) {
    $payment_id = $_POST['payment_id'];
    $booking_id = $_POST['booking_id'];
    
    $conn->query("UPDATE payments SET status='paid', paid_at=NOW() WHERE id=$payment_id");
    $conn->query("UPDATE bookings SET payment_status='paid', status='confirmed' WHERE id=$booking_id");
    
    echo "<script>alert('Payment verified! Booking confirmed.');</script>";
}

// Handle Availability Update
if(isset($_POST['update_availability'])) {
    $date = $_POST['date'];
    $status = $_POST['availability_status'];
    $notes = $_POST['notes'];
    
    $conn->query("INSERT INTO availability (date, status, notes) VALUES ('$date', '$status', '$notes')
                  ON DUPLICATE KEY UPDATE status='$status', notes='$notes'");
    echo "<script>alert('Availability updated!');</script>";
}

// Handle Add Photographer
if(isset($_POST['add_photographer'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $specialty = $_POST['specialty'];
    
    $conn->query("INSERT INTO users (name, email, password, role, phone, specialty) 
                  VALUES ('$name', '$email', '$password', 'photographer', '$phone', '$specialty')");
    echo "<script>alert('Photographer added!');</script>";
}

// Handle assign photographer
if(isset($_POST['assign_photographer'])){
    $booking_id = $_POST['booking_id'];
    $photographer_id = $_POST['photographer_id'];
    if($photographer_id) {
        $conn->query("UPDATE bookings SET photographer_id='$photographer_id' WHERE id=$booking_id");
        echo "<script>alert('Photographer assigned!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PhotoFrame Pro</title>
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
        }
        .navbar {
            background: rgba(0, 0, 0, 0.95);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar a {
            color: #ff6b35;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 25px;
            transition: all 0.3s;
        }
        .navbar a:hover {
            background: rgba(255,107,53,0.2);
            color: #ffaa00;
        }
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 20px;
        }
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card i {
            font-size: 40px;
            color: #ff6b35;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        .stat-card .label {
            color: #666;
            font-size: 14px;
        }
        /* Tabs */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .tab-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s;
            color: white;
        }
        .tab-btn.active {
            background: #ff6b35;
            color: white;
        }
        .tab-btn:hover {
            background: #ffaa00;
            color: white;
        }
        .tab-content {
            display: none;
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: fadeIn 0.3s ease;
        }
        .tab-content.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
            display: block;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #ff6b35;
            color: white;
            font-weight: 600;
        }
        tr:hover {
            background: #f9f9f9;
        }
        /* Buttons */
        .btn-accept {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            margin: 2px;
        }
        .btn-reject {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            margin: 2px;
        }
        .btn-verify {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
        }
        .status-available {
            background: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .status-booked {
            background: #dc3545;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .status-unavailable {
            background: #6c757d;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .status-pending {
            background: #ffc107;
            color: #333;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .status-confirmed {
            background: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        /* Forms */
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #ff6b35, #ffaa00);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        h3 {
            margin: 20px 0 15px 0;
            color: #ff6b35;
        }
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            margin-top: 15px;
        }
        .calendar-day {
            background: #f8f9fa;
            padding: 10px;
            text-align: center;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .calendar-day:hover {
            transform: scale(1.05);
        }
        .calendar-day.available {
            background: #d4edda;
            border: 1px solid #28a745;
        }
        .calendar-day.booked {
            background: #f8d7da;
            border: 1px solid #dc3545;
        }
        .calendar-day.unavailable {
            background: #e2e3e5;
            border: 1px solid #6c757d;
        }
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            th, td {
                font-size: 12px;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
<div class="navbar">
    <div>
        <i class="fas fa-camera" style="color: #ff6b35;"></i>
        <strong style="color:white;">PhotoFrame Pro Admin</strong>
    </div>
    <div>
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="admin.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="container">
    <?php
    // Get statistics
    $total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc();
    $total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc();
    $total_photographers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='photographer'")->fetch_assoc();
    $pending_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status='pending'")->fetch_assoc();
    $total_revenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status='paid'")->fetch_assoc();
    ?>
    
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <div class="number"><?php echo $total_bookings['count']; ?></div>
            <div class="label">Total Bookings</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-users"></i>
            <div class="number"><?php echo $total_users['count']; ?></div>
            <div class="label">Total Users</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-camera"></i>
            <div class="number"><?php echo $total_photographers['count']; ?></div>
            <div class="label">Photographers</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <div class="number"><?php echo $pending_bookings['count']; ?></div>
            <div class="label">Pending Approvals</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-money-bill-wave"></i>
            <div class="number">₱<?php echo number_format($total_revenue['total'] ?? 0, 2); ?></div>
            <div class="label">Total Revenue</div>
        </div>
    </div>

    <div class="tabs">
        <button class="tab-btn active" onclick="showTab('bookings')"><i class="fas fa-calendar-check"></i> Bookings</button>
        <button class="tab-btn" onclick="showTab('users')"><i class="fas fa-users"></i> Users</button>
        <button class="tab-btn" onclick="showTab('photographers')"><i class="fas fa-camera"></i> Photographers</button>
        <button class="tab-btn" onclick="showTab('payments')"><i class="fas fa-credit-card"></i> Payments</button>
        <button class="tab-btn" onclick="showTab('availability')"><i class="fas fa-calendar-week"></i> Availability</button>
    </div>

    <!-- TAB 1: BOOKINGS -->
    <div id="bookings" class="tab-content active">
        <h2><i class="fas fa-calendar-check"></i> Manage Bookings</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Event Date</th>
                        <th>Event Type</th>
                        <th>Location</th>
                        <th>Hours</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("
                        SELECT b.*, u.name as user_name, p.name as pkg_name 
                        FROM bookings b
                        JOIN users u ON b.user_id = u.id
                        JOIN packages p ON b.package_id = p.id
                        ORDER BY b.created_at DESC
                    ");
                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td><?php echo $row['pkg_name']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['event_date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['event_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['location']) ?: '-'; ?></td>
                        <td><?php echo $row['hours']; ?> hrs</td>
                        <td>₱<?php echo number_format($row['total_price'], 2); ?></td>
                        <td>
                            <span class="status-<?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-<?php echo $row['payment_status']; ?>">
                                <?php echo ucfirst($row['payment_status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['status'] == 'pending'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="action" value="accept">
                                    <button type="submit" name="accept_booking" class="btn-accept" onclick="return confirm('Accept this booking?')">
                                        <i class="fas fa-check"></i> Accept
                                    </button>
                                </form>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" name="accept_booking" class="btn-reject" onclick="return confirm('Reject this booking?')">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="color:#28a745;">✓ Processed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: USERS -->
    <div id="users" class="tab-content">
        <h2><i class="fas fa-users"></i> Registered Users</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Bookings</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $users = $conn->query("
                        SELECT u.*, COUNT(b.id) as booking_count 
                        FROM users u
                        LEFT JOIN bookings b ON u.id = b.user_id
                        WHERE u.role IN ('user', 'photographer')
                        GROUP BY u.id
                        ORDER BY u.created_at DESC
                    ");
                    while($user = $users->fetch_assoc()):
                    ?>
                    <tr>
                        <td>#<?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="status-<?php echo $user['role']; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo $user['booking_count']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 3: PHOTOGRAPHERS -->
    <div id="photographers" class="tab-content">
        <h2><i class="fas fa-camera"></i> Manage Photographers</h2>
        
        <form method="POST" style="background: #f8f9fa; padding: 20px; border-radius: 15px; margin-bottom: 30px;">
            <h3>Add New Photographer</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required placeholder="e.g., Juan Dela Cruz">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="photographer@email.com">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Password">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="09123456789">
                </div>
                <div class="form-group">
                    <label>Specialty</label>
                    <select name="specialty">
                        <option value="Wedding">Wedding Photography</option>
                        <option value="Portrait">Portrait Photography</option>
                        <option value="Event">Event Photography</option>
                        <option value="Corporate">Corporate Events</option>
                        <option value="Sports">Sports Photography</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="add_photographer" class="btn-submit">
                <i class="fas fa-plus"></i> Add Photographer
            </button>
        </form>
        
        <h3>Current Photographers</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Specialty</th>
                        <th>Status</th>
                        <th>Assigned Bookings</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $photographers = $conn->query("SELECT * FROM users WHERE role='photographer' ORDER BY created_at DESC");
                    while($photographer = $photographers->fetch_assoc()):
                    ?>
                    <tr>
                        <td>#<?php echo $photographer['id']; ?></td>
                        <td><?php echo htmlspecialchars($photographer['name']); ?></td>
                        <td><?php echo htmlspecialchars($photographer['email']); ?></td>
                        <td><?php echo htmlspecialchars($photographer['phone'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($photographer['specialty'] ?? 'General'); ?></td>
                        <td><span class="status-available">Active</span></td>
                        <td>0</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: PAYMENTS -->
    <div id="payments" class="tab-content">
        <h2><i class="fas fa-credit-card"></i> Payment Transactions</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Booking #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $payments = $conn->query("
                        SELECT p.*, u.name as user_name, b.id as booking_id
                        FROM payments p
                        JOIN users u ON p.user_id = u.id
                        JOIN bookings b ON p.booking_id = b.id
                        ORDER BY p.created_at DESC
                    ");
                    if($payments->num_rows > 0):
                        while($payment = $payments->fetch_assoc()):
                    ?>
                    <tr>
                        <td>#<?php echo $payment['id']; ?></td>
                        <td>#<?php echo $payment['booking_id']; ?></td>
                        <td><?php echo htmlspecialchars($payment['user_name']); ?></td>
                        <td>₱<?php echo number_format($payment['amount'], 2); ?></td>
                        <td><?php echo strtoupper($payment['payment_method'] ?? 'Bank Transfer'); ?></td>
                        <td><?php echo htmlspecialchars($payment['payment_reference'] ?? '-'); ?></td>
                        <td>
                            <span class="status-<?php echo $payment['status']; ?>">
                                <?php echo ucfirst($payment['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($payment['created_at'])); ?></td>
                        <td>
                            <?php if($payment['status'] == 'pending'): ?>
                                <form method="POST">
                                    <input type="hidden" name="payment_id" value="<?php echo $payment['id']; ?>">
                                    <input type="hidden" name="booking_id" value="<?php echo $payment['booking_id']; ?>">
                                    <button type="submit" name="verify_payment" class="btn-verify" onclick="return confirm('Verify this payment?')">
                                        <i class="fas fa-check-circle"></i> Verify
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="color:#28a745;">✓ Verified</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">No payments recorded yet</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 5: AVAILABILITY -->
    <div id="availability" class="tab-content">
        <h2><i class="fas fa-calendar-week"></i> Photographer Availability</h2>
        
        <form method="POST" style="background: #f8f9fa; padding: 20px; border-radius: 15px; margin-bottom: 30px;">
            <div class="form-row">
                <div class="form-group">
                    <label>Select Date</label>
                    <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>Availability Status</label>
                    <select name="availability_status">
                        <option value="available">✅ Available</option>
                        <option value="booked">📅 Booked</option>
                        <option value="unavailable">❌ Unavailable</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Notes (Optional)</label>
                    <input type="text" name="notes" placeholder="e.g., Fully booked, Day off, etc.">
                </div>
            </div>
            <button type="submit" name="update_availability" class="btn-submit">
                <i class="fas fa-save"></i> Update Availability
            </button>
        </form>
        
        <h3>Availability Calendar (Next 30 Days)</h3>
        <div class="calendar">
            <?php
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d', strtotime('+30 days'));
            
            $availabilities = $conn->query("SELECT * FROM availability WHERE date BETWEEN '$start_date' AND '$end_date'");
            $avail_map = [];
            while($avail = $availabilities->fetch_assoc()) {
                $avail_map[$avail['date']] = $avail;
            }
            
            for($i = 0; $i < 30; $i++):
                $date = date('Y-m-d', strtotime("+$i days"));
                $status = $avail_map[$date]['status'] ?? 'available';
                $day_name = date('D', strtotime($date));
                $day_num = date('j', strtotime($date));
                ?>
                <div class="calendar-day <?php echo $status; ?>" onclick="setDate('<?php echo $date; ?>')">
                    <strong><?php echo $day_name; ?></strong><br>
                    <?php echo $day_num; ?><br>
                    <small>
                        <?php 
                        if($status == 'available') echo '✅';
                        elseif($status == 'booked') echo '📅';
                        else echo '❌';
                        ?>
                    </small>
                </div>
            <?php endfor; ?>
        </div>
        
        <div style="margin-top: 20px; padding: 15px; background: #e3f2fd; border-radius: 10px;">
            <p><strong>📌 Legend:</strong></p>
            <p>✅ <span style="color:#28a745;">Available</span> - Photographer is free on this date</p>
            <p>📅 <span style="color:#dc3545;">Booked</span> - Date is already booked by a client</p>
            <p>❌ <span style="color:#6c757d;">Unavailable</span> - Photographer is not available</p>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    // Show selected tab
    document.getElementById(tabName).classList.add('active');
    // Add active class to clicked button
    event.target.classList.add('active');
}

function setDate(date) {
    document.querySelector('input[name="date"]').value = date;
    document.querySelector('input[name="date"]').focus();
}
</script>
</body>
</html>
// Add this column in the bookings table
<th>Assign Photographer</th>

// Add this in the table row
<td>
    <form method="POST" style="display:flex; gap:5px;">
        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
        <select name="photographer_id" style="padding:5px; border-radius:5px;">
            <option value="">Select Photographer</option>
            <?php
            $photographers = $conn->query("SELECT id, name, specialty FROM users WHERE role='photographer'");
            while($photographer = $photographers->fetch_assoc()){
                $selected = ($row['photographer_id'] == $photographer['id']) ? 'selected' : '';
                echo "<option value='{$photographer['id']}' $selected>{$photographer['name']} - {$photographer['specialty']}</option>";
            }
            ?>
        </select>
        <button type="submit" name="assign_photographer" class="btn-accept">Assign</button>
    </form>
</td>
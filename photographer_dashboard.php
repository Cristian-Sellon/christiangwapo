<?php
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'photographer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $user_result->fetch_assoc();

// Get photographer's assigned bookings (fixed query)
$bookings = $conn->query("
    SELECT b.*, u.name as customer_name, p.name as package_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    WHERE b.status = 'confirmed'
    ORDER BY b.event_date ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photographer Dashboard - PhotoFrame Pro</title>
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
            background: rgba(0,0,0,0.95);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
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
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
        .welcome-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .welcome-card h2 {
            color: #ff6b35;
            margin-bottom: 10px;
        }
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
            font-size: 45px;
            color: #ff6b35;
            margin-bottom: 15px;
        }
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #333;
        }
        .stat-card .label {
            color: #666;
            font-size: 14px;
        }
        .section-title {
            background: white;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .section-title h3 {
            color: #ff6b35;
        }
        table {
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 15px;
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
        .status-confirmed {
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        .status-pending {
            background: #ffc107;
            color: #333;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        .status-completed {
            background: #17a2b8;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        .btn-update {
            background: #ff6b35;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-update:hover {
            background: #ffaa00;
        }
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            th, td {
                font-size: 12px;
                padding: 10px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="navbar">
    <div>
        <i class="fas fa-camera" style="color: #ff6b35;"></i>
        <strong style="color:white;">PhotoFrame Pro - Photographer Portal</strong>
    </div>
    <div>
        <a href="photographer_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="container">
    <div class="welcome-card">
        <h2><i class="fas fa-camera-retro"></i> Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
        <p><strong>Specialty:</strong> <?php echo htmlspecialchars($user['specialty'] ?: 'General Photography'); ?></p>
        <p><strong>Experience:</strong> <?php echo htmlspecialchars($user['experience'] ?: 'Not specified'); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <?php if($user['portfolio']): ?>
            <p><strong>Portfolio:</strong> <a href="<?php echo htmlspecialchars($user['portfolio']); ?>" target="_blank">View Portfolio</a></p>
        <?php endif; ?>
    </div>
    
    <div class="stats-grid">
        <?php
        $total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status='confirmed'")->fetch_assoc();
        $upcoming = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status='confirmed' AND event_date >= CURDATE()")->fetch_assoc();
        $completed = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status='completed'")->fetch_assoc();
        ?>
        <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <div class="number"><?php echo $total_bookings['count']; ?></div>
            <div class="label">Total Assigned</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <div class="number"><?php echo $upcoming['count']; ?></div>
            <div class="label">Upcoming Shoots</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <div class="number"><?php echo $completed['count']; ?></div>
            <div class="label">Completed Shoots</div>
        </div>
    </div>
    
    <div class="section-title">
        <h3><i class="fas fa-calendar-check"></i> My Upcoming Bookings</h3>
    </div>
    
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Booking #</th>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Event Date</th>
                    <th>Event Type</th>
                    <th>Location</th>
                    <th>Hours</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $upcoming_bookings = $conn->query("
                    SELECT b.*, u.name as customer_name, p.name as package_name
                    FROM bookings b
                    JOIN users u ON b.user_id = u.id
                    JOIN packages p ON b.package_id = p.id
                    WHERE b.status = 'confirmed' AND b.event_date >= CURDATE()
                    ORDER BY b.event_date ASC
                ");
                
                if($upcoming_bookings->num_rows > 0):
                    while($booking = $upcoming_bookings->fetch_assoc()):
                ?>
                <tr>
                    <td>#<?php echo $booking['id']; ?></td>
                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                    <td><?php echo $booking['package_name']; ?></td>
                    <td><?php echo date('F j, Y', strtotime($booking['event_date'])); ?></td>
                    <td><?php echo htmlspecialchars($booking['event_type']); ?></td>
                    <td><?php echo htmlspecialchars($booking['location'] ?: 'TBD'); ?></td>
                    <td><?php echo $booking['hours']; ?> hrs</td>
                    <td><span class="status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                            <button type="submit" name="mark_completed" class="btn-update" onclick="return confirm('Mark this booking as completed?')">
                                <i class="fas fa-check"></i> Complete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php 
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="9" class="empty-state">No upcoming bookings yet.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="section-title" style="margin-top: 30px;">
        <h3><i class="fas fa-history"></i> Completed Bookings</h3>
    </div>
    
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Booking #</th>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Event Date</th>
                    <th>Event Type</th>
                    <th>Location</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $completed_bookings = $conn->query("
                    SELECT b.*, u.name as customer_name, p.name as package_name
                    FROM bookings b
                    JOIN users u ON b.user_id = u.id
                    JOIN packages p ON b.package_id = p.id
                    WHERE b.status = 'completed'
                    ORDER BY b.event_date DESC
                    LIMIT 10
                ");
                
                if($completed_bookings->num_rows > 0):
                    while($booking = $completed_bookings->fetch_assoc()):
                ?>
                <tr>
                    <td>#<?php echo $booking['id']; ?></td>
                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                    <td><?php echo $booking['package_name']; ?></td>
                    <td><?php echo date('F j, Y', strtotime($booking['event_date'])); ?></td>
                    <td><?php echo htmlspecialchars($booking['event_type']); ?></td>
                    <td><?php echo htmlspecialchars($booking['location'] ?: 'TBD'); ?></td>
                    <td><span class="status-completed">Completed</span></td>
                </tr>
                <?php 
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="7" class="empty-state">No completed bookings yet.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Handle mark as completed
if(isset($_POST['mark_completed'])){
    $booking_id = $_POST['booking_id'];
    $conn->query("UPDATE bookings SET status='completed' WHERE id=$booking_id");
    echo "<script>alert('Booking marked as completed!'); window.location='photographer_dashboard.php';</script>";
}
?>
</body>
</html>
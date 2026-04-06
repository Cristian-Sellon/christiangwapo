<?php include 'config.php'; 
if(!isset($_SESSION['user_id'])) header("Location: login.php");
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="navbar">
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="my_bookings.php"><i class="fas fa-calendar-alt"></i> My Bookings</a>
    <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin') echo '<a href="admin.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>'; ?>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="container">
    <h2><i class="fas fa-list"></i> My Booking History</h2>
    
    <?php
    $result = $conn->query("SELECT bookings.*, packages.name as pkg_name FROM bookings JOIN packages ON bookings.package_id=packages.id WHERE user_id='$user_id' ORDER BY event_date DESC");
    if($result->num_rows > 0){
        echo "<table>
                 <thead>
                     <tr><th>Package</th><th>Event Date</th><th>Event Type</th><th>Location</th><th>Hours</th><th>Total</th><th>Status</th><th>Booked On</th>
                     </tr>
                 </thead>
                 <tbody>";
        while($row = $result->fetch_assoc()){
            $status_class = "status-" . $row['status'];
            echo "<tr>
                      <td><strong>{$row['pkg_name']}</strong></td>
                      <td>" . date('F j, Y', strtotime($row['event_date'])) . "</td>
                      <td>{$row['event_type']}</td>
                      <td>{$row['location']}</td>
                      <td>{$row['hours']} hrs</td>
                      <td>\${$row['total_price']}</td>
                      <td><span class='{$status_class}'>{$row['status']}</span></td>
                      <td>" . date('M j, Y', strtotime($row['created_at'])) . "</td>
                    </tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<div class='alert alert-info'><i class='fas fa-info-circle'></i> You haven't made any bookings yet. <a href='index.php'>Browse packages</a></div>";
    }
    ?>
</div>
</body>
</html>

<th>Payment Status</th>
// In the table row:
<td>
    <?php
    $payment_status = $row['payment_status'] ?? 'pending';
    switch($payment_status) {
        case 'paid':
            echo '<span style="background:#28a745; color:white; padding:5px 12px; border-radius:20px;">✅ Paid</span>';
            break;
        case 'pending':
            echo '<span style="background:#ffc107; color:#333; padding:5px 12px; border-radius:20px;">⏳ Pending</span>';
            break;
        default:
            echo '<span style="background:#666; color:white; padding:5px 12px; border-radius:20px;">' . $payment_status . '</span>';
    }
    ?>
</td>
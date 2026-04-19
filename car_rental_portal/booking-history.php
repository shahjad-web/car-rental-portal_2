<?php
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-4">
    <h2>My Booking History</h2>

    <table class="table table-bordered mt-3">
    <tr>
        <th>Vehicle</th>
        <th>From</th>
        <th>To</th>
        <th>Booking Status</th>
        <th>Payment</th>
        <th>Booking Date</th>
    </tr>

<?php
$stmt = $conn->prepare("SELECT bookings.*, vehicles.vehicle_title, payments.payment_status
                        FROM bookings 
                        JOIN vehicles ON bookings.vehicle_id = vehicles.id 
                        LEFT JOIN payments ON bookings.id = payments.booking_id
                        WHERE bookings.user_id = ?
                        ORDER BY bookings.id DESC");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>

<tr>
    <td><?php echo $row['vehicle_title']; ?></td>
    <td><?php echo $row['from_date']; ?></td>
    <td><?php echo $row['to_date']; ?></td>

    <!-- BOOKING STATUS -->
    <td>
        <?php
        if($row['status'] == "Pending"){
            echo "<span class='badge bg-warning'>Pending</span>";
        } elseif($row['status'] == "Confirmed"){
            echo "<span class='badge bg-success'>Confirmed</span>";
        } else {
            echo "<span class='badge bg-danger'>Cancelled</span>";
        }
        ?>
    </td>

    <!-- PAYMENT STATUS -->
    <td>
        <?php 
        if($row['payment_status'] == "Paid"){
            echo "<span class='badge bg-success'>Paid</span>";
        } else {
            echo "<span class='badge bg-secondary'>Not Paid</span>";
        }
        ?>
    </td>

    <td><?php echo $row['booking_date']; ?></td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='6'>No bookings found.</td></tr>";
}
?>
</table>
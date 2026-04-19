<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

/* ================= UPDATE STATUS ================= */

if(isset($_GET['confirm'])){
    $id = intval($_GET['confirm']);
    $stmt = $conn->prepare("UPDATE bookings SET status='Confirmed' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage-bookings.php");
    exit();
}

if(isset($_GET['cancel'])){
    $id = intval($_GET['cancel']);
    $stmt = $conn->prepare("UPDATE bookings SET status='Cancelled' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage-bookings.php");
    exit();
}
?>

<h2>Manage Bookings</h2>

<table class="table table-bordered mt-4">
<tr>
<th>ID</th>
<th>User</th>
<th>Vehicle</th>
<th>From</th>
<th>To</th>
<th>Status</th>
<th>Booking Date</th>
<th>Action</th>
</tr>

<?php
$sql = "SELECT bookings.*, users.full_name, vehicles.vehicle_title
        FROM bookings
        JOIN users ON bookings.user_id = users.id
        JOIN vehicles ON bookings.vehicle_id = vehicles.id
        ORDER BY bookings.id DESC";

$result = $conn->query($sql);

if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['vehicle_title']; ?></td>
<td><?php echo $row['from_date']; ?></td>
<td><?php echo $row['to_date']; ?></td>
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
<td><?php echo $row['booking_date']; ?></td>
<td>

<?php if($row['status'] == "Pending"){ ?>
    <a href="?confirm=<?php echo $row['id']; ?>" 
       class="btn btn-success btn-sm"
       onclick="return confirm('Confirm this booking?')">
       Confirm
    </a>

    <a href="?cancel=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Cancel this booking?')">
       Cancel
    </a>
<?php } else { ?>
    <span class="text-muted">No Action</span>
<?php } ?>

</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='8'>No Bookings Found</td></tr>";
}
?>

</table>

<?php include(__DIR__ . '/includes/footer.php'); ?>
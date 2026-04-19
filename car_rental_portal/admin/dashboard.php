<?php
include('../includes/config.php');
include('includes/auth.php');
include('includes/header.php');

// ✅ Basic Counts
$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$vehicles = $conn->query("SELECT COUNT(*) as total FROM vehicles")->fetch_assoc()['total'];
$bookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$queries = $conn->query("SELECT COUNT(*) as total FROM contact_queries")->fetch_assoc()['total'];
$brands = $conn->query("SELECT COUNT(*) as total FROM brands")->fetch_assoc()['total'];
$subs = $conn->query("SELECT COUNT(*) as total FROM subscribers")->fetch_assoc()['total'];
$testimonials = $conn->query("SELECT COUNT(*) as total FROM testimonials")->fetch_assoc()['total'];

// ✅ Booking Status Counts
$pending = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Pending'")->fetch_assoc()['total'];
$confirmed = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Confirmed'")->fetch_assoc()['total'];
$cancelled = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Cancelled'")->fetch_assoc()['total'];

// ✅ Total Revenue (Only Paid)
$revenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE payment_status='Paid'")
                ->fetch_assoc()['total'];
$revenue = $revenue ? $revenue : 0;
?>
<h2 class="mb-4">Dashboard</h2>

<div class="row g-4">

    <div class="col-md-3">
        <div class="card text-center bg-success text-white p-4 shadow">
            <h3>₹<?php echo $revenue; ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center bg-warning text-dark p-4 shadow">
            <h3><?php echo $pending; ?></h3>
            <p>Pending Bookings</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center bg-primary text-white p-4 shadow">
            <h3><?php echo $confirmed; ?></h3>
            <p>Confirmed Bookings</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center bg-danger text-white p-4 shadow">
            <h3><?php echo $cancelled; ?></h3>
            <p>Cancelled Bookings</p>
        </div>
    </div>

</div>

<div class="container-fluid">

    <div class="row row-cols-1 row-cols-md-4 g-4 mt-3">

       

        <div class="col">
            <div class="card text-center bg-success text-white shadow h-100 p-4">
                <h3><?php echo $vehicles; ?></h3>
                <p>Total Vehicles</p>
            </div>
        </div>



     <div class="col">
            <div class="card text-center bg-warning text-dark shadow h-100 p-4">
                <h3><?php echo $bookings; ?></h3>
                <p>Total Bookings</p>
            </div>
        </div>

 <div class="col">
            <div class="card text-center bg-primary text-white shadow h-100 p-4">
                <h3><?php echo $users; ?></h3>
                <p>Total Users</p>
            </div>
        </div>

        <div class="col">
            <div class="card text-center bg-danger text-white shadow h-100 p-4">
                <h3><?php echo $queries; ?></h3>
                <p>Total Queries</p>
            </div>
        </div>

    </div>

</div>



<hr class="my-5">

<h4>Recent Bookings</h4>

<table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>User</th>
            <th>Vehicle</th>
            <th>From</th>
            <th>To</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>

<?php
$recent = $conn->query("
    SELECT bookings.*, users.full_name, vehicles.vehicle_title
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN vehicles ON bookings.vehicle_id = vehicles.id
    ORDER BY bookings.id DESC
    LIMIT 5
");

if($recent->num_rows > 0){
    while($row = $recent->fetch_assoc()){
?>
        <tr>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['vehicle_title']; ?></td>
            <td><?php echo $row['from_date']; ?></td>
            <td><?php echo $row['to_date']; ?></td>
            <td>
                <?php
                if($row['status'] == 'Pending'){
                    echo "<span class='badge bg-warning'>Pending</span>";
                } elseif($row['status'] == 'Confirmed'){
                    echo "<span class='badge bg-success'>Confirmed</span>";
                } else {
                    echo "<span class='badge bg-danger'>Cancelled</span>";
                }
                ?>
            </td>
        </tr>
<?php
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>No Bookings Found</td></tr>";
}
?>

    </tbody>
</table>

<?php include('includes/footer.php'); ?>
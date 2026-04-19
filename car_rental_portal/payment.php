<?php
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['booking_id'])){
    header("Location: index.php");
    exit();
}

$booking_id = intval($_GET['booking_id']);
$user_id = $_SESSION['user_id'];
$message = "";

// ✅ Get booking details
$stmt = $conn->prepare("
    SELECT bookings.*, vehicles.price_per_day 
    FROM bookings
    JOIN vehicles ON bookings.vehicle_id = vehicles.id
    WHERE bookings.id = ?
");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    header("Location: index.php");
    exit();
}

// ✅ Calculate total amount
$days = (strtotime($data['to_date']) - strtotime($data['from_date'])) / (60*60*24);
$days = $days + 1;
$amount = $days * $data['price_per_day'];

if(isset($_POST['pay'])){

    $method = $_POST['payment_method'];
    $transaction_id = "TXN" . rand(100000,999999);

    // ✅ Insert payment as PAID
    $stmt = $conn->prepare("
        INSERT INTO payments 
        (booking_id, user_id, payment_method, transaction_id, amount, payment_status)
        VALUES (?, ?, ?, ?, ?, 'Paid')
    ");

    $stmt->bind_param("iissd", $booking_id, $user_id, $method, $transaction_id, $amount);
    $stmt->execute();

    // ✅ Update booking status to Confirmed
    
    $message = "<div class='alert alert-success'>
        Payment Successful! <br>
        Transaction ID: $transaction_id
    </div>";
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-5">
    <h2>Complete Payment</h2>

    <?php echo $message; ?>

    <p><strong>Total Days:</strong> <?php echo $days; ?></p>
    <p><strong>Total Amount:</strong> ₹<?php echo $amount; ?></p>

    <form method="POST">
        <div class="mb-3">
            <label>Select Payment Method</label>
            <select name="payment_method" class="form-control" required>
                <option value="">Select</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Debit Card">Debit Card</option>
                <option value="UPI">UPI</option>
                <option value="Net Banking">Net Banking</option>
            </select>
        </div>

        <button type="submit" name="pay" class="btn btn-success">
            Pay Now
        </button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
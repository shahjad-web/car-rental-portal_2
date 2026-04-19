<?php
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: cars.php");
    exit();
}

$vehicle_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];
$message = "";

// Get today's date
$today = date('Y-m-d');

// Fetch vehicle info
$stmt = $conn->prepare("SELECT vehicle_title, price_per_day FROM vehicles WHERE id = ?");
$stmt->bind_param("i", $vehicle_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: cars.php");
    exit();
}

$vehicle = $result->fetch_assoc();

if(isset($_POST['book'])){

    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $message_text = $_POST['message'];

    // Prevent past date booking
    if($from_date < $today){
        $message = "<div class='alert alert-danger'>You cannot select past dates!</div>";
    }
    elseif($from_date > $to_date){
        $message = "<div class='alert alert-danger'>Invalid date selection!</div>";
    } 
    else {

        $stmt = $conn->prepare("INSERT INTO bookings (user_id, vehicle_id, from_date, to_date, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $user_id, $vehicle_id, $from_date, $to_date, $message_text);

        if($stmt->execute()){
            $booking_id = $stmt->insert_id;
            header("Location: payment.php?booking_id=" . $booking_id);
            exit();
        } else {
            $message = "<div class='alert alert-danger'>Booking Failed!</div>";
        }
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-4">
    <h2>Book: <?php echo $vehicle['vehicle_title']; ?></h2>
    <p><strong>Price Per Day:</strong> ₹<?php echo $vehicle['price_per_day']; ?></p>

    <?php echo $message; ?>

    <form method="POST">

        <div class="mb-3">
            <label>From Date</label>
            <input type="date" 
                   name="from_date" 
                   class="form-control"
                   value="<?php echo $today; ?>"
                   min="<?php echo $today; ?>"
                   required>
        </div>
            <div class="mb-3">
    <label>Total Days</label>
    <input type="text" id="total_days" class="form-control" readonly>
</div>

<div class="mb-3">
    <label>Total Amount (₹)</label>
    <input type="text" id="total_amount" class="form-control" readonly>
</div>




        <div class="mb-3">
            <label>To Date</label>
            <input type="date" 
                   name="to_date" 
                   class="form-control"
                   min="<?php echo $today; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Message (Optional)</label>
            <textarea name="message" class="form-control"></textarea>
        </div>

        <button type="submit" name="book" class="btn btn-primary">
            Confirm Booking
        </button>

    </form>
</div>

<script>
// Prevent To Date earlier than From Date
document.querySelector('input[name="from_date"]').addEventListener('change', function() {
    document.querySelector('input[name="to_date"]').min = this.value;
});
</script>

<script>
const pricePerDay = <?php echo $vehicle['price_per_day']; ?>;

const fromDate = document.querySelector('input[name="from_date"]');
const toDate = document.querySelector('input[name="to_date"]');
const totalDays = document.getElementById('total_days');
const totalAmount = document.getElementById('total_amount');

function calculateTotal() {
    if(fromDate.value && toDate.value) {

        const start = new Date(fromDate.value);
        const end = new Date(toDate.value);

        const diffTime = end - start;
        const diffDays = diffTime / (1000 * 60 * 60 * 24);

        if(diffDays >= 0) {
            totalDays.value = diffDays + 1;
            totalAmount.value = (diffDays + 1) * pricePerDay;
        } else {
            totalDays.value = "";
            totalAmount.value = "";
        }
    }
}

fromDate.addEventListener('change', calculateTotal);
toDate.addEventListener('change', calculateTotal);
</script>

<?php include('includes/footer.php'); ?>
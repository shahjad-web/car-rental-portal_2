<?php
include('../includes/config.php');
include('includes/auth.php');
include('includes/header.php');

if(!isset($_GET['id'])){
    header("Location: manage-vehicles.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch vehicle data
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: manage-vehicles.php");
    exit();
}

$vehicle = $result->fetch_assoc();

$message = "";

// Update vehicle
if(isset($_POST['update'])){

    $title = $_POST['vehicle_title'];
    $price = $_POST['price_per_day'];
    $fuel = $_POST['fuel_type'];
    $year = $_POST['model_year'];
    $seats = $_POST['seating_capacity'];

    $stmt = $conn->prepare("UPDATE vehicles SET vehicle_title=?, price_per_day=?, fuel_type=?, model_year=?, seating_capacity=? WHERE id=?");
    $stmt->bind_param("sdssii", $title, $price, $fuel, $year, $seats, $id);

    if($stmt->execute()){
        $message = "<div class='alert alert-success'>Vehicle Updated Successfully</div>";
    } else {
        $message = "<div class='alert alert-danger'>Update Failed</div>";
    }
}
?>

<div class="main-content">
<h2>Edit Vehicle</h2>

<?php echo $message; ?>

<form method="POST" class="col-md-6">

    <div class="mb-3">
        <label>Vehicle Title</label>
        <input type="text" name="vehicle_title" class="form-control"
               value="<?php echo $vehicle['vehicle_title']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Price Per Day</label>
        <input type="number" name="price_per_day" class="form-control"
               value="<?php echo $vehicle['price_per_day']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Fuel Type</label>
        <select name="fuel_type" class="form-control">
            <option value="Petrol" <?php if($vehicle['fuel_type']=='Petrol') echo 'selected'; ?>>Petrol</option>
            <option value="Diesel" <?php if($vehicle['fuel_type']=='Diesel') echo 'selected'; ?>>Diesel</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Model Year</label>
        <input type="text" name="model_year" class="form-control"
               value="<?php echo $vehicle['model_year']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Seating Capacity</label>
        <input type="number" name="seating_capacity" class="form-control"
               value="<?php echo $vehicle['seating_capacity']; ?>" required>
    </div>

    <button type="submit" name="update" class="btn btn-primary">
        Update Vehicle
    </button>

    <a href="manage-vehicles.php" class="btn btn-secondary">
        Back
    </a>

</form>
</div>

<?php include('includes/footer.php'); ?>
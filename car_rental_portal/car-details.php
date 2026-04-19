<?php
include('includes/config.php');

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: cars.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT vehicles.*, brands.brand_name 
                        FROM vehicles 
                        LEFT JOIN brands ON vehicles.brand_id = brands.id 
                        WHERE vehicles.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: cars.php");
    exit();
}

$row = $result->fetch_assoc();

include('includes/header.php');
include('includes/navbar.php');
?>

<div class="container mt-4">
    <div class="row">

        <div class="col-md-6">
            <img src="uploads/<?php echo $row['image']; ?>" class="img-fluid rounded">
        </div>

        <div class="col-md-6">
            <h2><?php echo $row['vehicle_title']; ?></h2>
            <p><strong>Brand:</strong> <?php echo $row['brand_name']; ?></p>
            <p><strong>Fuel Type:</strong> <?php echo $row['fuel_type']; ?></p>
            <p><strong>Model Year:</strong> <?php echo $row['model_year']; ?></p>
            <p><strong>Seating Capacity:</strong> <?php echo $row['seating_capacity']; ?></p>
            <h4 class="text-success">₹<?php echo $row['price_per_day']; ?> / Day</h4>

            <hr>

            <?php if(isset($_SESSION['user_id'])) { ?>
                <a href="book-car.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
                    Book Now
                </a>
            <?php } else { ?>
                <a href="login.php" class="btn btn-warning">
                    Login to Book
                </a>
            <?php } ?>

        </div>

    </div>
</div>

<?php include('includes/footer.php'); ?>
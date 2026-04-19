<?php
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

// now write SQL query
// ✅ Get Category
$category = $_GET['category'] ?? '';

$where = "WHERE 1";

if($category == 'luxury'){
    $where .= " AND price_per_day >= 8000";
}
elseif($category == 'comfort'){
    $where .= " AND price_per_day >= 4000 AND price_per_day < 8000";
}
elseif($category == 'affordable'){
    $where .= " AND price_per_day < 4000";
}

// ✅ Query
$sql = "SELECT vehicles.*, brands.brand_name 
        FROM vehicles
        LEFT JOIN brands ON vehicles.brand_id = brands.id
        $where
        ORDER BY vehicles.id DESC";

$result = $conn->query($sql);
?>

<div class="container mt-5 mb-5">

    <h2 class="text-center mb-4">Available Cars</h2>

    <!-- ✅ Category Buttons -->
    <div class="text-center mb-5">

        <a href="cars.php"
           class="btn m-2 <?php echo ($category=='') ? 'btn-dark' : 'btn-outline-dark'; ?>">
           All Cars
        </a>

        <a href="cars.php?category=luxury"
           class="btn m-2 <?php echo ($category=='luxury') ? 'btn-dark' : 'btn-outline-dark'; ?>">
           🚗 Luxury
        </a>

        <a href="cars.php?category=comfort"
           class="btn m-2 <?php echo ($category=='comfort') ? 'btn-secondary' : 'btn-outline-secondary'; ?>">
           🛋 Comfort
        </a>

        <a href="cars.php?category=affordable"
           class="btn m-2 <?php echo ($category=='affordable') ? 'btn-success' : 'btn-outline-success'; ?>">
           💰 Affordable
        </a>

    </div>

    <!-- ✅ Vehicle Cards -->
    <div class="row">

    <?php
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
    ?>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">

                <img src="uploads/<?php echo $row['image']; ?>" 
                     class="card-img-top"
                     height="220"
                     style="object-fit: cover;">

                <div class="card-body">

                    <h5 class="card-title">
                        <?php echo htmlspecialchars($row['vehicle_title']); ?>
                    </h5>

                    <p class="text-muted mb-2">
                        Brand: <?php echo htmlspecialchars($row['brand_name']); ?>
                    </p>

                    <p class="mb-2">
                        Fuel: <?php echo $row['fuel_type']; ?><br>
                        Year: <?php echo $row['model_year']; ?><br>
                        Seats: <?php echo $row['seating_capacity']; ?>
                    </p>

                    <h6 class="text-primary fw-bold">
                        ₹<?php echo $row['price_per_day']; ?> / Day
                    </h6>

                    <a href="car-details.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-dark w-100 mt-3">
                        View Details
                    </a>

                </div>
            </div>
        </div>

    <?php
        }
    } else {
        echo "<div class='col-12 text-center'>
                <div class='alert alert-warning'>
                    No vehicles found in this category.
                </div>
              </div>";
    }
    ?>

    </div>

</div>

<?php include('includes/footer.php'); ?>
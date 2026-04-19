<?php 
include('includes/config.php'); 
include('includes/header.php'); 
include('includes/navbar.php'); 
?>

<!-- ================= HERO SECTION ================= -->
<section class="hero-modern text-center text-white d-flex align-items-center" style="
    height: 90vh;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('assets/images/car-bg.jpg') center/cover no-repeat;
">
    <div class="container">
        <h1 class="display-4 fw-bold">Premium Car Rental Experience</h1>
        <p class="lead mt-3">Luxury • Comfort • Affordable Prices</p>
        <a href="cars.php" class="btn btn-primary btn-lg mt-4 px-4">
            Explore Cars
        </a>
    </div>
</section>


<!-- ================= WHY CHOOSE US ================= -->



<!-- ================= LATEST VEHICLES ================= -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Latest Available Cars</h2>

        <div class="row">
            <?php
            $sql = "SELECT vehicles.*, brands.brand_name 
                    FROM vehicles 
                    LEFT JOIN brands ON vehicles.brand_id = brands.id 
                    ORDER BY vehicles.id DESC LIMIT 6";

            $result = $conn->query($sql);

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
            ?>

            <div class="col-md-4 mb-4">
                <div class="card modern-card h-100">
                    <img src="uploads/<?php echo $row['image']; ?>" 
                         class="card-img-top" height="220">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <?php echo $row['vehicle_title']; ?>
                        </h5>

                        <p class="text-muted mb-2">
                            <?php echo $row['brand_name']; ?>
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
                echo "<div class='text-center'>No vehicles available.</div>";
            }
            ?>
        </div>
    </div>
</section>

  <!-- ✅ About Us Section -->
<section class="py-5 bg-light">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">
                <h2 class="mb-3">About Us</h2>
                <p>
                    Welcome to Car Zenith Travels, your trusted partner for safe, 
                    affordable, and comfortable car rentals. We provide a wide range 
                    of vehicles including luxury cars, SUVs, and budget-friendly options.
                </p>
                <p>
                    Our mission is to deliver a smooth booking experience with 
                    transparent pricing and reliable customer support.
                </p>
                <a href="cars.php" class="btn btn-dark mt-2">
                    Explore Our Cars
                </a>
            </div>

            <div class="col-md-6 text-center">
                <img src="assets/images/car-bg.jpg" 
                     class="img-fluid rounded shadow"
                     alt="About Us">
            </div>

        </div>

    </div>
</section>


<?php include('includes/footer.php'); ?>
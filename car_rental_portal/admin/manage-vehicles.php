<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

$message = "";

/* ================= ADD VEHICLE ================= */

if(isset($_POST['add'])){

    $brand_id = $_POST['brand_id'];
    $title = $_POST['vehicle_title'];
    $price = $_POST['price_per_day'];
    $fuel = $_POST['fuel_type'];
    $year = $_POST['model_year'];
    $seats = $_POST['seating_capacity'];

    // Image Upload
    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    if(!empty($image_name)){
        $new_name = time() . "_" . $image_name;
        move_uploaded_file($tmp_name, "../uploads/" . $new_name);

        $stmt = $conn->prepare("INSERT INTO vehicles 
            (brand_id, vehicle_title, price_per_day, fuel_type, model_year, seating_capacity, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("isdssis", 
            $brand_id, $title, $price, $fuel, $year, $seats, $new_name);

        if($stmt->execute()){
            $message = "<div class='alert alert-success'>Vehicle Added Successfully</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error Adding Vehicle</div>";
        }
    }
}

/* ================= DELETE VEHICLE ================= */

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM vehicles WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage-vehicles.php");
    exit();
}
?>

<h2>Manage Vehicles</h2>

<?php echo $message; ?>

<div class="row">

<!-- ADD VEHICLE FORM -->
<div class="col-md-4">
<div class="card p-3">
<h5>Add Vehicle</h5>

<form method="POST" enctype="multipart/form-data">

<div class="mb-2">
<label>Brand</label>
<select name="brand_id" class="form-control" required>
<option value="">Select Brand</option>
<?php
$brands = $conn->query("SELECT * FROM brands");
while($b = $brands->fetch_assoc()){
    echo "<option value='{$b['id']}'>{$b['brand_name']}</option>";
}
?>
</select>
</div>

<div class="mb-2">
<input type="text" name="vehicle_title" class="form-control" placeholder="Vehicle Title" required>
</div>

<div class="mb-2">
<input type="number" step="0.01" name="price_per_day" class="form-control" placeholder="Price Per Day" required>
</div>

<div class="mb-2">
<input type="text" name="fuel_type" class="form-control" placeholder="Fuel Type" required>
</div>

<div class="mb-2">
<input type="text" name="model_year" class="form-control" placeholder="Model Year" required>
</div>

<div class="mb-2">
<input type="number" name="seating_capacity" class="form-control" placeholder="Seating Capacity" required>
</div>

<div class="mb-2">
<label>Vehicle Image</label>
<input type="file" name="image" class="form-control" required>
</div>

<button type="submit" name="add" class="btn btn-primary w-100">Add Vehicle</button>

</form>
</div>
</div>

<!-- VEHICLE LIST -->
<div class="col-md-8">
<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Brand</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php
$sql = "SELECT vehicles.*, brands.brand_name 
        FROM vehicles 
        LEFT JOIN brands ON vehicles.brand_id = brands.id
        ORDER BY vehicles.id DESC";

$result = $conn->query($sql);

if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
?>





<tr>
<td><?php echo $row['id']; ?></td>
<td>
<img src="../uploads/<?php echo $row['image']; ?>" width="80">
</td>
<td><?php echo $row['vehicle_title']; ?></td>
<td><?php echo $row['brand_name']; ?></td>
<td>₹<?php echo $row['price_per_day']; ?></td>
<td>


<td>
    <a href="edit-vehicle.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="?delete=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Delete this vehicle?')">
       Delete
    </a>
</td>


</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='6'>No Vehicles Found</td></tr>";
}
?>

</table>
</div>

</div>

<?php include(__DIR__ . '/includes/footer.php'); ?>



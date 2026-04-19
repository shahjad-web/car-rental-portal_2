<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

$message = "";

/* ADD BRAND */
if(isset($_POST['add'])){

    $brand_name = trim($_POST['brand_name']);

    if(!empty($brand_name)){
        $stmt = $conn->prepare("INSERT INTO brands (brand_name) VALUES (?)");
        $stmt->bind_param("s", $brand_name);

        if($stmt->execute()){
            $message = "<div class='alert alert-success'>Brand Added Successfully</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error Adding Brand</div>";
        }
    }
}

/* DELETE BRAND */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM brands WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage-brands.php");
    exit();
}
?>

<h2>Manage Vehicle Brands</h2>

<?php echo $message; ?>

<div class="row">

    <!-- Add Brand -->
    <div class="col-md-4">
        <div class="card p-3">
            <h5>Add Brand</h5>
            <form method="POST">
                <div class="mb-3">
                    <input type="text" name="brand_name" class="form-control" placeholder="Brand Name" required>
                </div>
                <button type="submit" name="add" class="btn btn-primary w-100">Add Brand</button>
            </form>
        </div>
    </div>

    <!-- Brand List -->
    <div class="col-md-8">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
                <th>Action</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM brands ORDER BY id DESC");

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
            ?>

            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['brand_name']; ?></td>
                <td>
                    <a href="?delete=<?php echo $row['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this brand?')">
                       Delete
                    </a>
                </td>
            </tr>

            <?php
                }
            } else {
                echo "<tr><td colspan='3'>No Brands Found</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

<?php include(__DIR__ . '/includes/footer.php'); ?>
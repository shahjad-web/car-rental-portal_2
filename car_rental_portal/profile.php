<?php
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if(isset($_POST['update'])){

    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $country = $_POST['country'];

    $stmt = $conn->prepare("UPDATE users SET full_name=?, phone=?, address=?, city=?, country=? WHERE id=?");
    $stmt->bind_param("sssssi", $full_name, $phone, $address, $city, $country, $user_id);

    if($stmt->execute()){
        $message = "<div class='alert alert-success'>Profile Updated Successfully</div>";
    } else {
        $message = "<div class='alert alert-danger'>Update Failed</div>";
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-4">
    <h2>My Profile</h2>
    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email (Cannot Change)</label>
            <input type="email" value="<?php echo $user['email']; ?>" class="form-control" disabled>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control"><?php echo $user['address']; ?></textarea>
        </div>

        <div class="mb-3">
            <label>City</label>
            <input type="text" name="city" value="<?php echo $user['city']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Country</label>
            <input type="text" name="country" value="<?php echo $user['country']; ?>" class="form-control">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Profile</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
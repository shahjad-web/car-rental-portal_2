<?php
include('includes/config.php');

$message = "";

if(isset($_POST['subscribe'])){

    $email = trim($_POST['email']);

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "<div class='alert alert-danger'>Invalid Email Address!</div>";
    } else {

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM subscribers WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $message = "<div class='alert alert-warning'>You are already subscribed!</div>";
        } else {

            $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
            $stmt->bind_param("s", $email);

            if($stmt->execute()){
                $message = "<div class='alert alert-success'>Subscribed Successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Something went wrong!</div>";
            }
        }
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-5">
    <h2 class="text-center">Subscribe to Our Newsletter</h2>

    <?php echo $message; ?>

    <form method="POST" class="col-md-6 mx-auto mt-4">

        <div class="mb-3">
            <input type="email" 
                   name="email" 
                   class="form-control" 
                   placeholder="Enter your email address" 
                   required>
        </div>

        <button type="submit" 
                name="subscribe" 
                class="btn btn-primary w-100">
            Subscribe
        </button>

    </form>
</div>

<?php include('includes/footer.php'); ?>
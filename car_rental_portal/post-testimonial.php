<?php
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['submit'])){

    $user_id = $_SESSION['user_id'];
    $text = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO testimonials (user_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $text);

    if($stmt->execute()){
        $message = "<div class='alert alert-success'>Testimonial Submitted (Waiting for Admin Approval)</div>";
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-4">
    <h2>Post Testimonial</h2>
    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Your Experience</label>
            <textarea name="message" class="form-control" required></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Submit</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
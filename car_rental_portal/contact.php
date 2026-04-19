<?php
include('includes/config.php');

$message = "";

if(isset($_POST['send'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $msg = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO contact_queries (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $msg);

    if($stmt->execute()){
        $message = "<div class='alert alert-success'>Your message has been sent successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Something went wrong!</div>";
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-4">
    <h2>Contact Us</h2>

    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Your Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Your Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" required></textarea>
        </div>

        <button type="submit" name="send" class="btn btn-primary">Send Message</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
<?php
include('includes/config.php');

$message = "";

// If user submits testimonial
if(isset($_POST['submit_testimonial'])){

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $testimonial = trim($_POST['testimonial']);

    if(!empty($testimonial)){

        $stmt = $conn->prepare("INSERT INTO testimonials (user_id, message, status) VALUES (?, ?, 'Inactive')");
        $stmt->bind_param("is", $user_id, $testimonial);

        if($stmt->execute()){
            $message = "<div class='alert alert-success'>Thank you! Your testimonial is waiting for admin approval.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Something went wrong!</div>";
        }
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-5 mb-5">

    <h2 class="text-center mb-4">Customer Testimonials</h2>

    <?php echo $message; ?>

    <!-- ✅ Feedback Form -->
    <?php if(isset($_SESSION['user_id'])) { ?>

        <div class="card mb-5">
            <div class="card-body">
                <h5>Leave Your Feedback</h5>
                <form method="POST">
                    <div class="mb-3">
                        <textarea name="testimonial" class="form-control" rows="4" placeholder="Write your experience..." required></textarea>
                    </div>
                    <button type="submit" name="submit_testimonial" class="btn btn-primary">
                        Submit Feedback
                    </button>
                </form>
            </div>
        </div>

    <?php } else { ?>

        <div class="alert alert-info text-center">
            Please <a href="login.php">Login</a> to submit your feedback.
        </div>

    <?php } ?>

    <!-- ✅ Show Active Testimonials -->

    <div class="row">

    <?php
    $sql = "SELECT testimonials.message, testimonials.created_at, users.full_name 
            FROM testimonials 
            JOIN users ON testimonials.user_id = users.id 
            WHERE testimonials.status = 'Active'
            ORDER BY testimonials.id DESC";

    $result = $conn->query($sql);

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
    ?>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p>"<?php echo htmlspecialchars($row['message']); ?>"</p>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>- <?php echo htmlspecialchars($row['full_name']); ?></strong>
                        <small class="text-muted">
                            <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>

    <?php
        }
    } else {
        echo "<div class='col-12 text-center'>
                <div class='alert alert-warning'>
                    No testimonials available yet.
                </div>
              </div>";
    }
    ?>

    </div>

</div>

<?php include('includes/footer.php'); ?>
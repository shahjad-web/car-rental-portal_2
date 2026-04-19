<?php
include('includes/config.php');

$message = "";

if(isset($_POST['reset'])){

    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows == 1){

        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $update->bind_param("ss", $hashed, $email);

        if($update->execute()){
            $message = "<div class='alert alert-success'>Password Reset Successfully! <a href='login.php'>Login</a></div>";
        }

    } else {
        $message = "<div class='alert alert-danger'>Email not found!</div>";
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-4">
    <h2>Forgot Password</h2>

    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Registered Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>

        <button type="submit" name="reset" class="btn btn-warning">Reset Password</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
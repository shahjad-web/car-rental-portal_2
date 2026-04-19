<?php
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if(isset($_POST['change'])){

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if(password_verify($current, $result['password'])){

        $new_hash = password_hash($new, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $update->bind_param("si", $new_hash, $user_id);

        if($update->execute()){
            $message = "<div class='alert alert-success'>Password Changed Successfully</div>";
        }

    } else {
        $message = "<div class='alert alert-danger'>Current Password Incorrect</div>";
    }
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/navbar.php'); ?>

<div class="container mt-4">
    <h2>Change Password</h2>
    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>

        <button type="submit" name="change" class="btn btn-warning">Change Password</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
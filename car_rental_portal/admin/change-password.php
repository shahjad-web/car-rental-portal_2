<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

$message = "";

if(isset($_POST['change'])){

    $admin_id = $_SESSION['admin_id'];
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];

    $stmt = $conn->prepare("SELECT password FROM admin WHERE id=?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if(password_verify($current, $result['password'])){

        $new_hash = password_hash($new, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE admin SET password=? WHERE id=?");
        $update->bind_param("si", $new_hash, $admin_id);
        $update->execute();

        $message = "<div class='alert alert-success'>Password Changed Successfully</div>";

    } else {
        $message = "<div class='alert alert-danger'>Current Password Incorrect</div>";
    }
}
?>

<h2>Change Admin Password</h2>

<?php echo $message; ?>

<form method="POST" class="col-md-4">

<div class="mb-3">
<label>Current Password</label>
<input type="password" name="current_password" class="form-control" required>
</div>

<div class="mb-3">
<label>New Password</label>
<input type="password" name="new_password" class="form-control" required>
</div>

<button type="submit" name="change" class="btn btn-warning">
Change Password
</button>

</form>

<?php include(__DIR__ . '/includes/footer.php'); ?>
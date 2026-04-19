<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

/* DELETE USER */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage-users.php");
    exit();
}
?>

<h2>Manage Users</h2>

<table class="table table-bordered mt-4">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Register Date</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");

if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['reg_date']; ?></td>
<td>
<a href="?delete=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this user?')">
Delete
</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='6'>No Users Found</td></tr>";
}
?>

</table>

<?php include(__DIR__ . '/includes/footer.php'); ?>
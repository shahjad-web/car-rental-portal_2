<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

/* DELETE SUBSCRIBER */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM subscribers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage-subscribers.php");
    exit();
}
?>

<h2>Manage Subscribers</h2>

<table class="table table-bordered mt-4">
<tr>
<th>ID</th>
<th>Email</th>
<th>Subscribed At</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM subscribers ORDER BY id DESC");

if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['subscribed_at']; ?></td>
<td>
<a href="?delete=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this subscriber?')">
Delete
</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='4'>No Subscribers Found</td></tr>";
}
?>

</table>

<?php include(__DIR__ . '/includes/footer.php'); ?>
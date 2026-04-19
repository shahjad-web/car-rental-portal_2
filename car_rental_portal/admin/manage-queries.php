<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

/* DELETE QUERY */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM contact_queries WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage-queries.php");
    exit();
}
?>

<h2>Manage Contact Queries</h2>

<table class="table table-bordered mt-4">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM contact_queries ORDER BY id DESC");

if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['created_at']; ?></td>
<td>
<a href="?delete=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this query?')">
Delete
</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='7'>No Queries Found</td></tr>";
}
?>

</table>

<?php include(__DIR__ . '/includes/footer.php'); ?>
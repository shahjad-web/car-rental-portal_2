<?php
include(__DIR__ . '/../includes/config.php');
include(__DIR__ . '/includes/auth.php');
include(__DIR__ . '/includes/header.php');

/* ===== ACTIVATE ===== */
if(isset($_GET['activate'])){
    $id = intval($_GET['activate']);
    $stmt = $conn->prepare("UPDATE testimonials SET status='Active' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage-testimonials.php");
    exit();
}

/* ===== DEACTIVATE ===== */
if(isset($_GET['deactivate'])){
    $id = intval($_GET['deactivate']);
    $stmt = $conn->prepare("UPDATE testimonials SET status='Inactive' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage-testimonials.php");
    exit();
}
?>

<h2>Manage Testimonials</h2>

<table class="table table-bordered mt-4">
<tr>
<th>ID</th>
<th>User</th>
<th>Message</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$sql = "SELECT testimonials.*, users.full_name
        FROM testimonials
        JOIN users ON testimonials.user_id = users.id
        ORDER BY testimonials.id DESC";

$result = $conn->query($sql);

if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['message']; ?></td>
<td>
<?php
if($row['status'] == "Active"){
    echo "<span class='badge bg-success'>Active</span>";
} else {
    echo "<span class='badge bg-warning'>Inactive</span>";
}
?>
</td>
<td>

<?php if($row['status'] == "Inactive"){ ?>
    <a href="?activate=<?php echo $row['id']; ?>" 
       class="btn btn-success btn-sm">
       Activate
    </a>
<?php } else { ?>
    <a href="?deactivate=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm">
       Deactivate
    </a>
<?php } ?>

</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='5'>No Testimonials Found</td></tr>";
}
?>

</table>

<?php include(__DIR__ . '/includes/footer.php'); ?>
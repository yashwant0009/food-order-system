<?php

include '../config/db.php';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM customers
     ORDER BY customer_id DESC"
);

?>

<div class="content">

<div class="container-fluid">

<h2 class="mb-4">Customers</h2>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Address</th>
<th>Registered On</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($query)>0){

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $row['customer_id']; ?></td>

<td><?= htmlspecialchars($row['full_name']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= htmlspecialchars($row['phone']); ?></td>

<td><?= htmlspecialchars($row['address']); ?></td>

<td><?= $row['created_at']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" class="text-center">

No Customers Found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
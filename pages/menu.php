<?php

include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (isset($_GET['added'])) {
    echo "<script>alert('✅ Item added to cart successfully!');</script>";
}

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM foods
     WHERE status='Available'
     ORDER BY food_id DESC"
);

?>

<div class="container py-5">

<h2 class="text-center mb-5">

Our Menu

</h2>

<div class="row">

<?php

if(mysqli_num_rows($query)>0)
{

while($food=mysqli_fetch_assoc($query))
{

?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="card shadow h-100">

<?php if($food['image']!=""){ ?>

<img
src="../assets/uploads/foods/<?= htmlspecialchars($food['image']); ?>"
class="card-img-top"
style="height:220px;object-fit:cover;">

<?php } ?>

<div class="card-body">

<h4>

<?= htmlspecialchars($food['food_name']); ?>

</h4>

<p>

<?= htmlspecialchars(substr($food['description'],0,100)); ?>...

</p>

<h5 class="text-success">

₹ <?= number_format($food['price'],2); ?>

</h5>

<div class="d-grid gap-2">

<a
href="food-details.php?id=<?= $food['food_id']; ?>"
class="btn btn-primary">

View Details

</a>

<a
href="add-to-cart.php?food_id=<?= $food['food_id']; ?>"
class="btn btn-success">

🛒 Add To Cart

</a>

</div>

</div>

</div>

</div>
<?php

}

}
else
{

?>

<div class="col-12">

<div class="alert alert-warning text-center">

No Food Available.

</div>

</div>

<?php

}

?>

</div>

</div>

<?php

include '../includes/footer.php';

?>

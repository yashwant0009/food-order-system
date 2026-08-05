<?php

include 'config/db.php';
include 'includes/session.php';

$query = "SELECT * FROM foods WHERE status='Available' ORDER BY food_id DESC";
$result = mysqli_query($conn, $query);

?>

<?php include 'includes/header.php'; ?>

<?php include 'includes/navbar.php'; ?>


<!-- Hero Section -->

<div class="bg-warning py-5 text-center">

    <h1 class="fw-bold">
        Welcome To Online Food Ordering
    </h1>

    <p>
        Order Your Favourite Food Online
    </p>

</div>


<!-- Food Section -->

<div class="container my-5">

<h2 class="text-center mb-4">
Popular Foods
</h2>


<div class="row">


<?php

if(mysqli_num_rows($result)>0)
{

while($food=mysqli_fetch_assoc($result))
{

?>


<div class="col-md-4 mb-4">

<div class="card h-100 shadow">


<?php

if(!empty($food['image']))
{

?>

<img
src="assets/uploads/foods/<?php echo $food['image']; ?>"
class="card-img-top"
style="height:220px;object-fit:cover;">

<?php

}

?>


<div class="card-body">


<h4>
<?php echo htmlspecialchars($food['food_name']); ?>
</h4>


<p>
<?php echo htmlspecialchars($food['description']); ?>
</p>


<h5 class="text-success">

₹ <?php echo number_format($food['price'],2); ?>

</h5>


<a 
href="cart.php?food_id=<?php echo $food['food_id']; ?>"
class="btn btn-primary w-100">

Add To Cart

</a>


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

No Food Available

</div>

</div>


<?php

}

?>


</div>

</div>


<?php include 'includes/footer.php'; ?>
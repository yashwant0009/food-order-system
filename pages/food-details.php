<?php

include '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = mysqli_prepare(
    $conn,
    "SELECT foods.*, categories.category_name
     FROM foods
     INNER JOIN categories
     ON foods.category_id = categories.category_id
     WHERE foods.food_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Food Not Found");
}

$food = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($food['food_name']); ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container py-5">


<a href="menu.php" class="btn btn-secondary mb-4">
← Back to Menu
</a>


<div class="card shadow">


<div class="row g-0">


<div class="col-md-5">


<?php if (!empty($food['image'])) { ?>


<img
src="../assets/uploads/foods/<?= htmlspecialchars($food['image']); ?>"
class="img-fluid rounded-start"
style="height:100%;object-fit:cover;">


<?php } else { ?>


<div class="p-5 text-center text-muted">
No Image
</div>


<?php } ?>


</div>



<div class="col-md-7">


<div class="card-body">


<h2>
<?= htmlspecialchars($food['food_name']); ?>
</h2>


<p class="text-muted">

Category :
<strong>
<?= htmlspecialchars($food['category_name']); ?>
</strong>

</p>



<h3 class="text-success">

₹ <?= number_format($food['price'],2); ?>

</h3>


<hr>


<p>

<?= nl2br(htmlspecialchars($food['description'])); ?>

</p>



<div class="mt-4">


<label class="form-label">
Quantity
</label>


<input
type="number"
value="1"
min="1"
class="form-control w-25">


</div>



<div class="mt-4">


<a
href="add-to-cart.php?food_id=<?= $food['food_id']; ?>"
class="btn btn-success btn-lg">

🛒 Add To Cart

</a>


</div>


</div>


</div>


</div>


</div>


</div>


</body>

</html>
<?php

include '../../config/db.php';
include '../includes/functions.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("Invalid Food ID");
}

$stmt = mysqli_prepare($conn,
"SELECT * FROM foods WHERE food_id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){
    die("Food Not Found");
}

$food = mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD']=="POST"){

    $food_name = clean($_POST['food_name']);
    $category_id = intval($_POST['category_id']);
    $description = clean($_POST['description']);
    $price = $_POST['price'];
    $status = $_POST['status'];

    $image = $food['image'];

    if(isset($_FILES['image']) && $_FILES['image']['error']==0){

        $newImage = uploadImage($_FILES['image'],'foods');

        if($newImage!==false){

            deleteImage('foods',$image);

            $image = $newImage;

        }

    }

    $stmt = mysqli_prepare($conn,
    "UPDATE foods
    SET category_id=?,
        food_name=?,
        description=?,
        price=?,
        image=?,
        status=?
    WHERE food_id=?");

    mysqli_stmt_bind_param(
        $stmt,
        "issdssi",
        $category_id,
        $food_name,
        $description,
        $price,
        $image,
        $status,
        $id
    );

    if(mysqli_stmt_execute($stmt)){

        header("Location: ../foods.php");
        exit;

    }

}

$categories = mysqli_query($conn,
"SELECT * FROM categories
WHERE status='Active'
ORDER BY category_name ASC");

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/topbar.php';

?>

<div class="content">

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning">

<h4>Edit Food</h4>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Food Name</label>

<input
type="text"
name="food_name"
class="form-control"
value="<?= htmlspecialchars($food['food_name']); ?>"
required>

</div>

<div class="mb-3">

<label>Category</label>

<select
name="category_id"
class="form-select"
required>

<?php

while($cat=mysqli_fetch_assoc($categories))
{

?>

<option
value="<?= $cat['category_id']; ?>"
<?= ($cat['category_id']==$food['category_id']) ? 'selected' : ''; ?>>

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php

}

?>

</select>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"
required><?= htmlspecialchars($food['description']); ?></textarea>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="<?= $food['price']; ?>"
required>

</div>

<div class="mb-3">

<label>Current Image</label>

<br>

<?php if($food['image']!=""){ ?>

<img
src="../../assets/uploads/foods/<?= $food['image']; ?>"
width="120"
class="rounded mb-3">

<?php } ?>

<input
type="file"
name="image"
class="form-control">

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option
value="Available"
<?= ($food['status']=="Available")?'selected':''; ?>>

Available

</option>

<option
value="Unavailable"
<?= ($food['status']=="Unavailable")?'selected':''; ?>>

Unavailable

</option>

</select>

</div>

<button
class="btn btn-success">

Update Food

</button>

<a
href="../foods.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php

include '../includes/footer.php';

?>
<?php

include '../config/db.php';
include '../includes/session.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM customers
     WHERE customer_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $update = mysqli_prepare(
        $conn,
        "UPDATE customers
         SET full_name=?,
             email=?,
             phone=?,
             address=?
         WHERE customer_id=?"
    );

    mysqli_stmt_bind_param(
        $update,
        "ssssi",
        $full_name,
        $email,
        $phone,
        $address,
        $customer_id
    );

    if(mysqli_stmt_execute($update)){
        echo "<script>alert('Profile Updated Successfully');window.location='profile.php';</script>";
        exit;
    }else{
        echo "<div class='alert alert-danger'>Update Failed.</div>";
    }

}

?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>My Profile</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">Full Name</label>

<input
type="text"
name="full_name"
class="form-control"
value="<?= htmlspecialchars($user['full_name']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($user['email']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($user['phone']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Address</label>

<textarea
name="address"
class="form-control"
rows="4"
required><?= htmlspecialchars($user['address']); ?></textarea>

</div>

<button
type="submit"
name="update"
class="btn btn-success">

Update Profile

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>
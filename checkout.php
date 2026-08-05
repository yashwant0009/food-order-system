<?php

include 'config/db.php';
include 'includes/session.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

/* Customer Details */

$userQuery = mysqli_prepare(
    $conn,
    "SELECT full_name, email, phone, address
     FROM customers
     WHERE customer_id=?"
);

mysqli_stmt_bind_param($userQuery, "i", $customer_id);
mysqli_stmt_execute($userQuery);
$userResult = mysqli_stmt_get_result($userQuery);
$user = mysqli_fetch_assoc($userResult);

/* Cart Details */

$cartQuery = mysqli_prepare(
    $conn,
    "SELECT
        cart.cart_id,
        cart.food_id,
        cart.quantity,
        foods.food_name,
        foods.price,
        foods.image
    FROM cart
    INNER JOIN foods
        ON cart.food_id = foods.food_id
    WHERE cart.customer_id=?"
);

mysqli_stmt_bind_param($cartQuery, "i", $customer_id);
mysqli_stmt_execute($cartQuery);

$cartResult = mysqli_stmt_get_result($cartQuery);

$total = 0;

?>

<div class="container py-5">

<div class="row">

<!-- Customer Details -->

<div class="col-lg-7">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Delivery Details</h4>

</div>

<div class="card-body">

<form action="pages/place-order.php" method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($user['full_name']); ?>"
readonly>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
class="form-control"
value="<?= htmlspecialchars($user['email']); ?>"
readonly>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($user['phone']); ?>"
readonly>

</div>

<div class="mb-3">

<label>Delivery Address</label>

<textarea
name="address"
rows="4"
class="form-control"
required><?= htmlspecialchars($user['address']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Payment Method

</label>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="payment_method"
value="Cash on Delivery"
checked
onclick="document.getElementById('upiBox').style.display='none';">

<label class="form-check-label">

Cash On Delivery

</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="payment_method"
value="Online Payment"
onclick="document.getElementById('upiBox').style.display='block';">

<label class="form-check-label">

UPI Payment

</label>

</div>

</div>

<div
id="upiBox"
style="display:none;">

<div class="card border-success">

<div class="card-body text-center">

<h5>Scan QR Code</h5>

<img
src="assets/images/upi-qr.png"
width="220"
class="img-fluid mb-3">

<p>

UPI ID :
<strong>

Eathealthy@oksbi

</strong>
</p>

<p class="text-danger">

After Payment click Place Order.

</p>

</div>

</div>

</div>
<h4 class="mt-4">

Order Summary

</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>Food</th>

<th>Qty</th>

<th>Total</th>

</tr>

</thead>

<tbody>

<?php

while($item=mysqli_fetch_assoc($cartResult))
{

$subTotal=$item['price']*$item['quantity'];

$total += $subTotal;

?>

<tr>

<td>

<?= htmlspecialchars($item['food_name']); ?>

</td>

<td>

<?= $item['quantity']; ?>

</td>

<td>

₹ <?= number_format($subTotal,2); ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<h3 class="text-end">

Grand Total :

<span class="text-success">

₹ <?= number_format($total,2); ?>

</span>

</h3>

<input
type="hidden"
name="grand_total"
value="<?= $total; ?>">

<div class="form-check mt-3">

<input
class="form-check-input"
type="checkbox"
required>

<label class="form-check-label">

I confirm my delivery address and payment method.

</label>

</div>

<button
type="submit"
class="btn btn-success btn-lg w-100 mt-3">

Place Order

</button>
</form>

</div>

</div>

</div>

<div class="col-lg-5">

<div class="alert alert-warning">

<h5>Payment Information</h5>

<ul>

<li>Cash On Delivery available.</li>

<li>UPI Payment available.</li>

<li>Delivery within 30-45 minutes.</li>

<li>Please keep your phone reachable.</li>

</ul>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
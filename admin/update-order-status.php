<?php

include '../config/db.php';

include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

if(!isset($_GET['id']))
{
    header("Location: orders.php");
    exit;
}

$order_id = intval($_GET['id']);

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        order_id,
        order_status
    FROM orders
    WHERE order_id=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $order_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0)
{
    die("Order Not Found");
}

$order = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{

    $status = $_POST['order_status'];

    $update = mysqli_prepare(
        $conn,
        "UPDATE orders
        SET order_status=?
        WHERE order_id=?"
    );

    mysqli_stmt_bind_param(
        $update,
        "si",
        $status,
        $order_id
    );

    if(mysqli_stmt_execute($update))
{

    if($status == "Delivered")
    {
        mysqli_query(
            $conn,
            "UPDATE orders
             SET payment_status='Paid'
             WHERE order_id=$order_id"
        );

        mysqli_query(
            $conn,
            "UPDATE payments
             SET payment_status='Success'
             WHERE order_id=$order_id"
        );
    }

    header("Location: orders.php");
    exit;

}

}

?>

<div class="content">

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>

Update Order Status

</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">

Current Status

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($order['order_status']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

New Status

</label>

<select
name="order_status"
class="form-select"
required>

<option value="Pending">

Pending

</option>

<option value="Preparing">

Preparing

</option>

<option value="Out for Delivery">

Out for Delivery

</option>

<option value="Delivered">

Delivered

</option>

<option value="Cancelled">

Cancelled

</option>

</select>
</div>

<div class="d-flex gap-2">

<button
type="submit"
name="update"
class="btn btn-success">

Update Status

</button>

<a
href="orders.php"
class="btn btn-secondary">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>

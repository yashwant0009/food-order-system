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

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        cart.cart_id,
        cart.quantity,
        foods.food_name,
        foods.price,
        foods.image
     FROM cart
     INNER JOIN foods
        ON cart.food_id = foods.food_id
     WHERE cart.customer_id = ?
     ORDER BY cart.added_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total = 0;

?>


$total = 0;

?>

<div class="container py-5">

    <h2 class="mb-4">🛒 My Cart</h2>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>Image</th>
                        <th>Food</th>
                        <th>Price</th>
                        <th width="180">Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)) {

                        $subTotal = $row['price'] * $row['quantity'];
                        $total += $subTotal;

                    ?>

                        <tr>

                            <td width="120">

                                <?php if (!empty($row['image'])) { ?>

                                    <img
                                        src="assets/uploads/foods/<?= htmlspecialchars($row['image']); ?>"
                                        width="90"
                                        height="90"
                                        style="object-fit:cover;border-radius:8px;">

                                <?php } else { ?>

                                    <span class="text-muted">No Image</span>

                                <?php } ?>

                            </td>

                            <td>
                                <?= htmlspecialchars($row['food_name']); ?>
                            </td>

                            <td>
                                ₹ <?= number_format($row['price'], 2); ?>
                            </td>

                            <td>

                                <form action="pages/update-cart.php" method="POST" class="d-flex">

                                    <input
                                        type="hidden"
                                        name="cart_id"
                                        value="<?= $row['cart_id']; ?>">

                                    <input
                                        type="number"
                                        name="quantity"
                                        value="<?= $row['quantity']; ?>"
                                        min="1"
                                        class="form-control form-control-sm me-2"
                                        style="width:80px;">

                                    <button
                                        type="submit"
                                        class="btn btn-primary btn-sm">

                                        Update

                                    </button>

                                </form>

                            </td>

                            <td>
                                ₹ <?= number_format($subTotal, 2); ?>
                            </td>

                            <td>

                                <a
                                    href="pages/remove-cart.php?id=<?= $row['cart_id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Remove this item?');">

                                    Remove

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <div class="text-end mt-4">

            <h3>

                Grand Total :
                <span class="text-success">

                    ₹ <?= number_format($total, 2); ?>

                </span>

            </h3>

            <a
                href="checkout.php"
                class="btn btn-success btn-lg mt-3">

                Proceed To Checkout

            </a>

        </div>

    <?php } else { ?>

        <div class="alert alert-info">

            Your cart is empty.

        </div>

        <a
            href="pages/menu.php"
            class="btn btn-primary">

            Browse Menu

        </a>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>
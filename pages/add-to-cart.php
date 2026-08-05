<?php


include '../config/db.php';
include '../includes/session.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['food_id'])) {
    header("Location: menu.php");
    exit;
}

$food_id = intval($_GET['food_id']);
$customer_id = $_SESSION['customer_id'];


// Check food exists

$stmt = mysqli_prepare(
    $conn,
    "SELECT food_id FROM foods WHERE food_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $food_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) == 0) {

    die("Food does not exist. Food ID: " . $food_id);

}


// Check existing cart item

$stmt = mysqli_prepare(
    $conn,
    "SELECT cart_id, quantity 
     FROM cart 
     WHERE customer_id = ? 
     AND food_id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $customer_id,
    $food_id
);

mysqli_stmt_execute($stmt);

$cartResult = mysqli_stmt_get_result($stmt);



if (mysqli_num_rows($cartResult) > 0) {


    $cart = mysqli_fetch_assoc($cartResult);

    $quantity = $cart['quantity'] + 1;


    $update = mysqli_prepare(
        $conn,
        "UPDATE cart 
         SET quantity = ?
         WHERE cart_id = ?"
    );


    mysqli_stmt_bind_param(
        $update,
        "ii",
        $quantity,
        $cart['cart_id']
    );


    mysqli_stmt_execute($update);



} else {


    $insert = mysqli_prepare(
        $conn,
        "INSERT INTO cart
        (customer_id, food_id, quantity, added_at)
        VALUES (?, ?, 1, NOW())"
    );


    mysqli_stmt_bind_param(
        $insert,
        "ii",
        $customer_id,
        $food_id
    );


  if (!mysqli_stmt_execute($insert)) {

    die("Error : " . mysqli_error($conn));

}
}


// Redirect to cart

header("Location: menu.php?added=1");
exit;

?>
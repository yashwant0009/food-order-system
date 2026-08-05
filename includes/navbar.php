<?php

include_once(__DIR__ . '/session.php');

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="/online_food_ordering/index.php">
🍔 Food Ordering
</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbar">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbar">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/pages/menu.php">
Menu
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/pages/about.php">
About
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/pages/contact.php">
Contact
</a>
</li>

<?php if(isset($_SESSION['customer_id'])) { ?>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/cart.php">
🛒 Cart
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/customer/orders.php">
My Orders
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/customer/profile.php">
My Profile
</a>
</li>

<li class="nav-item">
<a class="nav-link text-warning" href="/online_food_ordering/logout.php">
Logout
</a>
</li>

<?php } else { ?>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/login.php">
Login
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/online_food_ordering/register.php">
Register
</a>
</li>

<?php } ?>

</ul>

</div>

</div>

</nav>
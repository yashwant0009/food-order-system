<?php

include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

?>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold text-primary">
            About Our Restaurant
        </h1>

        <p class="text-muted">
            Fresh Food • Fast Delivery • Best Quality
        </p>

    </div>

    <div class="row align-items-center">

        <div class="col-lg-6">

            <img src="../assets/images/restaurant.jpg"
                 class="img-fluid rounded shadow"
                 alt="Restaurant">

        </div>

        <div class="col-lg-6">

            <h2 class="mb-3">
                Welcome to Food Ordering System
            </h2>

            <p>
                We are committed to serving delicious, fresh, and hygienic food
                prepared with high-quality ingredients. Our goal is to provide
                customers with an easy online food ordering experience and
                quick doorstep delivery.
            </p>

            <p>
                Whether you're craving pizza, burgers, Chinese, or Indian cuisine,
                we have a variety of tasty dishes to satisfy every appetite.
            </p>

            <a href="menu.php" class="btn btn-success mt-3">
                Order Now
            </a>

        </div>

    </div>

    <hr class="my-5">

    <div class="row text-center">

        <div class="col-md-4">

            <div class="card shadow p-4">

                <h2 class="text-primary">
                    🍔
                </h2>

                <h4>Fresh Food</h4>

                <p>
                    Prepared with fresh ingredients and served with quality.
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow p-4">

                <h2 class="text-success">
                    🚚
                </h2>

                <h4>Fast Delivery</h4>

                <p>
                    Quick and reliable delivery right to your doorstep.
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow p-4">

                <h2 class="text-danger">
                    ⭐
                </h2>

                <h4>Best Quality</h4>

                <p>
                    Customer satisfaction is always our top priority.
                </p>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
<?php

include '../config/db.php';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

$query = "
SELECT foods.*, categories.category_name
FROM foods
INNER JOIN categories
ON foods.category_id = categories.category_id
ORDER BY food_id DESC
";

$result = mysqli_query($conn, $query);

?>

<div class="content">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Food Management</h2>

            <a href="food/add.php" class="btn btn-primary">
                Add Food
            </a>

        </div>

        <div class="card shadow">

            <div class="card-body">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>
                            <th>Image</th>
                            <th>Food Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th width="170">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if (mysqli_num_rows($result) > 0) {

                            while ($row = mysqli_fetch_assoc($result)) {

                        ?>

                                <tr>

                                    <td><?= $row['food_id']; ?></td>

                                    <td>

                                        <?php

                                        if (!empty($row['image'])) {

                                        ?>

                                            <img src="../assets/uploads/foods/<?= $row['image']; ?>"
                                                width="80"
                                                height="80"
                                                style="object-fit:cover;border-radius:8px;">

                                        <?php

                                        } else {

                                            echo "No Image";

                                        }

                                        ?>

                                    </td>

                                    <td><?= htmlspecialchars($row['food_name']); ?></td>

                                    <td><?= htmlspecialchars($row['category_name']); ?></td>

                                    <td>₹ <?= number_format($row['price'], 2); ?></td>

                                    <td>

                                        <?php

                                        if ($row['status'] == "Available") {

                                            echo "<span class='badge bg-success'>Available</span>";

                                        } else {

                                            echo "<span class='badge bg-danger'>Unavailable</span>";

                                        }

                                        ?>

                                    </td>

                                    <td><?= $row['created_at']; ?></td>

                                    <td>

                                        <a href="food/edit.php?id=<?= $row['food_id']; ?>"
                                            class="btn btn-warning btn-sm">

                                            Edit

                                        </a>

                                        <a href="food/delete.php?id=<?= $row['food_id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this food item?')">

                                            Delete

                                        </a>

                                    </td>

                                </tr>

                        <?php

                            }

                        } else {

                        ?>

                            <tr>

                                <td colspan="8" class="text-center">

                                    No Food Available

                                </td>

                            </tr>

                        <?php

                        }

                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php

include 'includes/footer.php';

?>
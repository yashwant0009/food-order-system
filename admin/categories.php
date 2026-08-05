<?php

include '../config/db.php';

include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

$query = "SELECT * FROM categories ORDER BY category_id DESC";
$result = mysqli_query($conn, $query);

?>

<div class="content">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Category Management</h2>

            <a href="category/add.php" class="btn btn-primary">

                <i class="bi bi-plus-circle"></i>

                Add Category

            </a>

        </div>

        <div class="card shadow">

            <div class="card-body">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Image</th>

                            <th>Category Name</th>

                            <th>Status</th>

                            <th>Created</th>

                            <th width="180">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    if(mysqli_num_rows($result)>0)
                    {

                        while($row=mysqli_fetch_assoc($result))
                        {

                    ?>

                    <tr>

                        <td><?php echo $row['category_id']; ?></td>

                        <td>

                        <?php

                        if(!empty($row['category_image']))
                        {

                        ?>

                        <img
                        src="../assets/uploads/categories/<?php echo $row['category_image']; ?>"
                        width="70"
                        height="70"
                        style="object-fit:cover;border-radius:8px;">

                        <?php

                        }
                        else
                        {

                            echo "No Image";

                        }

                        ?>

                        </td>

                        <td>

                            <?php echo htmlspecialchars($row['category_name']); ?>

                        </td>

                        <td>

                        <?php

                        if($row['status']=="Active")
                        {

                            echo "<span class='badge bg-success'>Active</span>";

                        }
                        else
                        {

                            echo "<span class='badge bg-danger'>Inactive</span>";

                        }

                        ?>

                        </td>

                        <td>

                            <?php echo $row['created_at']; ?>

                        </td>

                        <td>

                            <a
                            href="category/edit.php?id=<?php echo $row['category_id']; ?>"
                            class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a
                            href="category/delete.php?id=<?php echo $row['category_id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this category?')">

                                Delete

                            </a>

                        </td>

                    </tr>

                    <?php

                        }

                    }
                    else
                    {

                    ?>

                    <tr>

                        <td colspan="6" class="text-center">

                            No Categories Found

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
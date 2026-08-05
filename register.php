<?php

include 'config/db.php';

$message = "";

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation

    if (
        empty($full_name) ||
        empty($email) ||
        empty($phone) ||
        empty($address) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $message = "<div class='alert alert-danger'>All fields are required.</div>";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "<div class='alert alert-danger'>Invalid email address.</div>";

    } elseif ($password != $confirm_password) {

        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";

    } elseif (strlen($password) < 8) {

        $message = "<div class='alert alert-danger'>Password must be at least 8 characters.</div>";

    } else {

        $check = mysqli_query($conn,
            "SELECT * FROM customers WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {

            $message = "<div class='alert alert-warning'>Email already registered.</div>";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO customers
            (full_name,email,phone,password,address)
            VALUES
            ('$full_name','$email','$phone','$hashed_password','$address')";

            if (mysqli_query($conn, $sql)) {

                header("Location: login.php?registered=1");
                exit();

            } else {

                $message = "<div class='alert alert-danger'>Registration Failed.</div>";

            }

        }

    }

}

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-header bg-warning text-center">

                    <h3>Create Your Account</h3>

                </div>

                <div class="card-body">

                    <?php echo $message; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">Full Name</label>

                            <input
                                type="text"
                                name="full_name"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Phone</label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Address</label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"
                                required></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Confirm Password</label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                required>

                        </div>

                        <button
                            type="submit"
                            name="register"
                            class="btn btn-warning w-100">

                            Register

                        </button>

                    </form>

                    <div class="text-center mt-3">

                        Already have an account?

                        <a href="login.php">
                            Login
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>
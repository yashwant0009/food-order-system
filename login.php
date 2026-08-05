<?php

include 'config/db.php';
include 'includes/session.php';

$message = "";

if(isset($_GET['registered']))
{
    $message = "<div class='alert alert-success'>
    Registration Successful! Please Login.
    </div>";
}

if(isset($_POST['login']))
{

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password))
    {

        $message = "<div class='alert alert-danger'>
        Please fill all fields.
        </div>";

    }
    else
    {

        $stmt = mysqli_prepare($conn,
        "SELECT customer_id, full_name, email, password
        FROM customers
        WHERE email = ?");

        mysqli_stmt_bind_param($stmt,"s",$email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result)==1)
        {

            $user = mysqli_fetch_assoc($result);

            if(password_verify($password,$user['password']))
            {

                $_SESSION['customer_id'] = $user['customer_id'];
                $_SESSION['customer_name'] = $user['full_name'];
                $_SESSION['customer_email'] = $user['email'];

                header("Location: index.php");
                exit();

            }
            else
            {

                $message = "<div class='alert alert-danger'>
                Incorrect Password.
                </div>";

            }

        }
        else
        {

            $message = "<div class='alert alert-danger'>
            Email Not Registered.
            </div>";

        }

    }

}

?>

<?php include 'includes/header.php'; ?>

<?php include 'includes/navbar.php'; ?>

<div class="container mt-5 mb-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-dark text-white text-center">

<h3>Customer Login</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-warning w-100">

Login

</button>

</form>

<div class="text-center mt-3">

Don't have an account?

<a href="register.php">

Register Here

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
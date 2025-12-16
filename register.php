<?php
require 'connector.php';

$error = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = '';
    $email = '';
    $password = '';

    if (!empty($_POST['fullname'])) {
        $name = $_POST['fullname'];
    }

    if (!empty($_POST['email'])) {
        $email = $_POST['email'];
    }

    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
    }


    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required';
    } else {


        $checkSql = "
        SELECT id 
        FROM users 
        WHERE email = '$email'
        ";

        $checkResult = sqlsrv_query($conn, $checkSql);

        if ($checkResult !== false && sqlsrv_fetch_array($checkResult)) {
            $error = 'Email already exists';
        } else {


            $insertSql = "
            INSERT INTO users (fullname, email, password)
            VALUES ('$name', '$email', '$password')
            ";

            $insertResult = sqlsrv_query($conn, $insertSql);

            if ($insertResult !== false) {
                $success = 'Account created. You may login.';
            } else {
                $error = 'Registration failed';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Vacatinerary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="bbb.css">
</head>

<body class="auth-page">

<div class="card shadow p-4" style="width:100%; max-width:420px;">
    <h3 class="text-center mb-3">Create Account</h3>

<?php
if ($error !== '') {
    echo '<div class="alert alert-danger">' . $error . '</div>';
}

if ($success !== '') {
    echo '<div class="alert alert-success">' . $success . '</div>';
}
?>

    <form method="POST">
        <input class="form-control mb-3" name="fullname" placeholder="Full Name" required>
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>

        <button class="btn btn-primary w-100">Register</button>
    </form>

    <div class="text-center mt-3">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>

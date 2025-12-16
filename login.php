<?php
require 'connector.php';

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = '';
    $password = '';

    if (!empty($_POST['email'])) {
        $email = trim($_POST['email']);
    }

    if (!empty($_POST['password'])) {
        $password = trim($_POST['password']);
    }

  
    $adminSql = "SELECT admin_id, full_name FROM admins WHERE email = ? AND password = ?";
    $adminResult = sqlsrv_query($conn, $adminSql, array($email, $password));

    if ($adminResult !== false) {
        $adminRow = sqlsrv_fetch_array($adminResult, SQLSRV_FETCH_ASSOC);

        if ($adminRow) {
            $_SESSION['user_id'] = $adminRow['admin_id'];
            $_SESSION['user_name'] = $adminRow['full_name'];
            $_SESSION['role'] = 'admin';
            header("Location: admin_dashboard.php");
            exit;
        }
    }

  
    $userSql = "SELECT id, fullname FROM users WHERE email = ? AND password = ?";
    $userResult = sqlsrv_query($conn, $userSql, array($email, $password));

    if ($userResult !== false) {
        $userRow = sqlsrv_fetch_array($userResult, SQLSRV_FETCH_ASSOC);

        if ($userRow) {
            $_SESSION['user_id'] = $userRow['id'];
            $_SESSION['user_name'] = $userRow['fullname'];
            $_SESSION['role'] = 'user';
            header("Location: booking.php");
            exit;
        }
    }

    $error = 'Invalid email or password';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Vacatinerary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="bbb.css">
</head>

<body class="auth-page">

<div class="card shadow p-4" style="width:100%; max-width:420px;">
<h3 class="text-center mb-3">Login</h3>

<?php
if ($error !== '') {
    echo '<div class="alert alert-danger text-center">' . $error . '</div>';
}
?>

<form method="POST">
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
    <button class="btn btn-success w-100">Login</button>
</form>

<div class="text-center mt-3">
    No account? <a href="register.php">Register</a>
</div>
</div>

</body>
</html>

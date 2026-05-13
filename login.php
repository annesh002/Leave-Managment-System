<?php
session_start();
require 'assets/include/db.php';

if(isset($_SESSION['user_id'])){
    header("Location: employee_dashboard.php");
    exit;
}

$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = trim($_POST['email']);

    if(empty($email)){
        $error = "Email is required";
    } else {

        $db = (new Database())->connect();

        $stmt = $db->prepare("
            SELECT * FROM employees
            WHERE email = ?
            AND status = 'Active'
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if($user){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] === 'Admin'){
                header("Location: leave_manage.php");
            } else {
                header("Location: employee_dashboard.php");
            }

            exit;

        } else {
            $error = "Invalid Email";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header text-center bg-primary text-white">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                        <?php if($error): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Email"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Leave Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h3>Leave Management System</h3>
            </div>
            <div class="card-body text-center">
                <?php if(isset($_SESSION['user_id'])): ?>
                <p class="mb-4">Welcome to the system</p>
                <div class="d-grid gap-2">
                    <a href="employee_dashboard.php" class="btn btn-success">Employee Dashboard</a>
                    <a href="leave_apply.php" class="btn btn-info text-white">Apply Leave</a>
                    <a href="leave_manage.php" class="btn btn-warning">Manage Leaves</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
                <?php else: ?>
                <p>Please login to continue</p>
                <a href="login.php" class="btn btn-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>
</body>

</html>
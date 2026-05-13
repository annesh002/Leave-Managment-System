<?php
session_start();
require 'assets/include/auth.php';
require 'assets/include/db.php';
require 'assets/include/csrf.php';

Auth::check();
Auth::employeeOnly();

$db = (new Database())->connect();
$employee_id = $_SESSION['user_id'];
$year = date('Y');

$stmt = $db->prepare("SELECT name FROM employees WHERE id = ?");
$stmt->execute([$employee_id]);
$user = $stmt->fetch();

$stmt = $db->prepare("SELECT lt.name, lb.remaining_days
FROM leave_balances lb
JOIN leave_types lt ON lb.leave_type_id = lt.id
WHERE lb.employee_id = ?
AND lb.year = ?
");

$stmt->execute([$employee_id, $year]);
$balances = $stmt->fetchAll();

$stmt = $db->prepare("SELECT lt.name AS leave_type, la.from_date, la.to_date, la.total_days, la.status
FROM leave_applications la
JOIN leave_types lt ON la.leave_type_id = lt.id
WHERE la.employee_id = ?
");
$stmt->execute([$employee_id]);
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4>Employee Dashboard</h4>
            </div>
            <div class="card-body">
                <h5>Hello
                    <?= htmlspecialchars($user['name']) ?>
                </h5>
                <div class="mb-3">
                    <a href="leave_apply.php" class="btn btn-success">Apply Leave</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
                <h5>Your Current Leave Balance</h5>
                <table class="table table-bordered table-striped text-center">
                    <tr>
                        <th>Leave Type</th>
                        <th>Remaining Days</th>
                    </tr>
                    <?php foreach($balances as $b): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($b['name']) ?>
                        </td>
                        <td>
                            <?= $b['remaining_days'] ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <h5>Your Past Leave Records</h5>
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Total Days</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($r['leave_type']) ?>
                        </td>
                        <td>
                            <?= $r['from_date'] ?>
                        </td>
                        <td>
                            <?= $r['to_date'] ?>
                        </td>
                        <td>
                            <?= $r['total_days'] ?>
                        </td>
                        <td>
                            <?= $r['status'] ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
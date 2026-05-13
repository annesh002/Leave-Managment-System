<?php
session_start();
require 'assets/include/auth.php';
require 'assets/include/csrf.php';
require 'assets/include/db.php';

Auth::check();
Auth::adminOnly();

$db = (new Database())->connect();

$leaves = $db->query("SELECT la.*, e.name, lt.name AS leave_name
FROM leave_applications la
JOIN employees e ON la.employee_id = e.id
JOIN leave_types lt ON la.leave_type_id = lt.id
ORDER BY la.created_at DESC
")->fetchAll();

$employees = $db->query("SELECT id, name, email
FROM employees
WHERE role = 'Employee'
")->fetchAll();

$types = $db->query("SELECT id, name
FROM leave_types
WHERE status = 'Active'
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Leaves</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <h2 class="mb-4">Manage Leaves</h2>
        <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            Action Successful
        </div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_GET['error']); ?>
        </div>
        <?php endif; ?>
        <h4>Leave Requests</h4>
        <table class="table table-bordered table-striped text-center">
            <tr>
                <th>Employee</th>
                <th>Type</th>
                <th>From</th>
                <th>To</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach($leaves as $leave): ?>
            <tr>
                <td><?= htmlspecialchars($leave['name']); ?></td>
                <td><?= htmlspecialchars($leave['leave_name']); ?></td>
                <td><?= $leave['from_date']; ?></td>
                <td><?= $leave['to_date']; ?></td>
                <td><?= $leave['status']; ?></td>
                <td>
                    <?php if($leave['status'] === 'Pending'): ?>
                    <form method="POST" action="assets/handlers/approve_leave.php" class="d-inline">
                        <input type="hidden" name="leave_id" value="<?= $leave['id']; ?>">
                        <button class="btn btn-success btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="assets/handlers/reject_leave.php" class="d-inline">
                        <input type="hidden" name="leave_id" value="<?= $leave['id']; ?>">
                        <button class="btn btn-danger btn-sm">Reject</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <h4 class="mt-5">Assign Leave Balance</h4>
        <table class="table table-bordered table-striped text-center">
            <tr>
                <th>Employee Name</th>
                <th>Email</th>
                <th>Leave Type</th>
                <th>Action</th>
            </tr>
            <?php foreach($employees as $emp): ?>
            <form method="POST" action="assets/handlers/assign_balance.php">
                <tr>
                    <td><?= htmlspecialchars($emp['name']) ?></td>
                    <td><?= htmlspecialchars($emp['email']) ?></td>
                    <td>
                        <input type="hidden" name="csrf_token" value="<?= CSRF::generate() ?>">
                        <input type="hidden" name="employee_id" value="<?= $emp['id'] ?>">
                        <select name="leave_type_id" class="form-select">

                            <?php foreach($types as $type): ?>

                            <option value="<?= $type['id'] ?>">
                                <?= htmlspecialchars($type['name']) ?>
                            </option>

                            <?php endforeach; ?>

                        </select>
                    </td>
                    <td>
                        <button type="submit" class="btn btn-primary btn-sm">Assign</button>
                    </td>
                </tr>
            </form>
            <?php endforeach; ?>
        </table>
        <div class="text-center mt-4">
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>
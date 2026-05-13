<?php
session_start();
require 'assets/include/auth.php';
require 'assets/include/db.php';
require 'assets/include/csrf.php';
Auth::check();
Auth::employeeOnly();
$db = (new Database())->connect();
$types = $db->query("SELECT * FROM leave_types WHERE status='Active'")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply Leave</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Apply Leave</h4>
                    </div>
                    <div class="card-body">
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
                        <form method="POST" action="assets/handlers/apply_leave.php">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generate(); ?>">
                            <input type="hidden" name="employee_id" value="<?= $_SESSION['user_id']; ?>">
                            <div class="mb-3">
                                <label class="form-label">Leave Type</label>
                                <select name="leave_type_id" class="form-control" required>
                                    <?php foreach($types as $type): ?>
                                    <option value="<?= $type['id']; ?>">
                                        <?= htmlspecialchars($type['name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <textarea name="reason" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="text-center mt-3">
                                 <button type="submit" class="btn btn-primary w-50">
                                    Apply Leave
                                </button>
                            </div>
                        </form>
                        <div class="text-center mt-3">
                            <a href="employee_dashboard.php" class="btn btn-secondary">
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
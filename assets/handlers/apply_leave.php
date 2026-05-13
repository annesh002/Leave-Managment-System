<?php
session_start();
require '../include/db.php';
require '../include/csrf.php';
require '../classes/leave_application.php';

CSRF::validate($_POST['csrf_token']);
$db = (new Database())->connect();
$leave = new LeaveApplication($db);

try {
    $leave->apply(
        $_SESSION['user_id'],
        intval($_POST['leave_type_id']),
        $_POST['from_date'],
        $_POST['to_date'],
        trim($_POST['reason'])
    );
    header("Location: ../../leave_apply.php?msg=applied");
    exit;

} catch (Exception $e) {
    echo $e->getMessage();
}
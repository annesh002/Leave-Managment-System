<?php
session_start();
require '../include/db.php';
require '../include/auth.php';
require '../include/csrf.php';
require '../classes/leave_balance.php';

Auth::check();
Auth::adminOnly();

CSRF::validate($_POST['csrf_token']);

$db = (new Database())->connect();
$balance = new LeaveBalance($db);

try {
    $balance->assign(
        intval($_POST['employee_id']),
        intval($_POST['leave_type_id'])
    );

    header("Location: ../../leave_manage.php?msg=balance_assigned");
    exit;

} catch (Exception $e) {
    echo $e->getMessage();
}
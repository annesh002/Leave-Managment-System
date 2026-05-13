<?php
session_start();
require '../include/db.php';
require '../classes/leave_application.php';

$db = (new Database())->connect();
$leave = new LeaveApplication($db);

try {
    $leave->approve(intval($_POST['leave_id']));
    header("Location: ../../leave_manage.php?msg=approved");
    exit;

} catch (Exception $e) {
    echo $e->getMessage();
}
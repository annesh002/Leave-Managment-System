<?php
session_start();
require '../include/db.php';
require '../classes/leave_application.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}
$db = (new Database())->connect();
$leave = new LeaveApplication($db);
$leave_id = intval($_POST['leave_id']);
$leave->reject($leave_id);
header("Location: ../../leave_manage.php?msg=rejected");
exit;
?>
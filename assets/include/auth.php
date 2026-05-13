<?php
class Auth {
    public static function check() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }
    public static function adminOnly() {
        if ($_SESSION['role'] !== 'Admin') {
            die("Access Denied");
        }
    }
    public static function employeeOnly() {
        if ($_SESSION['role'] !== 'Employee') {
            die("Access Denied");
        }
    }
}
?>
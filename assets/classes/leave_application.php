<?php
class LeaveApplication {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function apply($employee_id, $leave_type_id, $from, $to, $reason) {
        $year = date('Y');
        if ($from > $to) {
            throw new Exception("Invalid date range");
        }
        if ($from < date('Y-m-d')) {
            throw new Exception("Past date not allowed");
        }
        $totalDays = (strtotime($to) - strtotime($from)) / 86400 + 1;
        $stmt = $this->pdo->prepare("SELECT remaining_days
            FROM leave_balances
            WHERE employee_id = ?
            AND leave_type_id = ?
            AND year = ?");
        $stmt->execute([$employee_id, $leave_type_id, $year]);
        $balance = $stmt->fetchColumn();
        if ($balance < $totalDays) {
            throw new Exception("Insufficient balance");
        }
        $stmt = $this->pdo->prepare("SELECT id FROM leave_applications
            WHERE employee_id = ?
            AND status IN ('Pending','Approved')
            AND (from_date <= ? AND to_date >= ?)");
        $stmt->execute([$employee_id, $to, $from]);
        if ($stmt->rowCount() > 0) {
            throw new Exception("Overlapping leave exists");
        }
        $stmt = $this->pdo->prepare("INSERT INTO leave_applications (employee_id, leave_type_id, from_date, to_date, total_days, reason, applied_year)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $employee_id,
            $leave_type_id,
            $from,
            $to,
            $totalDays,
            $reason,
            $year]);
    }
    public function approve($leave_id) {
        $this->pdo->beginTransaction();
        $stmt = $this->pdo->prepare("SELECT employee_id, leave_type_id, total_days, applied_year, status
            FROM leave_applications
            WHERE id = ? FOR UPDATE");
        $stmt->execute([$leave_id]);
        $leave = $stmt->fetch();
        if (!$leave || $leave['status'] !== 'Pending') {
            throw new Exception("Already processed");
        }
        $stmt = $this->pdo->prepare("UPDATE leave_balances
            SET remaining_days = remaining_days - ?
            WHERE employee_id = ?
            AND leave_type_id = ?
            AND year = ?");
        $stmt->execute([
            $leave['total_days'],
            $leave['employee_id'],
            $leave['leave_type_id'],
            $leave['applied_year']]);
        $stmt = $this->pdo->prepare("UPDATE leave_applications
            SET status = 'Approved'
            WHERE id = ?");
        $stmt->execute([$leave_id]);
        $this->pdo->commit();
    }
    public function reject($leave_id) {
        $stmt = $this->pdo->prepare("UPDATE leave_applications
            SET status = 'Rejected'
            WHERE id = ? AND status = 'Pending'");
        $stmt->execute([$leave_id]);
    }
}
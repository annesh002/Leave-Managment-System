<?php
class LeaveBalance {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function assign($employee_id, $leave_type_id) {
        $year = date('Y');
        $stmt = $this->pdo->prepare("SELECT yearly_limit
        FROM leave_types
        WHERE id = ?
        ");
        $stmt->execute([$leave_type_id]);
        $limit = $stmt->fetchColumn();
        if (!$limit) {
            throw new Exception("Invalid Leave Type");
        }
        $stmt = $this->pdo->prepare("SELECT id
        FROM leave_balances
        WHERE employee_id = ?
        AND leave_type_id = ?
        AND year = ?
        ");
        $stmt->execute([$employee_id, $leave_type_id, $year]);
        $exists = $stmt->fetch();
        if ($exists) {

            $stmt = $this->pdo->prepare("UPDATE leave_balances
            SET total_allocated = ?, remaining_days = ?
            WHERE employee_id = ?
            AND leave_type_id = ?
            AND year = ?
            ");
            $stmt->execute([
                $limit,
                $limit,
                $employee_id,
                $leave_type_id,
                $year
            ]);

        } else {
            $stmt = $this->pdo->prepare("INSERT INTO leave_balances
            (employee_id, leave_type_id, year, total_allocated, remaining_days)
            VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $employee_id,
                $leave_type_id,
                $year,
                $limit,
                $limit
            ]);
        }
    }
}
?>
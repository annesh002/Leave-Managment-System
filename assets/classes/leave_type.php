<?php
class LeaveType {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function create($name, $limit, $carry, $status) {
        $stmt = $this->pdo->prepare("INSERT INTO leave_types (name, yearly_limit, carry_forward, status)
            VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $limit, $carry, $status]);
    }
}
?>
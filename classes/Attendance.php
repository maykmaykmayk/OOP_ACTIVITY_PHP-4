<?php
require_once 'Database.php';

class Attendance extends Database {
    public function __construct($pdo) {
        parent::__construct($pdo, 'attendance');
    }
    
    public function createAttendance($student_id, $date, $status) {
        $data = [
            'student_id' => $student_id,
            'date' => $date,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->create($data);
    }
    
    public function updateAttendance($id, $student_id, $date, $status) {
        $data = [
            'student_id' => $student_id,
            'date' => $date,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        return $this->update($id, $data);
    }
    
    public function getAttendanceWithStudent() {
        $sql = "SELECT a.*, s.name as student_name FROM {$this->table} a 
                JOIN students s ON a.student_id = s.id 
                ORDER BY a.date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>

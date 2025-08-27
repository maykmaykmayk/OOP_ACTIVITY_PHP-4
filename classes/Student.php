<?php
require_once 'Database.php';

class Student extends Database {
    public function __construct($pdo) {
        parent::__construct($pdo, 'students');
    }
    
    public function createStudent($name, $email, $phone, $course) {
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'course' => $course,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->create($data);
    }
    
    public function updateStudent($id, $name, $email, $phone, $course) {
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'course' => $course,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        return $this->update($id, $data);
    }
}
?>

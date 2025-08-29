<?php
require_once "Database.php";

class Attendance extends Database {
    public function __construct() {
        parent::__construct("attendance");
    }

    public function addAttendance($student_id, $date, $status) {
        return $this->create([
            'student_id' => $student_id,
            'date'       => $date,
            'status'     => $status
        ]);
    }
}

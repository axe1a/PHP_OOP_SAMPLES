<?php
require_once "Database.php";

class Student extends Database {
    public function __construct() {
        parent::__construct("students");
    }

    public function addStudent($name, $email) {
        return $this->create([
            'name'  => $name,
            'email' => $email
        ]);
    }
}

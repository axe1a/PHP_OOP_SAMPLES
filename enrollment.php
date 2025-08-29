<?php
session_start();

// ---------------- Student Class ---------------- //
class Student {
    private string $name;
    private array $courses = [];
    private float $courseFee = 1450.00;

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function addCourse(string $course): void {
        if (!in_array($course, $this->courses)) {
            $this->courses[] = $course;
        }
    }

    public function removeCourse(string $course): void {
        $key = array_search($course, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
            $this->courses = array_values($this->courses);
        }
    }

    public function getTotalFee(): float {
        return count($this->courses) * $this->courseFee;
    }

    public function showCourses(): array {
        return $this->courses;
    }
}

// ---------------- Session Setup ---------------- //
if (!isset($_SESSION['student'])) {
    $_SESSION['student'] = serialize(new Student("A. Barzaga"));
}

$student = unserialize($_SESSION['student']);

// ---------------- Handle Actions ---------------- //
if (isset($_POST['add'])) {
    $course = trim($_POST['course']);
    if (!empty($course)) {
        $student->addCourse($course);
    }
}

if (isset($_POST['remove'])) {
    $course = $_POST['remove'];
    $student->removeCourse($course);
}

$_SESSION['student'] = serialize($student);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Enrollment</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .course-list { margin: 15px 0; }
        .course-item { margin: 5px 0; }
        button { margin-left: 10px; }
    </style>
</head>
<body>
    <h2>Enrollment System</h2>
    <p>Student: <b>A. Barzaga</b></p>

    <!-- Add Course Form -->
    <form method="post">
        <label>Enter Course: </label>
        <input type="text" name="course" required>
        <button type="submit" name="add">Add Course</button>
    </form>

    <!-- Show Courses -->
    <div class="course-list">
        <h3>Enrolled Courses</h3>
        <?php if (empty($student->showCourses())): ?>
            <p>No courses enrolled yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($student->showCourses() as $c): ?>
                    <li class="course-item">
                        <?= htmlspecialchars($c) ?>
                        <form method="post" style="display:inline;">
                            <button type="submit" name="remove" value="<?= htmlspecialchars($c) ?>">Remove/Drop</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <!-- Total Fee -->
    <h3>Total Fee: ₱<?= number_format($student->getTotalFee(), 2) ?></h3>
</body>
</html>

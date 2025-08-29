<?php
require_once "classes/Student.php";
require_once "classes/Attendance.php";

$studentObj = new Student();
$attendanceObj = new Attendance();

// Handle student form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_student"])) {
    $name  = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    if ($name && $email) {
        $studentObj->addStudent($name, $email);
    }
    header("Location: crudattendance.php"); // refresh to reflect immediately
    exit;
}

// Handle attendance form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_attendance"])) {
    $student_id = $_POST["student_id"];
    $date       = $_POST["date"];
    $status     = $_POST["status"];
    if ($student_id && $date && $status) {
        $attendanceObj->addAttendance($student_id, $date, $status);
    }
    header("Location: crudattendance.php?student_id=" . $student_id);
    exit;
}

// Get students
$students = $studentObj->read();

// Filter attendance
$selected_student_id = $_GET["student_id"] ?? null;
$attendanceRecords = [];
if ($selected_student_id) {
    $attendanceRecords = $attendanceObj->read(["student_id" => $selected_student_id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student & Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Student & Attendance Management</h1>

    <!-- Student + Attendance forms side by side -->
    <section class="form-section">
        
        <!-- Add Student -->
        <div class="form-box">
            <h2>Add Student</h2>
            <form method="POST" class="inner-form">
                <div>
                    <input type="text" name="name" placeholder="Full Name" required>
                </div>
                <div>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div>
                    <button type="submit" name="add_student">Add Student</button>
                </div>
            </form>
        </div>

        <!-- Add Attendance -->
        <div class="form-box">
            <h2>Add Attendance</h2>
            <form method="POST" class="inner-form">
                <div>
                    <select name="student_id" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student['id']; ?>"
                                <?= ($selected_student_id == $student['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($student['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <input type="date" name="date" required>
                </div>
                <div>
                    <select name="status" required>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Late">Late</option>
                    </select>
                </div>
                <div>
                    <button type="submit" name="add_attendance">Add Attendance</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Attendance Records -->
    <section>
        <h2>Attendance Records</h2>
        <form method="GET" class="filter-box">
            <select name="student_id" onchange="this.form.submit()">
                <option value="">-- Filter by Student --</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?= $student['id']; ?>"
                        <?= ($selected_student_id == $student['id']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($student['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if ($selected_student_id && $attendanceRecords): ?>
            <table class="short-table">
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($attendanceRecords as $record): ?>
                    <tr>
                        <td><?= htmlspecialchars($record['date']); ?></td>
                        <td><?= htmlspecialchars($record['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif ($selected_student_id): ?>
            <p style="text-align:center">No attendance records found for this student.</p>
        <?php endif; ?>
    </section>

</body>

</html>

<?php
require_once 'config/config.php';
require_once 'classes/Student.php';
require_once 'classes/Attendance.php';

$student = new Student($pdo);
$attendance = new Attendance($pdo);

$action = $_GET['action'] ?? 'list';
$type = $_GET['type'] ?? 'student';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($type === 'student') {
        if (isset($_POST['create_student'])) {
            if ($student->createStudent($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['course'])) {
                $message = 'Student created successfully!';
            } else {
                $message = 'Error creating student!';
            }
        } elseif (isset($_POST['update_student'])) {
            if ($student->updateStudent($_POST['id'], $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['course'])) {
                $message = 'Student updated successfully!';
            } else {
                $message = 'Error updating student!';
            }
        }
    } elseif ($type === 'attendance') {
        if (isset($_POST['create_attendance'])) {
            if ($attendance->createAttendance($_POST['student_id'], $_POST['date'], $_POST['status'])) {
                $message = 'Attendance recorded successfully!';
            } else {
                $message = 'Error recording attendance!';
            }
        } elseif (isset($_POST['update_attendance'])) {
            if ($attendance->updateAttendance($_POST['id'], $_POST['student_id'], $_POST['date'], $_POST['status'])) {
                $message = 'Attendance updated successfully!';
            } else {
                $message = 'Error updating attendance!';
            }
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($type === 'student') {
        if ($student->delete($id)) {
            $message = 'Student deleted successfully!';
        } else {
            $message = 'Error deleting student!';
        }
    } elseif ($type === 'attendance') {
        if ($attendance->delete($id)) {
            $message = 'Attendance deleted successfully!';
        } else {
            $message = 'Error deleting attendance!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>School Management System</h1>
            <nav>
                <a href="?type=student" class="<?php echo $type === 'student' ? 'active' : ''; ?>">Students</a>
                <a href="?type=attendance" class="<?php echo $type === 'attendance' ? 'active' : ''; ?>">Attendance</a>
            </nav>
        </header>

        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <main>
            <?php if ($type === 'student'): ?>
                <?php include 'templates/student_crud.php'; ?>
            <?php else: ?>
                <?php include 'templates/attendance_crud.php'; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

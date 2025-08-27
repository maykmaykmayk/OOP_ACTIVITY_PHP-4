<?php
$attendanceRecords = $attendance->getAttendanceWithStudent();
$students = $student->getAll();
$action = $_GET['action'] ?? 'list';
?>

<div class="crud-section">
    <div class="crud-header">
        <h2>Attendance Management</h2>
        <a href="?type=attendance&action=create" class="btn btn-primary">Record Attendance</a>
    </div>

    <?php if ($action === 'create'): ?>
        <div class="form-container">
            <h3>Record New Attendance</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="student_id">Student:</label>
                    <select id="student_id" name="student_id" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status" required>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" name="create_attendance" class="btn btn-success">Record Attendance</button>
                    <a href="?type=attendance" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    <?php elseif ($action === 'edit'): ?>
        <?php
        $attendanceData = $attendance->getById($_GET['id']);
        if ($attendanceData):
        ?>
        <div class="form-container">
            <h3>Edit Attendance</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $attendanceData['id']; ?>">
                <div class="form-group">
                    <label for="student_id">Student:</label>
                    <select id="student_id" name="student_id" required>
                        <?php foreach ($students as $s): ?>
                            <option value="<?php echo $s['id']; ?>" <?php echo ($s['id'] == $attendanceData['student_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" value="<?php echo $attendanceData['date']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status" required>
                        <option value="present" <?php echo ($attendanceData['status'] == 'present') ? 'selected' : ''; ?>>Present</option>
                        <option value="absent" <?php echo ($attendanceData['status'] == 'absent') ? 'selected' : ''; ?>>Absent</option>
                        <option value="late" <?php echo ($attendanceData['status'] == 'late') ? 'selected' : ''; ?>>Late</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" name="update_attendance" class="btn btn-success">Update Attendance</button>
                    <a href="?type=attendance" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendanceRecords as $a): ?>
                    <tr>
                        <td><?php echo $a['id']; ?></td>
                        <td><?php echo htmlspecialchars($a['student_name']); ?></td>
                        <td><?php echo $a['date']; ?></td>
                        <td><span class="status status-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
                        <td>
                            <a href="?type=attendance&action=edit&id=<?php echo $a['id']; ?>" class="btn btn-small btn-warning">Edit</a>
                            <a href="?type=attendance&delete=<?php echo $a['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

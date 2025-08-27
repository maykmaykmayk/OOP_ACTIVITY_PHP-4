<?php
$students = $student->getAll();
$action = $_GET['action'] ?? 'list';
?>

<div class="crud-section">
    <div class="crud-header">
        <h2>Student Management</h2>
        <a href="?type=student&action=create" class="btn btn-primary">Add New Student</a>
    </div>

    <?php if ($action === 'create'): ?>
        <div class="form-container">
            <h3>Add New Student</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="course">Course:</label>
                    <input type="text" id="course" name="course" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="create_student" class="btn btn-success">Create Student</button>
                    <a href="?type=student" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    <?php elseif ($action === 'edit'): ?>
        <?php
        $studentData = $student->getById($_GET['id']);
        if ($studentData):
        ?>
        <div class="form-container">
            <h3>Edit Student</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $studentData['id']; ?>">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo $studentData['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo $studentData['email']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $studentData['phone']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="course">Course:</label>
                    <input type="text" id="course" name="course" value="<?php echo $studentData['course']; ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="update_student" class="btn btn-success">Update Student</button>
                    <a href="?type=student" class="btn btn-secondary">Cancel</a>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><?php echo htmlspecialchars($s['name']); ?></td>
                        <td><?php echo htmlspecialchars($s['email']); ?></td>
                        <td><?php echo htmlspecialchars($s['phone']); ?></td>
                        <td><?php echo htmlspecialchars($s['course']); ?></td>
                        <td>
                            <a href="?type=student&action=edit&id=<?php echo $s['id']; ?>" class="btn btn-small btn-warning">Edit</a>
                            <a href="?type=student&delete=<?php echo $s['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

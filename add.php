<?php
// add.php - Create a new student
require_once __DIR__ . '/db.php';

// Initialize variables for form fields
$first_name = '';
$last_name = '';
$email = '';
$course = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic trimming and validation
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($first_name === '' || $last_name === '' || $email === '' || $course === '') {
        $_SESSION['error'] = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please provide a valid email address.';
    } else {
        // Insert student using prepared statement
        $sql = 'INSERT INTO students (first_name, last_name, email, course) VALUES (:first_name, :last_name, :email, :course)';
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':email' => $email,
                ':course' => $course,
            ]);
            $_SESSION['success'] = 'Student added successfully.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            // Handle duplicate email gracefuly
            if ($e->getCode() === '23000') {
                $_SESSION['error'] = 'Email already exists.';
            } else {
                $_SESSION['error'] = 'Failed to add student.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Add Student</h1>
        <a href="index.php" class="btn btn-outline-secondary">Back to List</a>
    </div>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($first_name); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($last_name); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control" value="<?php echo htmlspecialchars($course); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

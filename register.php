<?php
require_once 'db.php';

$message = "";
$error = "";

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    // Hash the password using PASSWORD_BCRYPT
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Check if student_id already exists
    $check_query = "SELECT * FROM students WHERE student_id = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "s", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $error = "Student ID already exists!";
    } else {
        // Use Prepared Statement to INSERT student
        $insert_query = "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "sss", $student_id, $name, $hashed_password);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful! Redirecting to login...";
            header("refresh:2;url=login.php");
        } else {
            $error = "Registration failed: " . mysqli_error($conn);
        }
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
</head>
<body>
    <h2>Student Registration</h2>

    <?php if ($message): ?>
        <p style="color: green;"><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Student ID:</label><br>
        <input type="text" name="student_id" required><br><br>

        <label>Full Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>

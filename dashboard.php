<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Check for theme cookie, default to "light" if not set
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";

// Set colors based on theme
if ($theme === "dark") {
    $bgColor = "black";
    $textColor = "white";
} else {
    $bgColor = "white";
    $textColor = "black";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Student Grade Portal</title>
</head>
<body style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>;">
    <h1>Student Grade Portal</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="preference.php">Preferences</a> | 
        <form method="POST" style="display: inline;">
            <button type="submit" name="logout">Logout</button>
        </form>
    </nav>

    <hr>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h2>
    <p>Student ID: <?php echo htmlspecialchars($_SESSION['student_id']); ?></p>

    <hr>

    <h3>Navigation</h3>
    <ul>
        <li><a href="#">View Grades</a></li>
        <li><a href="#">View Schedule</a></li>
        <li><a href="preference.php">Set Preferences</a></li>
        <li><a href="#">Edit Profile</a></li>
    </ul>

    <p>Current Theme: <?php echo ucfirst($theme); ?> Mode</p>
</body>
</html>

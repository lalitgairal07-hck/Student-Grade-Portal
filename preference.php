<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle theme change
if (isset($_POST['save_theme'])) {
    $theme = $_POST['theme'];
    // Set cookie for 30 days
    setcookie('theme', $theme, time() + 86400 * 30, "/");
    $_COOKIE['theme'] = $theme; // Update for immediate use
    $message = "Theme preference saved successfully!";
}

// Read current theme from cookie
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
    <title>Preferences - Student Grade Portal</title>
</head>
<body style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>;">
    <h1>Student Grade Portal</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="preference.php">Preferences</a>
    </nav>

    <hr>

    <h2>Preferences</h2>

    <?php if (isset($message)): ?>
        <p style="color: green;"><?php echo $message; ?></p>
    <?php endif; ?>

    <p>Current Theme: <strong><?php echo ucfirst($theme); ?> Mode</strong></p>

    <form method="POST" action="">
        <label>Select Theme:</label><br><br>
        
        <input type="radio" name="theme" value="light" <?php echo $theme === 'light' ? 'checked' : ''; ?>>
        <label>Light Mode</label><br>
        
        <input type="radio" name="theme" value="dark" <?php echo $theme === 'dark' ? 'checked' : ''; ?>>
        <label>Dark Mode</label><br><br>

        <button type="submit" name="save_theme">Save Preferences</button>
    </form>

    <br>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>

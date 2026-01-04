<?php
// dashboard.php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle theme cookie
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bg_color = ($theme === 'dark') ? 'black' : 'white';
$font_color = ($theme === 'dark') ? 'white' : 'black';

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo $bg_color; ?>;
            color: <?php echo $font_color; ?>;
        }
    </style>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['student_id']; ?>!</h2>
    <p>This is your dashboard.</p>
    <nav>
        <a href="preference.php">Change Preferences</a>
    </nav>
    <form method="post">
        <input type="submit" name="logout" value="Logout">
    </form>
</body>
</html>
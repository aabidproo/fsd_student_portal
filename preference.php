<?php

session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + (86400 * 30), "/");
    header("Location: dashboard.php"); 
    exit();
}

// Current theme for display
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bg_color = ($theme === 'dark') ? 'black' : 'white';
$font_color = ($theme === 'dark') ? 'white' : 'black';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Preferences</title>
    <style>
        body {
            background-color: <?php echo $bg_color; ?>;
            color: <?php echo $font_color; ?>;
        }
    </style>
</head>
<body>
    <h2>Change Theme</h2>
    <form method="post">
        <select name="theme">
            <option value="light" <?php if ($theme === 'light') echo 'selected'; ?>>Light Mode</option>
            <option value="dark" <?php if ($theme === 'dark') echo 'selected'; ?>>Dark Mode</option>
        </select>
        <input type="submit" value="Save">
    </form>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>

<?php
// Developed by: YOUR FULL NAME

// 1. Start session
session_start();

// 2. Check authentication
if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['role'])) {

    header("Location: login.php");
    exit();
}

// 3. Check professor role
if ($_SESSION['role'] !== 'prof') {

    if ($_SESSION['role'] === 'student') {
        header("Location: student.php");

    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: admin.php");

    } else {
        header("Location: login.php");
    }

    exit();
}

// 4. Allow professor access
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>

    <h1>Professor Session Management</h1>

    <p>
        Welcome Professor
        <?php echo htmlspecialchars($_SESSION['username']); ?>
    </p>

    <p>You are authorized to access this page.</p>

</body>
</html>

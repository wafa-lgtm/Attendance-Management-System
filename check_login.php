
<?php
// Developed by:bounouiou abderrahmane

require_once "db.php";

// 1. Get form data
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// 2. Search for the user
$sql = "SELECT user_id, username, password, role
        FROM user_account
        WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

// 3. Verify user and password
if ($user = $result->fetch_assoc()) {

    if (password_verify($password, $user['password'])) {

        // 4. Start session
        session_start();

        // 5. Regenerate session ID
        session_regenerate_id(true);

        // 6. Store user information
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // 7. Redirect according to role
        if ($user['role'] == 'student') {

            header("Location: student.php");

        } elseif ($user['role'] == 'prof') {

            header("Location: professor.php");

        } elseif ($user['role'] == 'admin') {

            header("Location: admin.php");

        }

        exit();

    } else {
        echo "Incorrect password!";
    }

} else {
    echo "Username not found!";
}

$stmt->close();
$conn->close();
?>

<?php
session_start();

// Database credentials
$host = "localhost";
$username = "root";
$password = "";
$dbname = "financial_db";

// Connect to database
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize input
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $gender = trim($_POST['gender']);
    $password_input = $_POST['password'];

    // Validate user
    $stmt = $conn->prepare("SELECT id, fullname, email, gender, password FROM users WHERE email = ? AND gender = ?");
    $stmt->bind_param("ss", $email, $gender);
    $stmt->execute();
    $stmt->store_result();

    // Check if user exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $fullname, $db_email, $db_gender, $db_password);
        $stmt->fetch();

        // Verify password
        if (password_verify($password_input, $db_password)) {
            // Store session
            $_SESSION['user_id'] = $id;
            $_SESSION['fullname'] = $fullname;
            $_SESSION['email'] = $db_email;
            $_SESSION['gender'] = $db_gender;

            echo "<script>alert('Login successful! Welcome, {$user['fullname']}'); window.location.href='dashboard.php';</script>";
            // Optionally redirect:
            // header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No matching user found.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid access method.";
}
?>

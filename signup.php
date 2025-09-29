<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "financial_db";

    $conn = new mysqli($host, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $fullname = htmlspecialchars(trim($_POST["fullname"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $location = htmlspecialchars(trim($_POST["location"]));
    $gender = htmlspecialchars(trim($_POST["gender"]));
    $raw_password = $_POST["password"];
    $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

    $check_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        echo "Email already exists. Please use a different one.";
        $stmt->close();
        $conn->close();
        exit();
    }
    $stmt->close();

    $insert_query = "INSERT INTO users (fullname, email, phone, location, gender, password)
                     VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("ssssss", $fullname, $email, $phone, $location, $gender, $hashed_password);

    if ($stmt->execute()) {
        // ✅ Redirect to login page after successful signup
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>

<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "financial_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_email = $_SESSION['email'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $month_year = $_POST['month_year'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("INSERT INTO budgets (user_email, month_year, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $user_email, $month_year, $amount);
    if ($stmt->execute()) {
        header("Location: budget_overview.php");
        exit();
    } else {
        $error = "Error adding budget.";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Budget</title>
    <link rel="shortcut icon" href="images.png" type="image/x-icon">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        input[type="month"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>➕ Add New Budget</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Select Month:</label>
        <input type="month" name="month_year" required>

        <label>Budget Amount (RWF):</label>
        <input type="number" name="amount" step="0.01" min="0" required>

        <button type="submit">Add Budget</button>
    </form>

    <a href="budget_planning.php" class="back-link">⬅ Back to Budget Overview</a>
</div>

</body>
</html>

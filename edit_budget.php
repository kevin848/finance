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
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $month_year = $_POST['month_year'];
    $amount = floatval($_POST['amount']);
    $category = $_POST['category'];
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO budgets (user_email, month_year, amount, category, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $user_email, $month_year, $amount, $category, $description);

    if ($stmt->execute()) {
        $success = "✅ Budget for $month_year added successfully.";
    } else {
        $success = "❌ Failed to add budget.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Budget</title>
    <link rel="shortcut icon" href="images.png" type="image/x-icon">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f1f5f9;
            padding: 40px;
        }

        .form-container {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 25px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .message {
            text-align: center;
            margin-bottom: 20px;
            color: green;
            font-weight: bold;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>📝 New Budget Entry</h2>

    <?php if ($success): ?>
        <p class="message"><?= $success ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="month_year">Month (YYYY-MM):</label>
        <input type="month" name="month_year" required>

        <label for="amount">Total Budget (RWF):</label>
        <input type="number" name="amount" step="0.01" required>

        <label for="category">Category:</label>
        <select name="category" required>
            <option value="General">General</option>
            <option value="Operations">Operations</option>
            <option value="Salaries">Salaries</option>
            <option value="Equipment">Equipment</option>
            <option value="Transport">Transport</option>
            <option value="Marketing">Marketing</option>
            <option value="Savings">Savings</option>
            <option value="Other">Other</option>
        </select>

        <label for="description">Description / Notes:</label>
        <textarea name="description" placeholder="Optional notes, purpose, allocations..." rows="4"></textarea>

        <button type="submit">➕ Add Budget</button>
    </form>

    <div class="back-link">
        <a href="budget_overview.php">⬅ Back to Overview</a>
    </div>
</div>

</body>
</html>

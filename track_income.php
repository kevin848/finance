<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

// DB connection
$host = "localhost";
$username = "root";
$password = "";
$dbname = "financial_db";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_email = $_SESSION['email'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $source = trim($_POST['source']);
    $amount = floatval($_POST['amount']);
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO income (user_email, source, amount, date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $user_email, $source, $amount, $date);
    $stmt->execute();
    $stmt->close();
}

// Fetch income records
$incomes = [];
$stmt = $conn->prepare("SELECT source, amount, date FROM income WHERE user_email = ? ORDER BY date DESC");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $incomes[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Income</title>
    <link rel="shortcut icon" href="images.png" type="image/x-icon">
    <style>
        body {
            font-family: sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        .container {
            background: #fff;
            max-width: 700px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 6px 12px rgba(0,0,0,0.1);
        }

        input[type="text"], input[type="number"], input[type="date"], button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #28a745;
            color: white;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>💰 Track Your Income</h2>

    <form method="POST">
        <label>Source of Income</label>
        <input type="text" name="source" required>

        <label>Amount (RWF)</label>
        <input type="number" name="amount" step="0.01" required>

        <label>Date Received</label>
        <input type="date" name="date" required>

        <button type="submit">➕ Add Income</button>
    </form>

    <h3>📄 Income History</h3>
    <table>
        <thead>
            <tr>
                <th>Source</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($incomes) > 0): ?>
                <?php foreach ($incomes as $income): ?>
                    <tr>
                        <td><?= htmlspecialchars($income['source']) ?></td>
                        <td><?= number_format($income['amount'], 2) ?> RWF</td>
                        <td><?= htmlspecialchars($income['date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No income records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a class="back-link" href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>

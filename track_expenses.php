<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

$host = "localhost";
$username = "root";
$password = "";
$dbname = "financial_db";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_email = $_SESSION['email'];

// Insert expense
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category']);
    $amount = floatval($_POST['amount']);
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO expenses (user_email, category, amount, date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $user_email, $category, $amount, $date);
    $stmt->execute();
    $stmt->close();
}

// Fetch expenses
$expenses = [];
$stmt = $conn->prepare("SELECT category, amount, date FROM expenses WHERE user_email = ? ORDER BY date DESC");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $expenses[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Expenses</title>
  <link rel="shortcut icon" href="images.png" type="image/x-icon">
  <style>
    body {
      font-family: sans-serif;
      background: #f8f8f8;
      padding: 20px;
    }

    .container {
      max-width: 700px;
      background: white;
      margin: auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 6px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
    }

    input, button {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      background: #dc3545;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 30px;
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #dc3545;
      color: white;
    }

    .back-link {
      text-align: center;
      display: block;
      margin-top: 20px;
      font-weight: bold;
      color: #007bff;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>📉 Track Your Expenses</h2>

    <form method="POST">
      <label>Expense Category</label>
      <input type="text" name="category" required>

      <label>Amount Spent</label>
      <input type="number" name="amount" step="0.01" required>

      <label>Date</label>
      <input type="date" name="date" required>

      <button type="submit">➖ Add Expense</button>
    </form>

    <h3>🧾 Expense History</h3>
    <table>
      <thead>
        <tr>
          <th>Category</th>
          <th>Amount</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($expenses) > 0): ?>
          <?php foreach ($expenses as $expense): ?>
            <tr>
              <td><?= htmlspecialchars($expense['category']) ?></td>
              <td><?= number_format($expense['amount'], 2) ?> RWF</td>
              <td><?= htmlspecialchars($expense['date']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="3">No expenses recorded yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <a class="back-link" href="dashboard.php">⬅ Back to Dashboard</a>
  </div>
</body>
</html>

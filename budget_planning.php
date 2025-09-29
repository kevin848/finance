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

// Fetch all budgets for the logged-in user
$sql = "SELECT id, month_year, amount FROM budgets WHERE user_email = ? ORDER BY month_year DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$budgets = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Budget Overview</title>
  <link rel="shortcut icon" href="images.png" type="image/x-icon">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 30px;
    }

    h2 {
      text-align: center;
      margin-bottom: 10px;
    }

    /* Add Budget button container */
    .top-actions {
      width: 90%;
      margin: 0 auto 20px auto;
      text-align: right;
    }

    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: #007bff;
      color: white;
    }

    .over {
      color: #dc3545;
      font-weight: bold;
    }

    .under {
      color: #28a745;
      font-weight: bold;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      color: white;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      margin: 0 3px;
      display: inline-block;
      transition: background 0.3s ease;
    }

    /* Add Budget button style */
    .add-btn {
      background-color: #28a745;
    }

    .add-btn:hover {
      background-color: #218838;
    }

    .edit-btn {
      background-color: #ffc107;
    }

    .edit-btn:hover {
      background-color: #e0a800;
    }

    .delete-btn {
      background-color: #dc3545;
    }

    .delete-btn:hover {
      background-color: #bd2130;
    }

    .back {
      text-align: center;
      margin-top: 30px;
    }

    .back a {
      color: #007bff;
      font-weight: bold;
      text-decoration: none;
    }

    .back a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<h2>📊 Budget Overview</h2>

<!-- Add Budget Button -->
<div class="top-actions">
  <a href="budget_generation.php" class="btn add-btn">➕ Add Budget</a>
</div>

<table>
  <tr>
    <th>Month</th>
    <th>Budget (RWF)</th>
    <th>Expenses (RWF)</th>
    <th>Remaining</th>
    <th>Status</th>
    <th>Actions</th>
  </tr>

<?php
while ($row = $budgets->fetch_assoc()) {
    $month = $row['month_year'];
    $budget = $row['amount'];

    // Calculate total expenses for the month
    $stmt_exp = $conn->prepare("SELECT SUM(amount) FROM expenses WHERE user_email = ? AND DATE_FORMAT(date, '%Y-%m') = ?");
    $stmt_exp->bind_param("ss", $user_email, $month);
    $stmt_exp->execute();
    $stmt_exp->bind_result($total_expense);
    $stmt_exp->fetch();
    $stmt_exp->close();

    $total_expense = $total_expense ?: 0;
    $remaining = $budget - $total_expense;
    $status = $remaining < 0 ? "Over Budget" : "Under Budget";
    $status_class = $remaining < 0 ? "over" : "under";

    echo "<tr>
            <td>$month</td>
            <td>" . number_format($budget, 2) . "</td>
            <td>" . number_format($total_expense, 2) . "</td>
            <td>" . number_format($remaining, 2) . "</td>
            <td class='$status_class'>$status</td>
            <td>
              <a href='edit_budget.php?id={$row['id']}' class='btn edit-btn'>Edit</a>
              <a href='delete_budget.php?id={$row['id']}' class='btn delete-btn' onclick=\"return confirm('Are you sure you want to delete this budget?')\">Delete</a>
            </td>
          </tr>";
}
$stmt->close();
$conn->close();
?>
</table>

<div class="back">
  <br><a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>

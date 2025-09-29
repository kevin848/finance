<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['fullname'])) {
    header("Location: login.html");
    exit();
}

$fullname = $_SESSION['fullname'];
$email = $_SESSION['email'];
$gender = $_SESSION['gender'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Financial Management System</title>
  <link rel="shortcut icon" href="images.png" type="image/x-icon">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #2c3e50;
      color: white;
      padding: 20px;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 2em;
    }

    header img {
      height: 100px;
    }

    .dashboard {
      max-width: 1100px;
      margin: 40px auto;
      padding: 30px;
      background: white;
      border-radius: 10px;
      box-shadow: 0px 8px 24px rgba(0,0,0,0.15);
    }

    h2 {
      color: #333;
    }

    .info {
      margin: 20px 0;
      line-height: 1.6;
    }

    .logout-btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #c0392b;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.3s;
    }

    .logout-btn:hover {
      background-color: #a93226;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .card {
      background: #ecf0f1;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: 0.3s;
      text-align: center;
    }

    .card:hover {
      background: #d0dfe6;
      transform: scale(1.03);
    }

    .card h4 {
      margin-top: 10px;
    }

    footer {
      background-color: #2c3e50;
      color: white;
      text-align: center;
      padding: 12px 0;
      position: fixed;
      bottom: 0;
      width: 100%;
      height:30px;
    }
    button{
      background-color:transparent;
      color: #2c3e50;
      border: none;
      font-size:20px;
    }
    button :hover{
      background: fixed;
      font-size:20px;
      font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
   transform: scale(2.03);
   box-shadow:2px 0px 0px #2c3e50;
   border-color: #333;
   border-radius: 5px;
    }
  </style>
</head>
<body>

<header>
  <img src="images.png" alt="Logo">
  <h1>Welcome to the Financial Management System</h1>
</header>

<div class="dashboard">
  <h2>Hello, <?php echo htmlspecialchars($fullname); ?> 👋</h2>
  <div class="info">
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($gender); ?></p>
  </div>

  <h3>📊 Dashboard Features</h3>
  <div class="features">
  <div class="card">
    <!-- Income Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" fill="#16a34a" viewBox="0 0 24 24" width="60" height="60" aria-hidden="true">
      <path d="M12 2C8.13 2 5 5.13 5 9c0 3.87 3.13 7 7 7s7-3.13 7-7c0-3.87-3.13-7-7-7zm0 12a5 5 0 110-10 5 5 0 010 10zM10 14v2h4v-2h-4z" />
    </svg>
    <h4>Track Income</h4>
    <p>Add, view, and manage your income sources.</p>
    <button><a href="track_income.php">Start</a></button>
  </div>

  <div class="card">
    <!-- Expenses Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" fill="#dc2626" viewBox="0 0 24 24" width="60" height="60" aria-hidden="true">
      <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.82 13l.86-2H17V8H8.14L7.3 4H4v2h2l3.6 7.59-1.35 2.45c-.2.36-.25.79-.15 1.18.18.7.83 1.18 1.56 1.18H19v-2H8.53l.29-.52z" />
    </svg>
    <h4>Track Expenses</h4>
    <p>Record and analyze your daily spending habits.</p>
    <button><a href="track_expenses.php">Start</a></button>
  </div>

  <div class="card">
    <!-- Monthly Reports Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" fill="#2563eb" viewBox="0 0 24 24" width="60" height="60" aria-hidden="true">
      <path d="M4 22h16v-2H4v2zm2-4h3v-7H6v7zm5 0h3v-10h-3v10zm5 0h3v-4h-3v4z" />
    </svg>
    <h4>Monthly Reports</h4>
    <p>Generate visual reports of your finances per month.</p>
    <button><a href="monthly_reports.php">Start</a></button>
  </div>

  <div class="card">
    <!-- Budget Planning Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" fill="#f59e0b" viewBox="0 0 24 24" width="60" height="60" aria-hidden="true">
      <path d="M11 2v20c5-0.5 9-4.8 9-10s-4-9.5-9-10zm1 2.5l6.3 6.3c-1.4 1.4-3.4 2.2-5.5 2.2V4.5z" />
    </svg>
    <h4>Budget Planning</h4>
    <p>Create and follow a personal budget.</p>
    <button><a href="budget_planning.php">Start</a></button>
  </div>

  <div class="card">
    <!-- Transaction History Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" fill="#6b7280" viewBox="0 0 24 24" width="60" height="60" aria-hidden="true">
      <path d="M12 20a8 8 0 1 0-7.4-4.9l-1.6 1.6V21h5v-2H7.1l1.8-1.8A7.978 7.978 0 0 0 12 20zm0-14a6 6 0 0 1 6 6h-2a4 4 0 1 0-4 4v-6h2v4.5l3.5 2.1-1 1.6L11 13v-7z" />
    </svg>
    <h4>Transaction History</h4>
    <p>Review your past transactions in detail.</p>
    <button><a href="transaction_history.php">Start</a></button>
  </div>

  <div class="card">
    <!-- Summary Report Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" fill="#8b5cf6" viewBox="0 0 24 24" width="60" height="60" aria-hidden="true">
      <path d="M4 19h3v-7H4v7zm6 0h3v-11h-3v11zm6 0h3v-4h-3v4z" />
    </svg>
    <h4>Summary Report</h4>
    <p>View your income vs expenses comparison with a clear chart.</p>
    <button><a href="summary_report.php">Start</a></button>
  </div>
</div>

  <p style="margin-top: 40px;">
    <a href="logout.php" class="logout-btn">Logout</a>
  </p>
</div>

<footer>
  <p>&copy; 2025 Financial Management System. All rights reserved.</p>
</footer>

</body>
</html>

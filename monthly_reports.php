<?php
session_start();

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

// Prepare arrays for months, income, expenses
$months = [];
$income_by_month = [];
$expenses_by_month = [];

// Query for income totals grouped by month
$sql_income = "SELECT MONTH(date) AS month, YEAR(date) AS year, SUM(amount) AS total_income 
               FROM income 
               WHERE user_email = ? 
               GROUP BY year, month 
               ORDER BY year, month";
$stmt = $conn->prepare($sql_income);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $key = $row['year'] . '-' . str_pad($row['month'], 2, '0', STR_PAD_LEFT);
    $months[$key] = $key;
    $income_by_month[$key] = (float)$row['total_income'];
}
$stmt->close();

// Query for expense totals grouped by month
$sql_expense = "SELECT MONTH(date) AS month, YEAR(date) AS year, SUM(amount) AS total_expenses 
               FROM expenses 
               WHERE user_email = ? 
               GROUP BY year, month 
               ORDER BY year, month";
$stmt = $conn->prepare($sql_expense);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $key = $row['year'] . '-' . str_pad($row['month'], 2, '0', STR_PAD_LEFT);
    $months[$key] = $key;
    $expenses_by_month[$key] = (float)$row['total_expenses'];
}
$stmt->close();
$conn->close();

// Sort months ascending
ksort($months);

// Prepare final arrays for chart
$labels = [];
$income_data = [];
$expense_data = [];

foreach ($months as $month) {
    $labels[] = date("M Y", strtotime($month . "-01"));
    $income_data[] = $income_by_month[$month] ?? 0;
    $expense_data[] = $expenses_by_month[$month] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Monthly Financial Report</title>
  <link rel="shortcut icon" href="images.png" type="image/x-icon">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f9fafc;
      display: flex;
      justify-content: center;
      padding: 40px 20px;
    }
    .container {
      max-width: 800px;
      width: 100%;
      background: #fff;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 {
      margin-bottom: 25px;
      color: #1f2937;
    }
    canvas {
      max-width: 100%;
      height: 400px !important;
    }
    a.back-link {
      margin-top: 25px;
      display: inline-block;
      color: #2563eb;
      font-weight: 600;
      text-decoration: none;
    }
    a.back-link:hover {
      text-decoration: underline;
      color: #1f2937;
      transition: background 0.3s;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>📅 Monthly Income vs Expenses Report</h2>
    <canvas id="monthlyReportChart"></canvas>
    <a href="dashboard.php" class="back-link">⬅ Back to Dashboard</a>
  </div>

  <script>
    const ctx = document.getElementById('monthlyReportChart').getContext('2d');

    const data = {
      labels: <?= json_encode($labels) ?>,
      datasets: [
        {
          label: 'Income',
          data: <?= json_encode($income_data) ?>,
          backgroundColor: 'rgba(22, 163, 74, 0.8)', // green
          borderColor: 'rgba(22, 163, 74, 1)',
          borderWidth: 1,
          borderRadius: 5,
          barPercentage: 0.6,
          categoryPercentage: 0.5
        },
        {
          label: 'Expenses',
          data: <?= json_encode($expense_data) ?>,
          backgroundColor: 'rgba(220, 38, 38, 0.8)', // red
          borderColor: 'rgba(220, 38, 38, 1)',
          borderWidth: 1,
          borderRadius: 5,
          barPercentage: 0.6,
          categoryPercentage: 0.5
        }
      ]
    };

    const config = {
      type: 'bar',
      data: data,
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => value.toLocaleString() + ' RWF',
              font: { size: 14, weight: '600' }
            },
            grid: {
              color: '#e0e7ff'
            }
          },
          x: {
            ticks: {
              font: { size: 13, weight: '600' }
            },
            grid: { display: false }
          }
        },
        plugins: {
          legend: {
            position: 'top',
            labels: { font: { size: 14 } }
          },
          tooltip: {
            callbacks: {
              label: ctx => ctx.parsed.y.toLocaleString() + ' RWF'
            }
          }
        }
      }
    };

    new Chart(ctx, config);
  </script>

</body>
</html>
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

// Total Income
$income_total = 0;
$sql = "SELECT SUM(amount) AS total_income FROM income WHERE user_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$stmt->bind_result($income_total);
$stmt->fetch();
$stmt->close();

// Total Expenses
$expense_total = 0;
$sql = "SELECT SUM(amount) AS total_expenses FROM expenses WHERE user_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$stmt->bind_result($expense_total);
$stmt->fetch();
$stmt->close();

$conn->close();

$balance = $income_total - $expense_total;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Financial Summary Report</title>
<link rel="shortcut icon" href="images.png" type="image/x-icon">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* Reset & base */
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #f9fafc;
      margin: 0;
      padding: 20px;
      color: #2e3440;
      display: flex;
      justify-content: center;
      min-height: 100vh;
      align-items: center;
    }

    .container {
      background: #fff;
      max-width: 720px;
      width: 100%;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      padding: 40px 30px 50px;
      text-align: center;
    }

    h2 {
      margin-bottom: 30px;
      font-weight: 600;
      font-size: 1.9rem;
      color: #1f2937;
      letter-spacing: 1px;
    }

    .cards {
      display: flex;
      justify-content: space-around;
      gap: 20px;
      margin-bottom: 40px;
      flex-wrap: wrap;
    }

    .card {
      flex: 1 1 180px;
      background: #f5f7fa;
      border-radius: 12px;
      padding: 25px 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      font-weight: 600;
      font-size: 1.2rem;
      color: #374151;
      transition: box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .card:hover {
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .income {
      color: #16a34a; /* Emerald Green */
      background: #d1fae5;
    }

    .expense {
      color: #dc2626; /* Red-600 */
      background: #fee2e2;
    }

    .balance {
      color: #2563eb; /* Blue-600 */
      background: #dbeafe;
    }

    .card .icon {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    /* Chart container */
    #chart-wrapper {
      max-width: 600px;
      margin: 0 auto 40px;
      padding: 20px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.07);
    }

    canvas {
      display: block;
      max-width: 100%;
      height: 320px !important;
    }

    a.back-link {
      display: inline-block;
      text-decoration: none;
      background: #2563eb;
      color: white;
      font-weight: 600;
      padding: 12px 28px;
      border-radius: 30px;
      transition: background-color 0.3s ease;
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
    }

    a.back-link:hover {
      background: #1e40af;
      box-shadow: 0 6px 18px rgba(30, 64, 175, 0.6);
    }

    @media (max-width: 600px) {
      .cards {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>📊 Financial Summary Report</h2>

    <div class="cards">
      <div class="card income">
        <div class="icon">💰</div>
        Total Income<br>
        <span><?= number_format($income_total, 2) ?> RWF</span>
      </div>
      <div class="card expense">
        <div class="icon">📉</div>
        Total Expenses<br>
        <span><?= number_format($expense_total, 2) ?> RWF</span>
      </div>
      <div class="card balance">
        <div class="icon">💼</div>
        Current Balance<br>
        <span><?= number_format($balance, 2) ?> RWF</span>
      </div>
    </div>

    <div id="chart-wrapper">
      <canvas id="summaryChart"></canvas>
    </div>

    <a href="dashboard.php" class="back-link">⬅ Back to Dashboard</a>
  </div>

  <script>
    const ctx = document.getElementById('summaryChart').getContext('2d');

    const data = {
      labels: ['Income', 'Expenses'],
      datasets: [{
        label: 'Amount (RWF)',
        data: [<?= $income_total ?>, <?= $expense_total ?>],
        backgroundColor: [
          'rgba(22, 163, 74, 0.8)',  // Emerald green
          'rgba(220, 38, 38, 0.8)'   // Red
        ],
        borderColor: [
          'rgba(22, 163, 74, 1)',
          'rgba(220, 38, 38, 1)'
        ],
        borderWidth: 1,
        borderRadius: 6
      }]
    };

    const config = {
      type: 'bar',
      data: data,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              // Format y-axis labels with thousands separators and RWF suffix
              callback: function(value) {
                return value.toLocaleString() + ' RWF';
              },
              font: {
                size: 14,
                weight: '600',
              }
            },
            grid: {
              color: '#e0e7ff'
            }
          },
          x: {
            ticks: {
              font: {
                size: 14,
                weight: '600',
              }
            },
            grid: {
              display: false
            }
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            enabled: true,
            callbacks: {
              label: function(context) {
                return context.parsed.y.toLocaleString() + ' RWF';
              }
            },
            backgroundColor: 'rgba(31, 41, 55, 0.9)',
            titleFont: { size: 16, weight: '600' },
            bodyFont: { size: 14 }
          }
        }
      }
    };

    new Chart(ctx, config);
  </script>
</body>
</html>

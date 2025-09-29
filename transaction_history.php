<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "financial_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Transaction History</title>
  <link rel="shortcut icon" href="images.png" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-3xl font-bold text-blue-700">Transaction History</h2>
      <a href="add_transaction.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Transaction
      </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
      <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        ✅ Transaction added successfully!
      </div>
    <?php endif; ?>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
      <table class="min-w-full table-auto text-sm">
        <thead class="bg-gray-200">
          <tr>
            <th class="py-3 px-4 text-left">Date</th>
            <th class="py-3 px-4 text-left">Type</th>
            <th class="py-3 px-4 text-left">Category</th>
            <th class="py-3 px-4 text-left">Amount</th>
            <th class="py-3 px-4 text-left">Description</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="py-2 px-4"><?= htmlspecialchars($row['transaction_date']) ?></td>
              <td class="py-2 px-4 font-semibold <?= $row['type'] === 'Income' ? 'text-green-600' : 'text-red-600' ?>">
                <?= htmlspecialchars($row['type']) ?>
              </td>
              <td class="py-2 px-4"><?= htmlspecialchars($row['category']) ?></td>
              <td class="py-2 px-4"><?= number_format($row['amount'], 2) ?></td>
              <td class="py-2 px-4"><?= htmlspecialchars($row['description']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>

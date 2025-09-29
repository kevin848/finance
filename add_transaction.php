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

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $date = $_POST['transaction_date'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, category, amount, description, transaction_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdss", $user_id, $type, $category, $amount, $description, $date);

    if ($stmt->execute()) {
        header("Location: transaction_history.php?success=1");
        exit();
    } else {
        $message = "Failed to add transaction: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Transaction</title>
    <link rel="shortcut icon" href="images.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-md rounded-lg p-8 max-w-lg w-full">
        <h2 class="text-2xl font-bold mb-4 text-blue-700">Add New Transaction</h2>

        <?php if ($message): ?>
            <div class="mb-4 text-red-600 font-medium"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block font-medium">Transaction Type</label>
                <select name="type" required class="w-full border rounded p-2">
                    <option value="Income">Income</option>
                    <option value="Expense">Expense</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Category</label>
                <input type="text" name="category" required class="w-full border rounded p-2" placeholder="e.g. Salary, Rent, Food">
            </div>

            <div>
                <label class="block font-medium">Amount</label>
                <input type="number" step="0.01" name="amount" required class="w-full border rounded p-2" placeholder="e.g. 1000.00">
            </div>

            <div>
                <label class="block font-medium">Transaction Date</label>
                <input type="date" name="transaction_date" required class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Description (optional)</label>
                <textarea name="description" class="w-full border rounded p-2" placeholder="Details..."></textarea>
            </div>

            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">Add Transaction</button>
            </div>
        </form>

        <a href="transaction_history.php" class="block text-center mt-4 text-blue-600 hover:underline">
            ← Back to Transaction History
        </a>
    </div>
</body>
</html>

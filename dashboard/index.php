<?php
session_start();
include "../config/db.php";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- Fetch Total Income ---
$income_query = "SELECT SUM(amount) AS total_income 
                 FROM expenses 
                 WHERE user_id='$user_id' AND type='income'";
$income_result = mysqli_query($conn, $income_query);
$income = mysqli_fetch_assoc($income_result)['total_income'];
if (!$income) $income = 0;

// --- Fetch Total Expense ---
$expense_query = "SELECT SUM(amount) AS total_expense 
                  FROM expenses 
                  WHERE user_id='$user_id' AND type='expense'";
$expense_result = mysqli_query($conn, $expense_query);
$expense = mysqli_fetch_assoc($expense_result)['total_expense'];
if (!$expense) $expense = 0;

// --- Calculate Balance ---
$balance = $income - $expense;

// --- Fetch category-wise expenses for chart ---
$chart_query = "SELECT c.name, SUM(e.amount) AS total
                FROM expenses e
                LEFT JOIN categories c ON e.category_id = c.id
                WHERE e.user_id='$user_id' AND e.type='expense'
                GROUP BY e.category_id";
$chart_result = mysqli_query($conn, $chart_query);

$categories = [];
$totals = [];
while ($row = mysqli_fetch_assoc($chart_result)) {
    $categories[] = $row['name'];
    $totals[] = $row['total'];
}
$filter_month = $_GET['month'] ?? date('Y-m');

$income_query = "SELECT SUM(amount) as total_income FROM expenses 
                 WHERE user_id='$user_id' AND type='income' AND DATE_FORMAT(expense_date,'%Y-%m')='$filter_month'";
$income_result = mysqli_query($conn, $income_query);
$income = mysqli_fetch_assoc($income_result)['total_income'] ?? 0;

$expense_query = "SELECT SUM(amount) as total_expense FROM expenses 
                  WHERE user_id='$user_id' AND type='expense' AND DATE_FORMAT(expense_date,'%Y-%m')='$filter_month'";
$expense_result = mysqli_query($conn, $expense_query);
$expense = mysqli_fetch_assoc($expense_result)['total_expense'] ?? 0;

$balance = $income - $expense;

// Category-wise chart filtered
$chart_query = "SELECT c.name, COALESCE(SUM(e.amount),0) as total
                FROM categories c
                LEFT JOIN expenses e 
                ON e.category_id = c.id AND e.user_id='$user_id' AND e.type='expense' AND DATE_FORMAT(e.expense_date,'%Y-%m')='$filter_month'
                WHERE c.user_id='$user_id'
                GROUP BY c.id";

                $chart_query = "SELECT c.name, COALESCE(SUM(e.amount),0) as total
                FROM categories c
                LEFT JOIN expenses e 
                  ON e.category_id = c.id 
                  AND e.user_id='$user_id' 
                  AND e.type='expense'
                WHERE c.user_id='$user_id'
                GROUP BY c.id";

$chart_result = mysqli_query($conn, $chart_query);

$categories = [];
$totals = [];
while($row = mysqli_fetch_assoc($chart_result)) {
    $categories[] = $row['name'];       // Category names
    $totals[] = $row['total'];          // Expense totals per category
}

// Generate random colors for chart dynamically
$backgroundColors = [];
for ($i = 0; $i < count($categories); $i++) {
    $backgroundColors[] = 'rgba(' . rand(0,255) . ',' . rand(0,255) . ',' . rand(0,255) . ',0.6)';
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Expense Tracker</span>
        <span class="text-light me-3">Hello, <?= $_SESSION['user_name'] ?></span>
        <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>


<!-- Dashboard Cards -->
<div class="container mt-4">
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            
            <div class="card shadow p-3">
                <h5>Total Income</h5>
                <h3 class="text-success">$<?= number_format($income, 2) ?></h3>
                <a href="../expenses/list.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow p-3">
                <h5>Total Expense</h5>
                <h3 class="text-danger">$<?= number_format($expense, 2) ?></h3>
                <a href="../expenses/list.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow p-3">
                <h5>Balance</h5>
                <h3 class="text-primary">$<?= number_format($balance, 2) ?></h3>
            </div>
        </div>
    </div>

        <form method="GET" class="mb-3">
        <label>Select Month:</label>
        <input type="month" name="month" class="form-control" value="<?= $_GET['month'] ?? date('Y-m') ?>" onchange="this.form.submit()">
        </form>
        
    <!-- Category-wise Expense Chart -->
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow p-3">
                <h5>Category-wise Expenses</h5>
                <canvas id="expenseChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow p-3">
                <h5>Quick Links</h5>
                <a href="../categories/list.php" class="btn btn-primary btn-sm mb-2">Manage Categories</a><br>
                <a href="../expenses/list.php" class="btn btn-primary btn-sm mb-2">Manage Expenses</a><br>
                <a href="../expenses/add.php" class="btn btn-success btn-sm">Add Income/Expense</a>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script>
const ctx = document.getElementById('expenseChart').getContext('2d');
const expenseChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: <?= json_encode($categories) ?>,
        datasets: [{
            label: 'Expense by Category',
            data: <?= json_encode($totals) ?>,
            backgroundColor: <?= json_encode($backgroundColors) ?>,
            borderWidth: 1
        }]
    }
});
</script>

</body>
</html>

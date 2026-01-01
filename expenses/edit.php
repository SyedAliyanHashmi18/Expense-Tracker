<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? 0;

// Fetch expense
$query = "SELECT * FROM expenses WHERE id='$id' AND user_id='$user_id'";
$result = mysqli_query($conn, $query);
$expense = mysqli_fetch_assoc($result);

// Fetch categories
$cat_query = "SELECT * FROM categories WHERE user_id='$user_id'";
$cat_result = mysqli_query($conn, $cat_query);

// Handle form submission
if (isset($_POST['update_expense'])) {
    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $type = $_POST['type'];
    $category_id = $_POST['category'];
    $expense_date = $_POST['date'];

    $update_query = "UPDATE expenses SET title='$title', amount='$amount', type='$type', category_id='$category_id', expense_date='$expense_date'
                     WHERE id='$id' AND user_id='$user_id'";

    mysqli_query($conn, $update_query);
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense/Income</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 col-md-6">
    <div class="card p-4 shadow">
        <h3>Edit Record</h3>
        <form method="POST">
            <input type="text" name="title" class="form-control mb-2" value="<?= $expense['title'] ?>" required>
            <input type="number" step="0.01" name="amount" class="form-control mb-2" value="<?= $expense['amount'] ?>" required>

            <select name="type" class="form-control mb-2" required>
                <option value="income" <?= $expense['type']=='income'?'selected':'' ?>>Income</option>
                <option value="expense" <?= $expense['type']=='expense'?'selected':'' ?>>Expense</option>
            </select>

            <select name="category" class="form-control mb-2" required>
                <?php while($row = mysqli_fetch_assoc($cat_result)) { ?>
                    <option value="<?= $row['id'] ?>" <?= $row['id']==$expense['category_id']?'selected':'' ?>>
                        <?= $row['name'] ?>
                    </option>
                <?php } ?>
            </select>

            <input type="date" name="date" class="form-control mb-2" value="<?= $expense['expense_date'] ?>" required>

            <button name="update_expense" class="btn btn-success">Update</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</htm

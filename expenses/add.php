<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
}

$user_id = $_SESSION['user_id'];

// Fetch categories for dropdown
$cat_query = "SELECT * FROM categories WHERE user_id='$user_id'";
$cat_result = mysqli_query($conn, $cat_query);

// Handle form submission
if (isset($_POST['add_expense'])) {
    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $type = $_POST['type']; // income or expense
    $category_id = $_POST['category'];
    $expense_date = $_POST['date'];

    $query = "INSERT INTO expenses (user_id, category_id, title, amount, type, expense_date)
              VALUES ('$user_id', '$category_id', '$title', '$amount', '$type', '$expense_date')";

    if (mysqli_query($conn, $query)) {
        $success = "Record added successfully!";
    } else {
        $error = "Failed to add record!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Expense/Income</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 col-md-6">
    <div class="card p-4 shadow">
        <h3>Add Expense / Income</h3>

        <?php if(isset($success)) echo "<p class='text-success'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
            <input type="number" step="0.01" name="amount" class="form-control mb-2" placeholder="Amount" required>

            <select name="type" class="form-control mb-2" required>
                <option value="">Select Type</option>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>

            <select name="category" class="form-control mb-2" required>
                <option value="">Select Category</option>
                <?php while($row = mysqli_fetch_assoc($cat_result)) { ?>
                    <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                <?php } ?>
            </select>

            <input type="date" name="date" class="form-control mb-2" required>

            <button name="add_expense" class="btn btn-success">Add Record</button>
            <a href="list.php" class="btn btn-secondary">View Records</a>
        </form>
    </div>
</div>

</body>
</html>

<?php

include "db.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$data = mysqli_query(
    $conn,
    "SELECT * FROM employees WHERE ID=$id"
);

$row = mysqli_fetch_assoc($data);

if (!$row) {
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>employee Details</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 700px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}
.header h2 {
    margin: 0;
    color: #4f46e5;
}
.button-group {
    display: flex;
    gap: 10px;
}
.button {
    display: inline-block;
    padding: 10px 18px;
    background: #4f46e5;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
}
.button.back {
    background: #6b7280;
}
.detail-item {
    margin-bottom: 14px;
    line-height: 1.6;
}
.detail-item b {
    width: 140px;
    display: inline-block;
    color: #111827;
}
@media print {
    body {
        background: white;
        padding: 0;
    }
    .container {
        box-shadow: none;
        border-radius: 0;
        margin: 0;
        padding: 0;
    }
    .button-group {
        display: none;
    }
}
</style>
<script>
function printDetails() {
    window.print();
}
</script>
</head>

<body>
<div class="container">
    <div class="header">
        <h2>employee Details</h2>
        <div class="button-group">
            <button class="button" onclick="printDetails()">Print / Save as PDF</button>
            <a class="button back" href="index.php">Back</a>
        </div>
    </div>

    <div class="detail-item">
        <b>ID:</b>
        <?= htmlspecialchars($row['ID']) ?>
    </div>

    <div class="detail-item">
        <b>FULL_NAME:</b>
        <?= htmlspecialchars($row['FULL_NAME']) ?>
    </div>

    <div class="detail-item">
        <b>Email:</b>
        <?= htmlspecialchars($row['EMAIL']) ?>
    </div>

    <div class="detail-item">
        <b>Department:</b>
        <?= htmlspecialchars($row['DEPARTMENT']) ?>
    </div>

    <div class="detail-item">
        <b>EMP_ROLE:</b>
        <?= htmlspecialchars($row['EMP_ROLE']) ?>
    </div>

    <div class="detail-item">
        <b>Salary:</b>
        ₹<?= htmlspecialchars($row['SALARY']) ?>
    </div>
</div>
</body>
</html>
<?php
include "db.php";

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $data = mysqli_query($conn,
    "SELECT * FROM employees
    WHERE FULL_NAME LIKE '%$search%'
    OR id LIKE '%$search%'
    OR EMAIL LIKE '%$search%'
    OR DEPARTMENT LIKE '%$search%'
    OR EMP_ROLE LIKE '%$search%'");
}
else
{
    $data = mysqli_query($conn,
    "SELECT * FROM employee_management.employees");
}
$result = mysqli_query($conn, "SELECT * FROM employee_management.employees");

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}


$total = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM employee_management.employees")
);

$developers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM employees WHERE EMP_ROLE='developer'")
);

$managers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM employees WHERE EMP_ROLE='manager'")
);
?>

<!DOCTYPE html>
<html>
<head>

<title>employee Management System</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="header">

<div class="title">
employee Management System
</div>

<a href="add_employee.php" class="btn">
Add employee
</a>

</div>

<div class="cards">

<div class="card">
<h3>Total employee</h3>
<h1><?= $total ?></h1>
</div>

<div class="card">
<h3>Developers</h3>
<h1><?= $developers ?></h1>
</div>

<div class="card">
<h3>Managers</h3>
<h1><?= $managers ?></h1>
</div>

</div>

<div class="search-box">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search employee">

<button type="submit">
Search
</button>

</form>

</div>

<table>

<tr>

<th>ID</th>
<th>FULL_NAME</th>
<th>Department</th>
<th>EMP_ROLE</th>
<th>Salary</th>
<th>Action</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($data))
{
?>

<tr>

<td><?= $row['ID'] ?></td>

<td>

<a href="employee_details.php?id=<?= $row['ID'] ?>">

<?= $row['FULL_NAME'] ?>

</a>

</td>

<td><?= $row['DEPARTMENT'] ?></td>

<td><?= $row['EMP_ROLE'] ?></td>

<td>₹<?= $row['SALARY'] ?></td>

<td>

<a
class="action-btn edit"
href="edit_employee.php?id=<?= $row['ID'] ?>">
Edit
</a>

<a
class="action-btn delete"
href="delete_employee.php?id=<?= $row['ID'] ?>">
Delete
</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>
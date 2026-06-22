<?php
include "db.php";

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM employee_management.employees WHERE ID=$id");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{
    $FULL_NAME = $_POST['FULL_NAME'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $EMP_ROLE = $_POST['EMP_ROLE'];
    $salary = $_POST['salary'];

    mysqli_query($conn,
    "UPDATE employees SET
    FULL_NAME='$FULL_NAME',
    email='$email',
    department='$department',
    EMP_ROLE='$EMP_ROLE',
    salary='$salary'
    WHERE ID=$id");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit employee</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
}

.card{
width:450px;
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,.3);
border-top:6px solid #10b981;
}

.back-btn{
display:inline-block;
text-decoration:none;
background:#0f172a;
color:white;
padding:8px 15px;
border-radius:8px;
margin-bottom:15px;
}

h1{
text-align:center;
color:blue;
margin-bottom:20px;
}

input{
width:100%;
padding:10px;
margin-top:5px;
margin-bottom:10px;
border:1px solid #ccc;
border-radius:8px;
font-size:15px;
}

button{
width:100%;
padding:12px;
border:none;
background:#10b981;
color:white;
font-size:16px;
font-weight:bold;
border-radius:10px;
cursor:pointer;
transition:.3s;
}

button:hover{
background:#059669;
}

</style>

</head>

<body>

<div class="card">

<a href="index.php" class="back-btn">← Dashboard</a>

<h1>✏️ Edit employee</h1>

<form method="POST">

FULL_NAME
<input type="text" name="FULL_NAME"
value="<?php echo $row['FULL_NAME']; ?>">

Email
<input type="email" name="email"
value="<?php echo $row['EMAIL']; ?>">

Department
<input type="text" name="department"
value="<?php echo $row['DEPARTMENT']; ?>">

EMP_ROLE
<input type="text" name="EMP_ROLE"
value="<?php echo $row['EMP_ROLE']; ?>">

Salary
<input type="number" name="salary"
value="<?php echo $row['SALARY']; ?>">

<button name="update">
✅ Update employee
</button>

</form>

</div>

</body>
</html>
<?php
include "db.php";

if(isset($_POST['save'])){

    $FULL_NAME = $_POST['FULL_NAME'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $EMP_ROLE = $_POST['EMP_ROLE'];
    $salary = $_POST['salary'];

    mysqli_query($conn,"
    INSERT INTO employees
    (FULL_NAME,email,department,EMP_ROLE,salary)

    VALUES

    ('$FULL_NAME','$email',
    '$department','$EMP_ROLE','$salary')
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add employee</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI,sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#2563eb,#4f46e5,#7c3aed);
}

.card{
width:450px;
background:white;
padding:20px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,.2);
}

.back-btn{
display:inline-block;
text-decoration:none;
background:#2563eb;
color:white;
padding:8px 15px;
border-radius:8px;
margin-bottom:15px;
}

h1{
text-align:center;
color:#4f46e5;
margin-bottom:20px;
}

input,select{
width:100%;
padding:10px;
margin-top:3px;
margin-bottom:10px;
border:1px solid #ccc;
border-radius:10px;
font-size:15px;
}

button{
width:100%;
padding:12px;
border:none;
background:#4f46e5;
color:white;
font-size:16px;
border-radius:10px;
cursor:pointer;
}

button:hover{
background:#3730a3;
}

</style>

</head>

<body>

<div class="card">

<a href="index.php" class="back-btn">← Dashboard</a>

<h1>Add employee</h1>

<form method="POST">

FULL_NAME
<input type="text" name="FULL_NAME" required>

Email
<input type="email" name="email" required>

Department
<select name="department" required>
<option value="">Select Department</option>
<option>SWD-1</option>
<option>SWD-2</option>
<option>HR</option>
<option>Accounts</option>
<option>Support</option>
</select>

Role
<select name="EMP_ROLE" required>
<option value="">Select EMP_ROLE</option>
<option>Developer</option>
<option>Senior Developer</option>
<option>Manager</option>
<option>HR</option>
<option>Tester</option>
<option>Team Lead</option>
</select>

Salary
<input type="number" name="salary" required>

<button name="save">
➕ Add employee
</button>

</form>

</div>

</body>
</html>
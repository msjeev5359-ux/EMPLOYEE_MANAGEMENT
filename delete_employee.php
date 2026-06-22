<?php

include "db.php";

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM employees WHERE ID=$id"
);

header("Location:index.php");

?>
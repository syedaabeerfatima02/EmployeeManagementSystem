<?php

require_once "db.php";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $id = $_POST['id'];

    $sql="DELETE FROM employees where id=:id";

    $stmt=$conn->prepare($sql);

    $stmt->execute([
     ':id'=>$id
    ]);

    echo "Employee Deleted Successfully!";
}

?>
<?php

require_once "db.php";



if($_SERVER["REQUEST_METHOD"] == "POST")
{

    $name = $_POST['name'];
    $employee_type = $_POST['employee_type'];
    $salary = $_POST['salary'];


   if(empty($name) || empty($employee_type) || empty($salary))
    {
        echo "All fields are required!";
    }
    else if(!is_numeric($salary) || $salary <= 0)
    {
        echo "Please enter a valid salary!";
    }
    else    
    {
        $sql = "INSERT INTO employees(name, employee_type, salary)
                VALUES(:name, :employee_type, :salary)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':employee_type' => $employee_type,
            ':salary' => $salary
        ]);

        echo "Employee Added Successfully!";
    }
}

?>

<form method="POST">
    <label>Name :</label><br/>
    <input type="text" name="name"/><br/><br/>

    <label>Employment Type :</label><br/>
    <select name="employee_type">
        <option value="FullTime">FullTime</option>
        <option value="PartTime">PartTime</option>
    </select><br/><br/>
    
    <label>Salary :</label><br/>
    <input type="number" name="salary"/><br/><br/>

    <button type="submit">Submit</button>
</form>
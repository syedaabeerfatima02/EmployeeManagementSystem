<?php

require_once "db.php";

$id = $_GET['id'];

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

        else{
        $sql = "UPDATE employees 
        SET name = :name, 
            employee_type = :employee_type, 
            salary = :salary 
        WHERE id = :id";

        $stmt=$conn->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':employee_type' => $employee_type,
            ':salary' => $salary,
            ':id' => $id
        ]);

        echo "Employee Updated Successfully!";
    }
    }
$sql="SELECT * FROM employees where id=:id";

$stmt=$conn->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$employee = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<form method="POST">
    <label>Name :</label><br/>
    <input type="text" name="name" value="<?php echo $employee['name'];?>"/><br/><br/>


    <label>Employment Type :</label><br/>
    <select name="employee_type">
        <option value="FullTime" <?php if($employee['employee_type'] == "FullTime") echo "selected"; ?>>
            FullTime
        </option>

        <option value="PartTime" <?php if($employee['employee_type'] == "PartTime") echo "selected"; ?>>
            PartTime
        </option>
    </select><br/><br/>

     <label>Salary :</label><br/>
     <input type="number" name="salary" value="<?php echo $employee['salary']; ?>"><br/><br/>

     <button type="submit">Update Employee</button>
</form>
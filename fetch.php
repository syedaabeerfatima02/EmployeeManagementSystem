<?php

require_once "db.php";

$search = $_GET['search'] ?? '';

if($search != '')
{
    $sql = "SELECT * FROM employees WHERE name LIKE :search";
    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':search' => "%$search%"
    ]);
}
else
{
    $sql = "SELECT * FROM employees";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
}

$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<br><br>";


?>
<form method="GET">
    <input type="text" name="search" placeholder="Search Employee by Name">
    <button type="submit">Search</button>
</form>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Employment Type</th>
        <th>Salary</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>
    <?php

    foreach($employees as $employee)
    {
        echo "<tr>";
         echo "<td>" . $employee['id'] . "</td>";
         echo "<td>" . $employee['name'] . "</td>";
         echo "<td>" . $employee['employee_type'] . "</td>";
         echo "<td>" . $employee['salary'] . "</td>";
         echo "<td>" . $employee['created_at'] . "</td>";
         echo "<td>
            <form method='POST' action='delete_employee.php'>
                <input type='hidden' name='id' value='" . $employee['id'] . "'>
                <button type='submit'>Delete</button>
            </form>
            <a href='edit_employee.php?id=" . $employee['id'] . "'>
                Edit
            </a>
        </td>";
        echo "</tr>";
      
    }

    ?>
</table>
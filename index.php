<?php
require_once 'db_connect.php';

try {
    // $query = "SELECT * FROM employees";
    $query = "SELECT * FROM employees ORDER BY salary DESC";
    // $query = "SELECT * FROM employees WHERE department = 'HR' ORDER BY salary DESC";

    $stmt = $pdo -> prepare($query);
    $stmt -> execute();

    $employees = $stmt -> fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>day2_project</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #5b0c8f;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #c0ebaf;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Employees Records
        
    </h2>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Salary</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($employees as $emp): ?>
                <?php 
                    $rowStyle = '';

                    if ($emp['department'] === 'IT') {
                        $rowStyle="font-weight: bold";
                    }

                    if ($emp['department'] === 'Finance') {
                        $rowStyle="background-color: green";
                    }

                    if ($emp['salary'] == 51000) {
                        $rowStyle="background-color: blue; color: white";

                    }

                ?>
                <!-- <tr <?php // if ($emp['department'] === 'IT") echo 'style="background-color: #dff0d8;"'; ?>> -->
                <tr style="<?php echo $rowStyle; ?>">
                    <td><?php echo htmlspecialchars($emp['id']); ?></td>
                    <td><?php echo htmlspecialchars($emp['first_name']); ?></td>
                    <td><?php echo htmlspecialchars($emp['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($emp['email']); ?></td>
                    <td><?php echo htmlspecialchars($emp['department']); ?></td>
                    <td><?php echo htmlspecialchars($emp['salary']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
</body>
</html>
<?php



$lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';


$host = 'localhost';
$user = 'root';
$password = 'mysql';     
$database = 'student_directory';


$conn = new mysqli($host, $user, $password, $database);


if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$students = [];
$errorMsg = '';
if ($lastName !== '') {
    
    if ($stmt = $conn->prepare("CALL search_students(?)")) {
        $stmt->bind_param("s", $lastName);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
            $result->free();
        }

        $stmt->close();

        
        while ($conn->more_results() && $conn->next_result()) {
            $tmp = $conn->use_result();
            if ($tmp instanceof mysqli_result) {
                $tmp->free();
            }
        }
    } else {
        $errorMsg = 'Error preparing statement: ' . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - Student Directory</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/main.js"></script>
</head>
<body>
    <h1>Search Results</h1>

    <p><a href="index.php">Back to search</a></p>

    <?php if ($lastName === ''): ?>
        <p>No last name was provided.</p>
    <?php elseif ($errorMsg !== ''): ?>
        <p><?php echo htmlspecialchars($errorMsg); ?></p>
    <?php elseif (empty($students)): ?>
        <p>No students found with last name starting with: <strong><?php echo htmlspecialchars($lastName); ?></strong></p>
    <?php else: ?>
        <p>Showing results for last name starting with: <strong><?php echo htmlspecialchars($lastName); ?></strong></p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First name</th>
                    <th>Last name</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['id']); ?></td>
                        <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>

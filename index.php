<?php
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Directory Final Project</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/main.js"></script>
</head>
<body>
    <h1>Student Directory Final Project</h1>

    <p>Austyn Lee</p>
    <p><?php echo date('F j, Y'); ?></p>

    <form method="POST" action="search.php">
        <label for="last_name">Search by Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>
        <input type="submit" value="Search">
    </form>
</body>
</html>

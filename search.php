<?php
// Database Connection
$con = new mysqli("localhost", "root", "", "movies");
mysqli_select_db($con, "movies");
// Connection Error Checking
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Get Search Query
if (isset($_GET['q'])) {
    $search = $con->real_escape_string($_GET['q']);
    
    // Step 1: Get all table names from category table
    $categoryQuery = "SELECT c_type FROM categories";
    $categoryResult = $con->query($categoryQuery);

    if ($categoryResult->num_rows > 0) {
        $found = false;

        while ($catRow = $categoryResult->fetch_assoc()) {
            $tableName = $catRow['c_type'];

            // Step 2: Check if the search query exists in this table
            $sql = "SELECT * FROM `$tableName` WHERE name LIKE '%$search%'";
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                $found = true;
                while ($row = $result->fetch_assoc()) {
                    $hi = basename($row['name']); // Security fix
                    
                    // Step 3: Check if related PHP file exists
                    $filePath = $hi . ".php";
                    if (file_exists($filePath)) {
                        include $filePath;
                    } else {
                        echo "<p>File not found: " . htmlspecialchars($filePath) . "</p>";
                    }
                }
            }
        }

        if (!$found) {
            echo "<p>No results found.</p>";
        }
    } else {
        echo "<p>No categories found.</p>";
    }
}

$con->close();
?>

<?php
$servername = "localhost";
$username = "root"; // Database username
$password = ""; // Database password
$dbname = "movie_data"; // Change to your database name

// Create connection
$con = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = $_POST["category_id"];
    $movie_id = $_POST["movie_id"];

    // Check if the IDs are not empty
    if (!empty($category_id) && !empty($movie_id)) {
        // First, find out which table the category_id belongs to
        $tableQuery = "SELECT c_type FROM categories WHERE c_id = ?";
        $stmtTable = $con->prepare($tableQuery);
        $stmtTable->bind_param("i", $category_id);
        $stmtTable->execute();
        $resultTable = $stmtTable->get_result();
        
        if ($resultTable->num_rows > 0) {
            $row = $resultTable->fetch_assoc();
            $tableName = $row["c_type"];

            // Now delete from the identified table
            $sql = "DELETE FROM $tableName WHERE c_id = ? AND id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("ii", $category_id, $movie_id);

            if ($stmt->execute()) {
                echo "<script>alert('Movie deleted successfully from $tableName!'); window.location.href='delete.php';</script>";
            } else {
                echo "<script>alert('Error deleting movie: " . $stmt->error . "');</script>";
            }
            
            $stmt->close();
        } else {
            echo "<script>alert('Invalid Category ID. No matching table found.');</script>";
        }

        $stmtTable->close();
    } else {
        echo "<script>alert('Please enter both Category ID and Movie ID.');</script>";
    }
}
$con->close();
?>

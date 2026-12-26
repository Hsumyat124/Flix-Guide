<?php
$con=mysqli_connect("localhost","root","","movies");
mysqli_select_db($con,"movies");
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $con->real_escape_string($_POST['name']);
    $password = $_POST['password'];

    // Check if User is Admin
    $adminResult = $con->query("SELECT * FROM admin WHERE name = '$name'");
    if ($adminResult->num_rows == 1) {
        $admin = $adminResult->fetch_assoc();

        // ✅ Direct Password Comparison (No Hashing)
        if ($password === $admin['password']) { 
            $_SESSION['adminname'] = $admin['name'];
            header("Location: admin.php"); // Redirect to Admin Page
            exit();
        } else {
            echo "Invalid Admin Password!";
            exit();
        }
    }

    // Check if User is Normal User
    $userResult = $con->query("SELECT * FROM users WHERE name = '$name'");
    if ($userResult->num_rows == 1) {
        $user = $userResult->fetch_assoc();

        // ✅ Direct Password Comparison (No Hashing)
        if ($password === $user['password']) { 
            $_SESSION['username'] = $user['name'];
            header("Location: index.php"); // Redirect to User Home Page
            exit();
        } else {
            echo "Invalid User Password!";
            exit();
        }
    }

    // If No Matching User Found
    echo "User not found!";
}

$con->close();
?>


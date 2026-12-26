<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "movies"; // Database name ကို သင့်လိုက်ပြောင်းပါ

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");


// Insert Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $c_id = $_POST["c_id"];
    $id= $_POST["id"];
    $name = $_POST["name"];
    $main_name = $_POST["main_name"];
    $director_name = $_POST["director_name"];
    $time = $_POST["time"];
    $type = $_POST["type"];
    $rate = $_POST["rate"];
    $duration = $_POST["duration"];
    $review = $_POST["review"];
    $image = $_POST["image"];
    $video = $_POST["video"];
    $link = $_POST["link"];



$stmt = $conn->prepare("INSERT INTO thriller_movie (c_id, id, name, main_name, director_name, time, type, rate, duration, review, image, video, link) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssisidssss", $c_id,$id, $name, $main_name, $director_name, $time, $type, $rate, $duration, $review, $image, $video, $link);

    if ($stmt->execute()) {
        echo "<script>alert('Data Inserted Successfully');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    }



if (isset($_GET["delete"]) && !empty($_GET["delete"])) {
    $id = intval($_GET["delete"]); // Ensure it's an integer
    $stmt = $conn->prepare("DELETE FROM thriller_movie WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data Deleted Successfully'); window.location.href='b7.php';</script>";
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    $stmt->close();
}



// Get All Data
$sql = "SELECT c_id,id, name, image FROM thriller_movie ORDER BY id DESC";
$result = $conn->query($sql);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert & Display Data & Delete</title>
   <link rel="stylesheet" href="b.css" type="text/css">
   <style>
              #insertForm {
            display: none;
            width: 300px;
            padding: 20px;
            background: #f4f4f4;
            border-radius: 5px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            position: absolute;
            top: 50px;
            left: 50px;
        }
        table {
            width: 70%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        img {
            width: 100px;
            height: 90px;
        }
        .aa {
    border-collapse: collapse;
    width: 100%;
    border: none; /* Table ဘောင်ကိုဖျောက်ခြင်း */
}

.aa td, .aa th {
    border: none; /* Cell (td, th) ဘောင်ကိုဖျောက်ခြင်း */
    padding: 2px; /* အတွင်း Padding */
}

.aa input, .aa textarea {
    width: 100%; /* Input field များကို table width နှင့်လိုက်စေခြင်း */
}

       
    </style>
</head>
<!-- <body> -->
<body>
    <div class="containers">
        <div class="navigation">
            <ul>
                <li>
                   <a href="">
                        <span class="icon"><ion-icon name="film-outline"></ion-icon></span></ion-icon></span>
                        <span class="title"><h1>Flix Guide</h1></span>
                    </a>
                </li>
                <li>
                    <a href="admin.php">
                        <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                        <span class="title">Home</span>
                    </a>
                </li>
                <li>
                    <a href="b1.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Popular</span>
                    </a>
                </li>
                <li>
                    <a href="b2.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Latest</span>
                    </a>
                </li>
                <li>
                    <a href="b3.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Trend</span>
                    </a>
                </li>
                <li>
                    <a href="b4.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Action</span>
                    </a>
                </li>
                <li>
                    <a href="b5.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Horror</span>
                    </a>
                </li>
                <li>
                    <a href="b6.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Comedy</span>
                    </a>
                </li>
                <li>
                    <a href="b7.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Thriller</span>
                    </a>
                </li>
                <li>
                    <a href="b8.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Romantic</span>
                    </a>
                </li>
                <li>
                    <a href="b9.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Cartoon</span>
                    </a>
                </li>
                <li>
                    <a href="b10.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Others</span>
                    </a>
                </li>
                <li>
                    <a href="b11.php">
                        <span class="icon"><ion-icon name="folder-open-outline"></ion-icon></span>
                        <span class="title">Top10</span>
                    </a>
                </li>
                <li>
                    <a href="index.php">
                        <span class="icon"><ion-icon name="log-out-outline"></ion-icon></span>
                        <span class="title">Logout</span>
                    </a>
                </li>
            </ul>
        </div>

        
        <button onclick="toggleForm()" style="margin-left: 325px;">Insert New Data</button>

    <div id="insertForm" style="display:none;left: 500px;" >
        <h2>Insert Movie Data</h2>
        <form method="POST">
          
            <table class="aa" style="width:100%;">
            <tr><td>Category ID:</td> 
        <td><input type="number" name="c_id" required></td></tr>
        <tr><td>Table ID:</td> 
        <td><input type="number" name="id" required></td></tr>
        <tr><td>Name:</td>  
        <td><input type="text" name="name" required></td></tr>
        <tr><td>Main Name:</td> 
        <td><input type="text" name="main_name"></td></tr>
        <tr><td>Director Name:</td> 
        <td><input type="text" name="director_name"></td></tr>
        <tr><td>Time (mins):</td> 
        <td><input type="number" name="time"></td></tr>
        <tr><td>Type:</td> 
        <td><input type="text" name="type"></td></tr>
        <tr><td>Rate:</td> 
        <td><input type="text" name="rate"></td></tr>
        <tr><td>Duration:</td> 
        <td><input type="text" name="duration"></td></tr>
        <tr><td>Review:</td> 
        <td><textarea name="review"></textarea></td></tr>
        <tr><td>Image URL:</td> 
        <td><input type="text" name="image"></td></tr>
        <tr><td>Video URL: </td> 
        <td><input type="text" name="video"></td></tr>
        <tr><td>Link: </td> 
        <td><input type="text" name="link"></td></tr>
        <tr><td></td><td><button type="submit" style="padding: 5px;">Submit</button> <button type="button" onclick="toggleForm()" style="padding: 5px;">Close</button></td></tr>
    </table>
        </form>
    </div>

    <!-- Display Data in Table -->
    <h2 style="margin-left: 325px;">Movie List</h2>
    <table style="margin-left: 325px;" >
        <tr>
            <th>Category ID</th>
            <th>Name</th>
            <th>Image</th>
            <th>Action</th> <!-- Action Column -->
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['c_id']}</td>
                        <td>{$row['name']}</td>
                        <td><img src='{$row['image']}' alt='Movie Image'></td>
                        <td>
                            <a href='b7.php?delete={$row['id']}' onclick=\"return confirm('Are you sure?')\">
                                <button class='delete-btn'>Delete</button>
                            </a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No data available</td></tr>";
        }
        ?>
    </table>

    <script>
        function toggleForm() {
            var form = document.getElementById("insertForm");
            if (form.style.display === "none") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    </script>
   

        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    </body>
    </html>
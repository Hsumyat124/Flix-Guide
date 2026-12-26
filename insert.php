<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "movie_data";

// Database Connection
$con= new mysqli($host, $user, $password, $database);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Only process POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $c_id = $_POST['id'];
    $name = $_POST['name'];
    $director = $_POST['director'];
    $year = $_POST['date'];
    $main_character = $_POST['maincharacter'];
    $movie_type = $_POST['type'];
    $link = $_POST['link'];
    $review = $_POST['review'];

    // **Category ID Mapping**
    $categories = [
        1 => "action1",
        2 => "funny",
        3 => "horror",
        4 => "thriller"
    ];

    if (!array_key_exists($c_id, $categories)) {
        echo "<script>alert('Invalid Category ID!'); window.location.href='insert.html';</script>";
        exit();
    }

    $table_name = $categories[$c_id];

    // **Image Upload**
    $image_path = NULL;
    if (!empty($_FILES['photo']['name'])) {
        $image_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($image_ext, $allowed_exts)) {
            echo "<script>alert('Invalid Image Format! Only JPG, PNG, GIF allowed.'); window.location.href='insert.html';</script>";
            exit();
        }

        $image_name = time() . "_" . basename($_FILES['photo']['name']);
        $image_path = "image1/" . $image_name;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $image_path)) {
            echo "<script>alert('Image upload failed!');</script>";
            $image_path = NULL;
        }
    }

    // **Video Upload**
    $video_path = NULL;
    if (!empty($_FILES['video']['name'])) {
        $video_ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
        $allowed_video_exts = ['mp4', 'avi', 'mkv'];

        if (!in_array($video_ext, $allowed_video_exts)) {
            echo "<script>alert('Invalid Video Format! Only MP4, AVI, MKV allowed.'); window.location.href='insert.php';</script>";
            exit();
        }

        $video_name = time() . "_" . basename($_FILES['video']['name']);
        $video_path = "image1/" . $video_name;
        if (!move_uploaded_file($_FILES['video']['tmp_name'], $video_path)) {
            echo "<script>alert('Video upload failed!');</script>";
            $video_path = NULL;
        }
    }

    // **Insert Data using Prepared Statement**
    $stmt = $con->prepare("INSERT INTO $table_name (c_id,act_name, actd_name, act_time, actm_name, act_type, act_link, act_image, act_video, act_review) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssssssss", $c_id,$name, $director, $year, $main_character, $movie_type, $link, $image_path, $video_path, $review);

    if ($stmt->execute()) {
        echo "<script>alert('Movie Added Successfully!'); window.location.href='addmovie.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$con->close();
?>

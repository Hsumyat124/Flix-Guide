<?php
$con = mysqli_connect("localhost", "root", "", "movies");
mysqli_select_db($con, "movies");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$loggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Flix
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&display=swap" rel="stylesheet">
    <!-- OWL CAROUSEL -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
    <!-- BOX ICONS -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <!-- APP CSS -->
    <link rel="stylesheet" href="grid.css">
    <link rel="stylesheet" href="app.css">
    <link rel="stylesheet" href="action.css">
    <style>

.profile-box {
    position: relative;
    display: inline-block;
    cursor: pointer;
}
.profile-box img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
     border: 2px solid #007bff; Blue border */
  } 



.profile-box span {
    display: block;
    margin-top: -5px; /* Move username up */
    font-size: 14px;
    font-weight: bold;
    color: white;
}

.logout-box {
    display: none;
    position: absolute;
    top: 40px; /* Adjusted spacing */
    right: 0;
    background: #fff;
    border-radius: 8px;
    padding: 6px 10px; /* Reduced padding */
    width: 120px; /* Smaller width */
    box-shadow: 0px 3px 6px rgba(0, 0, 0, 0.15); /* Smaller shadow */
    z-index: 100;
    transition: all 0.3s ease-in-out;
}

.logout-box a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
    display: block;
    text-align: center;
    padding: 4px 8px; /* Smaller padding for links */
    border-radius: 5px;
    transition: background 0.2s ease-in-out;
}

.logout-box a:hover {
    background:rgb(214, 65, 60);
    color: white;
}


         .movie-name {
            font-size: 20px;
            color: white; /* Default Link Color */
            text-decoration: none; /* Remove underline */
            transition: color 0.3s ease-in-out; /* Smooth Transition */
        }
        
        .movie-name:hover {
            color:rgb(207, 45, 56); /* Change color on hover */
            text-decoration: underline; /* Optional underline */
        }
        

</style>
</head>

<body>

<?php
// session_start();
$loggedIn = isset($_SESSION['username']); // User Login ဝင်ထား/မဝင်ထား စစ်မယ်
?>

<!-- NAV -->
<div class="nav-wrapper">
    <div class="container">
        <div class="nav">
            <a href="#" class="logo">
                <i class='bx bx-movie-play bx-tada main-color'></i>Flix<span class="main-color"> Guide</span>
            </a>
            <ul class="nav-menu" id="nav-menu" style="margin-left: 260px;">
                    <li><a href="index.php">HOME</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropbtn" >GENRE</a>
                        <ul class="dropdown-content" style="display:none;left: 610px;">
                        <li><a href="action.php" style="padding-left:12px;">Action</a></li>
                            <li><a href="horror.php"  style="padding-left:12px;">Horror</a></li>
                            <li><a href="comedy.php"  style="padding-left:12px;">comedy</a></li>
                            <li><a href="thriller.php"  style="padding-left:12px;">Thriller</a></li>
                            <li><a href="romatic.php"  style="padding-left:12px;">Romantic</a></li>
                            <li><a href="cartoon.php"  style="padding-left:12px;">Cartoon</a></li>
                            <li><a href="others.php" style="padding-left:12px;">Others</a></li>
                        </ul>
                    </li>
                <li><a href="review.php">Review</a></li>
                <li><a href="top10.php">Top 10</a></li>
                <li><a href="about.php">ABOUT</a></li>
            </ul>

            <div class="search-box">
                <form method="GET" action="search.php" style="margin-right: 5px;margin-left: 90px;">
                    <input type="text" name="q" placeholder="Search for movies...">
                    <button type="submit">Search</button>
                </form>
            </div>

            <?php if ($loggedIn): ?>
                <!-- ✅ Case 2: Login ဝင်ထားရင် Username & Logout Button ပြမယ် -->
                <div class="profile-container" id="profileContainer">
                    <div class="profile-box">
                        <img src="image/photo_2025-03-12_08-53-15.jpg" id="profilePhoto" alt="Profile Photo" style="margin-top: 33px";>
                        <span id="displayName"><?php echo $_SESSION['username']; ?></span>
                        <div id="logoutBox" class="logout-box" style="display: none;left: -40px;margin-top:75px;">
                            <a href="logout.php">Logout</a> <!-- Logout Button -->
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- ✅ Case 1: Login မဝင်ရသေးရင် Sign in Button ပြမယ် -->
                <ul class="nav-menu" style="margin-left:px;margin-right:-150px;padding-right:105px;">
                    <a href="login.php" class="btn btn-hover" id="loginBtn">
                        <span>Sign in</span>
                    </a>
                </ul>
            <?php endif; ?>

            <div class="hamburger-menu" id="hamburger-menu">
                <div class="hamburger"></div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const profileBox = document.querySelector(".profile-box");
    const logoutBox = document.getElementById("logoutBox");

    profileBox.addEventListener("click", function (event) {
        event.stopPropagation(); // Prevent closing when clicking on profileBox
        logoutBox.style.display = logoutBox.style.display === "block" ? "none" : "block";
    });

    // Close when clicking outside
    document.addEventListener("click", function (event) {
        if (!profileBox.contains(event.target)) {
            logoutBox.style.display = "none";
        }
    });
});

</script>
<div class="movie-container">
<?php
    // $con = mysqli_connect("localhost", "root", "", "movies");

    // if (!$con) {
    //     die("Connection failed: " . mysqli_connect_error());
    // }
    
    // SQL query
    $sql = "SELECT * FROM romatic_movie WHERE c_id='8'";
    $result = $con->query($sql);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='movie'>";
            
            // Name ကို Filename ဖြစ်အောင် ပြောင်း (e.g., "John Wick" -> "John_Wick.php")
            $filename = strtolower(str_replace(" ", " ", $row["name"])) . ".php";
            
            // Movie Image & Name ကို Click လုပ်ရင် $filename သို့ သွားနိုင်အောင်
           
            echo "<img src='" . $row["image"] . "' alt='Movie Image' style='height:90%;width:100%;'>";
            echo "<a class='movie-name' href='$filename'>";
            echo "<h3>" . $row["name"] . "</h3>";
            echo "</a>";

            echo "</div>";
        }
    } else {
        echo "<p>No records found!</p>";
    }
    
    $con->close();
    ?>
</div>

    
    
<!-- FOOTER SECTION -->
<footer class="section">
        <div class="container">
            <div class="row">
                <div class="col-4 col-md-6 col-sm-12">
                    <div class="content">
                        <a href="#" class="logo">
                            <i class='bx bx-movie-play bx-tada main-color'></i>Fl<span class="main-color">i</span>x
                        </a>
                        <a href="">Questions? Contact us</a>
                        <div class="social-list">
                            <a href="#" class="social-item">
                                <i class="bx bxl-facebook"></i>
                            </a>
                            <a href="#" class="social-item">
                                <i class="bx bxl-twitter"></i>
                            </a>
                            <a href="#" class="social-item">
                                <i class="bx bxl-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-8 col-md-6 col-sm-12">
                    <div class="row">
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Flix</b></p>
                                <ul class="footer-menu">
                                    <li><a href="#">FAQ</a></li>
                                    <li><a href="#">Media Center</a></li>
                                    <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Terms & Condition</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Browse</b></p>
                                <ul class="footer-menu">
                                    <li><a href="#">About us</a></li>
                                    <li><a href="#">My profile</a></li>
                                    <li><a href="#">User Guide</a></li>
                                    <li><a href="#">Contacts</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Help</b></p>
                                <ul class="footer-menu">
                                    <li><a href="#">Legal Notices</a></li>
                                    <li><a href="#">Help Center</a></li>
                                    <li><a href="#">Cookie Performances</a></li>
                                    <li><a href="#">Account</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Download app</b></p>
                                <ul class="footer-menu">
                                    <li>
                                        <a href="#">
                                            <img src="./image/google-play.png" alt="">
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <img src="./image/app-store.png" alt="">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- END FOOTER SECTION -->

    <!-- SCRIPT -->
    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <!-- OWL CAROUSEL -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous"></script>
    <!-- APP SCRIPT -->
    <script src="app.js"></script>

</body>

</html>
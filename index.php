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

<div class="hero-section">
    <!-- HERO SLIDE -->
    <div class="hero-slide">
        <div class="owl-carousel carousel-nav-center" id="hero-carousel">
            <?php
            $con = mysqli_connect("localhost", "root", "", "movies");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // SQL query
            $sql = "SELECT * FROM index_main WHERE c_id='1'";
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Filename ပြောင်းလဲခြင်း (e.g., "John Wick" -> "john_wick.php")
                    $filename = strtolower(str_replace(" ", "_", $row["name"])) . ".php";

                    // Rating (7.0 - 10.0)
                    $rating = number_format(rand(70, 100) / 10, 1);

                    // Time (90 - 180 mins)
                    $time = rand(90, 180) . " mins";

                    // Resolution (HD or 4K)
                    $resolution = (rand(0, 1) == 1) ? "HD" : "4K";

                    // Description list
                    $descriptions = [
                        "An action-packed thrill ride that will keep you on the edge of your seat.",
                        "Experience the ultimate showdown with breathtaking visuals and story.",
                        "A heart-racing adventure filled with unexpected twists and turns.",
                        "An epic tale of heroism and sacrifice, with stunning cinematography.",
                        "A visually stunning masterpiece that blends action with emotion."
                    ];

                    // Random description
                    $description = $descriptions[array_rand($descriptions)];
            ?>
                    <!-- SLIDE ITEM -->
                    <div class="hero-slide-item">
                        <img src="<?= $row["image"] ?>" alt="<?= $row["name"] ?>">
                        <div class="overlay"></div>
                        <div class="hero-slide-item-content">
                            <div class="item-content-wraper">
                                <div class="item-content-title top-down">
                                    <h3><?= $row["name"] ?></h3>
                                </div>
                                <div class="movie-infos top-down delay-2">
                                    <div class="movie-info">
                                        <i class="bx bxs-star"></i>
                                        <span><?= $rating ?></span>
                                    </div>
                                    <div class="movie-info">
                                        <i class="bx bxs-time"></i>
                                        <span><?= $time ?></span>
                                    </div>
                                    <div class="movie-info">
                                        <span><?= $resolution ?></span>
                                    </div>
                                </div>
                                <div class="item-content-description top-down delay-4">
                                    <?= $description ?>
                                </div>
                                <div class="item-action top-down delay-6">
                                    <a href="<?= $filename ?>" class="btn btn-hover">
                                        <i class="bx bxs-right-arrow"></i>
                                        <span>More Info</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>No records found!</p>";
            }

            $con->close();
            ?>
        </div>
    </div>
</div>

    <div class="section">
    <div class="container">
        <div class="section-header">
            Latest Movies in 2025
        </div>
        <div class="movies-slide carousel-nav-center owl-carousel">
            <?php
            $con = mysqli_connect("localhost", "root", "", "movies");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // SQL query
            $sql = "SELECT * FROM latest_movie WHERE c_id='2'";
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Filename ပြောင်းလဲခြင်း (e.g., "John Wick" -> "john_wick.php")
                    $filename = strtolower(str_replace(" ", "_", $row["name"])) . ".php";
            ?>
                    <!-- MOVIE ITEM -->
                    <a href="<?= $filename ?>" class="movie-item">
                        <img src="<?= $row["image"] ?>" alt="Movie Image"  style='height:80%;width:90%;'>
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                                <h3><?= $row["name"] ?></h3>
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <i class="bx bxs-star"></i>
                                    <span><?= rand(7, 10) ?>.<?= rand(0, 9) ?></span> <!-- Rating ကို random ပြောင်း -->
                                </div>
                                <div class="movie-info">
                                    <i class="bx bxs-time"></i>
                                    <span><?= rand(90, 180) ?> mins</span> <!-- Time ကို random ပြောင်း -->
                                </div>
                                <div class="movie-info">
                                    <span><?= (rand(0, 1) == 1) ? "HD" : "4K" ?></span> <!-- HD or 4K ပြောင်း -->
                                </div>
                            </div>
                        </div>
                    </a>
            <?php
                }
            } else {
                echo "<p>No records found!</p>";
            }

            $con->close();
            ?>
        </div>
    </div>
</div>
<!-- END MOVIE ITEM -->    <!-- LATEST SERIES SECTION -->
   
    <!-- LATEST CARTOONS SECTION -->
    <div class="section">
        <div class="container">
            <div class="section-header">
                Trend Movies
            </div>
            <div class="movies-slide carousel-nav-center owl-carousel">
            <?php
            $con = mysqli_connect("localhost", "root", "", "movies");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // SQL query
            $sql = "SELECT * FROM trend_movie WHERE c_id='3'";
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Filename ပြောင်းလဲခြင်း (e.g., "John Wick" -> "john_wick.php")
                    $filename = strtolower(str_replace(" ", "_", $row["name"])) . ".php";
            ?>
                    <!-- MOVIE ITEM -->
                    <a href="<?= $filename ?>" class="movie-item">
                        <img src="<?= $row["image"] ?>" alt="Movie Image" style='height:80%;width:90%;'>
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                                <h3><?= $row["name"] ?></h3>
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <i class="bx bxs-star"></i>
                                    <span><?= rand(7, 10) ?>.<?= rand(0, 9) ?></span> <!-- Rating ကို random ပြောင်း -->
                                </div>
                                <div class="movie-info">
                                    <i class="bx bxs-time"></i>
                                    <span><?= rand(90, 180) ?> mins</span> <!-- Time ကို random ပြောင်း -->
                                </div>
                                <div class="movie-info">
                                    <span><?= (rand(0, 1) == 1) ? "HD" : "4K" ?></span> <!-- HD or 4K ပြောင်း -->
                                </div>
                            </div>
                        </div>
                    </a>
            <?php
                }
            } else {
                echo "<p>No records found!</p>";
            }

            $con->close();
            ?>
        </div>
    </div>
</div>
<!-- END MOVIE ITEM -->   


    
    
<!-- FOOTER SECTION -->
<footer class="section">
        <div class="container">
            <div class="row">
                <div class="col-4 col-md-6 col-sm-12">
                    <div class="content">
                        <a href="#" class="logo">
                            <i class='bx bx-movie-play bx-tada main-color'></i>Flix<span class="main-color"> Guide</span>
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
                                    <li><a href="about.php">About us</a></li>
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
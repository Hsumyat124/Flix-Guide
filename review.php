<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "movies");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// User Login Check
$loggedIn = isset($_SESSION['username']);
$username = $loggedIn ? $_SESSION['username'] : null;

// Handle Review Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$loggedIn) {
        echo "<script>alert('Please log in to submit a review!'); window.location.href='login.php';</script>";
        exit;
    }

    $reviewText = mysqli_real_escape_string($con, $_POST['review_text']);
    $rating = intval($_POST['rating']);

    if (!empty($reviewText) && $rating > 0) {
        $query = "INSERT INTO review (username, review_text, rating) VALUES ('$username', '$reviewText', '$rating')";
        mysqli_query($con, $query);
        echo "<script>alert('Review submitted successfully!'); window.location.href='review.php';</script>";
    } else {
        echo "<script>alert('Please enter a valid review and select a rating!');</script>";
    }
}

// Fetch Reviews
$reviewsQuery = "SELECT * FROM review ORDER BY created_at DESC";
$reviewsResult = mysqli_query($con, $reviewsQuery);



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
                        <a href="index1.php" class="dropbtn">GENRE</a>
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
                        <div id="logoutBox" class="logout-box" style="display:none;left: -40px;margin-top:75px;">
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
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Reviews</title> -->
    <style>
        body { background: #222; color: #fff;
            
           
  
         }
        
        .recontainer { width: 50%;
          margin: 20px auto; background:rgba(2, 2, 2, 0.47); padding: 20px; border-radius: 10px; text-align: center;  
            font-family: Arial, sans-serif;
            
        }
        .review{
            background-image: url(image/UWKueA.webp);
            background-repeat: no-repeat;  background-size: cover;

        }
        .stars span { font-size: 30px; cursor: pointer; color: gray; }
        .stars span.selected { color: gold; }
        textarea { width: 100%; height: 100px; margin: 10px 0; }
        button { padding: 10px 20px; background:#ec09096e; color: white; border: none; cursor: pointer; }
        .review-box { background:rgba(2, 2, 2, 0.47); padding: 10px; margin: 10px 0; border-radius: 5px; text-align: left; }
    </style>
      
</head>
<body class="review">


<div class="recontainer">
    <h2>Leave a Review</h2>

    <?php if ($loggedIn): ?>
        <p>Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>! </p>
    <?php else: ?>
        <p>Log in to leave a review.</p>
    <?php endif; ?>

    <?php if ($loggedIn): ?>
        <form action="review.php" method="POST">
            <div class="stars">
                <span data-value="1">&#9733;</span>
                <span data-value="2">&#9733;</span>
                <span data-value="3">&#9733;</span>
                <span data-value="4">&#9733;</span>
                <span data-value="5">&#9733;</span>
            </div>
            <input type="hidden" name="rating" id="rating" value="0">
            <textarea name="review_text" placeholder="Write your review..."></textarea>
            <button type="submit">Submit Review</button>
        </form>
    <?php endif; ?>

    <h3>Reviews</h3>
    <?php while ($row = mysqli_fetch_assoc($reviewsResult)): ?>
        <div class="review-box">
            <strong><?php echo htmlspecialchars($row['username']); ?></strong> 
            - <span style="color: gold;"><?php echo str_repeat("★", $row['rating']); ?></span>
            <p><?php echo htmlspecialchars($row['review_text']); ?></p>
        </div>
    <?php endwhile; ?>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const stars = document.querySelectorAll(".stars span");
        const ratingInput = document.getElementById("rating");

        stars.forEach(star => {
            star.addEventListener("click", function () {
                const rating = this.getAttribute("data-value");
                ratingInput.value = rating;
                stars.forEach(s => s.classList.remove("selected"));
                this.classList.add("selected");
            });
        });
    });
</script>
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

<!-- </body>
</html> -->

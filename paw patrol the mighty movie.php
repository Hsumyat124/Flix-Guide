
<?php
$con = mysqli_connect("localhost", "root", "", "movies");
mysqli_select_db($con, "movies");
mysqli_set_charset($con, 'utf8mb4');

header('Content-Type: text/html; charset=utf-8');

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Back In action Detail</title>
    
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
   
</head>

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

        :root {
    --main-color: #c0392b;
    --body-bg: #181616;
    --box-bg: #221f1f;
    --text-color: #ffffff;

    --nav-height: 60px;
    --space-top: 30px;
}

* {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}

html {
    font-size: 16px;
}

body {
    font-family: "Cairo", sans-serif;
    background-color: var(--body-bg);
    color: var(--text-color);
    padding-top: var(--nav-height);
}

a {
    text-decoration: none;
    color: unset;
}

img {
    max-width: 100%;
}

.main-color {
    color: var(--main-color);
}

.container {
    max-width: 1920px;
    padding: 0 40px;
    margin: auto;
}

.overlay {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    background-color: rgba(0, 0, 0, 0.5);
}

.nav-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 99;
    background-color: #000000;
}

.nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: var(--text-color);
    height: var(--nav-height);
}

.nav a {
    color: var(--text-color);
}

.logo {
    font-size: 2rem;
    font-weight: 900;
}

.nav-menu {
    list-style-type: none;
    display: flex;
    align-items: center;
    padding: 0 20px;
}

.nav-menu li  {
    margin-left: 30px;
}

.nav-menu a {
    text-transform: uppercase;
    font-weight: 700;
}

.nav-menu a:hover {
    color: var(--main-color);
}

.nav-menu a.btn:hover,
a.logo:hover,
a.movie-item:hover {
    color: unset;
}

.dropdown-content {

    margin-top: 1px;
    display: none;
    position: absolute;
    top: 100%;
    left: 39%;
    min-width: 100px;
    list-style: none;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.3);
}
.dropdown-content li{
    background-color: #221f1f;
    border: 1px solid white;
    border-radius: 10px;
}
.dropdown-content li a {
    padding: 5px;
    display: block;
    color: white;
}

.dropdown-content li a:hover {
    border-radius:10px;
    color: #ec1010;
}

/* Show dropdown menu on hover */
.dropdown:hover .dropdown-content {
    display: block;
}

.btn {
    color: #ffffff;
    padding: 0.25rem 1.5rem;
    text-transform: uppercase;
    font-size: 1.25rem;
    font-weight: 700;
    display: inline-flex;
    position: relative;
    align-items: center;
}

.btn-hover::before {
    z-index: 1;
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 50%;
    height: 100%;
    background-color: var(--main-color);
    transition: 0.3s ease-in-out;
}

.btn-hover:hover::before {
    width: 100%;
}

.btn i,
.btn span {
    z-index: 1;
}

.btn i {
    margin-right: 1rem;
}

.search-box {
    display: flex;
    
}

.search-box input {
    padding: 8px;
    border: none;
    outline: none;
    border-radius: 5px 0 0 5px;
}

.search-box button {
    padding: 8px;
    background: #c0392b;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 0 5px 5px 0;
}

.hamburger-menu {
    --size: 30px;
    height: var(--size);
    width: var(--size);
    cursor: pointer;
    z-index: 101;
    position: relative;
    display: none;
    align-items: center;
}

.hamburger {
    position: relative;
}

.hamburger,
.hamburger::before,
.hamburger::after {
    width: var(--size);
    height: 3px;
    border-radius: 0.5rem;
    background-color: var(--text-color);
    transition: 0.4s;
}

.hamburger::before,
.hamburger::after {
    content: "";
    position: absolute;
    left: 0;
}

.hamburger::before {
    top: -10px;
}

.hamburger::after {
    bottom: -10px;
}

.hamburger-menu.active .hamburger {
    background-color: transparent;
}

.hamburger-menu.active .hamburger::before {
    transform-origin: top left;
    transform: rotate(45deg);
    left: 6px;
}

.hamburger-menu.active .hamburger::after {
    transform-origin: bottom left;
    transform: rotate(-45deg);
    left: 6px;
}

.video-box{
    padding-left: 25%;

}

iframe {
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(234, 232, 232, 0.2);
    padding: 10px 10px;
    width: 750px;
    height: 400px;
}

.movie-card {
    display: flex;
    padding: 15px;
    border-radius: 10px;
    max-width: 1000px;
    box-shadow: 0px 0px 10px rgba(24, 24, 24, 0.2);
    margin-left: 15px;
    background-color: #222;
   
}
.movie-card img{
    width: 350px;
    height: 500px;
}

.movie-poster {
    width: 150px;
    border-radius: 10px;
    margin-right: 20px;
    
}

.info{
    display: flex;
    margin: 25px;
   justify-content: center;
   
}


.movie-info {
    display: flex;
    flex-direction: column;
    justify-content: center;
    
}



.movie-info h2 {
    color:  #c0392b;
    text-align: center;
    font-size: 2em;
    
}

.movie-info tr{
    margin-top: 30px;
    line-height: 3.5;
    font-size: 20px;
    
}

.movie-info tr strong{
    color: #c0392b;
}

.movie-info button{
    font-size: 20px;
    font-weight: bold;
    background-color: #c0392b;
    border: 1px solid  #c0392b;
    color:white;
    
    
}

.cast-container {
            max-width: 400px;
            margin-left: 8%;
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(24, 24, 24, 0.2);
}
       .cast-container h2{
        color:  #c0392b;
        padding-left: 43%;
        font-size: 2em;
}

.cast-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        line-height: 1.8;
        margin-top: 30px;
}

        .cast-list span {
            background-color: #444;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .cast-list span:hover {
            background-color: #666;
        }

h1 {
text-align: center;
color: #c0392b;

}


.review-box {
    border: 1px solid #ccc;
    padding: 10px;
    width: 1000px;
    margin-left: 250px;
    border-radius: 10px;
    margin-top: 40px;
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
                    <li><a href="#">HOME</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropbtn">GENRE</a>
                        <ul class="dropdown-content" style="display:none;left: 610px;">
                            <li><a href="action.php" style="padding-left:12px;">Action</a></li>
                            <li><a href="horror.php"  style="padding-left:12px;">Horror</a></li>
                            <li><a href="comedy.php"  style="padding-left:12px;">comedy</a></li>
                            <li><a href="thriller.php"  style="padding-left:12px;">Thriller</a></li>
                            <li><a href="romatic.php"  style="padding-left:12px;">Romatic</a></li>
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
                        <img src="image/index.png" id="profilePhoto" alt="Profile Photo" style="margin-top: 33px";>
                        <span id="displayName"><?php echo $_SESSION['username']; ?></span>
                        <div id="logoutBox" class="logout-box" style="display:block;left: -40px;margin-top:75px;">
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
                        <img src="image/photo_2025-03-12_08-53-15 copy.jpg" id="profilePhoto" alt="Profile Photo" style="margin-top: 33px";>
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

<?php
$sql = "SELECT * FROM cartoon_movie WHERE id='1'";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<div class='info'>
            <div class='movie-card'>
                <img src='" . $row["image"] . "' alt='Red One Movie Poster' class='movie-poster'>
                <div class='movie-info'>
                    <h2>Paw Patrol The Migthy </h2>
                    <table>
                        <tr><td><strong>Release Date</strong></td><td>: " . $row["time"] . "</td></tr>
                        <tr><td><strong>Genre</strong></td><td>: " . $row["type"] . "</td></tr>
                        <tr><td><strong>Duration</strong></td><td>: " . $row["duration"] . "</td></tr>
                        <tr><td><strong>IMDB</strong></td><td>: " . $row["rate"] . "/10</td></tr>  
                        <tr><td><strong>Director</strong></td><td>: " . $row["director_name"] . "</td></tr>
                        <tr><td><a href='" . $row["link"] . "'>See more...</a></td></tr>
                    </table>
                </div>
            </div>

            <div class='cast-container'>
                <h2>Cast</h2>
                <div class='cast-list'>";

    // Check if main column is not empty
    $main = $row['main_name'];
    if (!empty($main)) {
        $castArray = explode(',', $main); // Convert comma-separated values into an array
        foreach ($castArray as $cast) {
            echo "<span><a href='https://www.google.com/search?q=" . urlencode(trim($cast)) . "'>" . htmlspecialchars(trim($cast)) . "</a></span>";
        }
    } else {
        echo "<p>No Cast Information Available.</p>";
    }

    echo "</div></div></div>";

    // Display the trailer
    echo "<h1>Trailer</h1>
          <div class='video-box'>
            <video width='900' controls style='margin-left: -60px;'>
                <source src='" . $row["video"] . "' type='video/mp4'>
            </video>
          </div>";

    // Display the review
    echo "<div class='review-box' style='margin-left:275px;'>
            <h1>Review</h1>
            <p>" . htmlentities($row['review'], ENT_QUOTES, 'UTF-8') . "</p>
          </div>";
} else {
    echo "<p>Movie Not Found!</p>";
}

$con->close();
?>


        <script src="app.js"></script>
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

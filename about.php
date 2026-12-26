<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Movie World</title>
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
    <style>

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

body {
    font-family: "Cairo", sans-serif;
    background-color: var(--body-bg);
    color: var(--text-color);
}
        .container {
            width: 70%;
            margin: auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            padding: 20px;
            background-color: #000000;
            
            border-bottom: 2px solid #ccc;
        }

.back-button {
    position: absolute;
    top: 39px;  /* အပေါ် margin */
    left: 20px; /* ဘယ်ဘက် margin */
    text-decoration: none;
    font-size: 40px;
    color: #ec1010;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 5px;
    transition: background 0.3s, color 0.3s;
}

.header .logo{
    position: absolute;
    top: 33px;  /* အပေါ် margin */
    left: 80px; /* ဘယ်ဘက် margin */
    font-size: 2rem;
    font-weight: 900;
}

.back-button:hover {

    color: rgb(255, 255, 255);
}

        .header h1 {
            margin: 10px;
            font-size: 2rem;
        }
        .section {
            display: flex;
            align-items: center;
            background-color: #333;
            color: white;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            
        }
        .section img {
            width: 350px;
            height: 150px;
            border-radius: 8px;
            margin-right: 20px;
        }
        .section .text {
           
            width: 70%;
        }
        .section h2 {
            font-size: 24px;
            margin-top: 0px;
            color: #ec1010;
        }
        .section p {
            font-size: 16px;
            line-height: 1.6;
        }
        
        
        @media screen and (max-width: 768px) {
            .section {
                flex-direction: column;
                text-align: center;
            }
            .section img {
                width: 100%;
                margin-right: 0;
                margin-bottom: 15px;
            }
            .section .text {
                width: 100%;
            }
        }

        .contact-section {
            
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #333;
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .social-list {
    display: flex;
    align-items: center;
    margin-top: 20px;
}

.social-item {
    --size: 30px;
    height: var(--size);
    width: var(--size);
    display: grid;
    place-items: center;
    border-radius: 50%;
    background-color: var(--text-color);
    color: var(--main-color);
}

.social-item:hover {
    background-color: var(--main-color);
    color: var(--text-color);
}

.social-item ~ .social-item {
    margin-left: 20px;
}
.section1{
    padding-top: 30px;
}


.container1 {
    max-width:1920px;
    padding: 0 30px;
    margin: auto;
}
footer.section1 {
    margin-top: 80px;
    padding-bottom: 80px;
    position: relative;
    background-color: var(--box-bg);
}

footer a:hover {
    color: var(--main-color);
}

footer a.logo {
    margin-top: -2.5rem;
    display: block;
}

footer a.logo:hover {
    color: unset;
}

.social-list {
    display: flex;
    align-items: center;
    margin-top: 20px;
}

.social-item {
    --size: 30px;
    height: var(--size);
    width: var(--size);
    display: grid;
    place-items: center;
    border-radius: 50%;
    background-color: var(--text-color);
    color: var(--main-color);
}

.social-item:hover {
    background-color: var(--main-color);
    color: var(--text-color);
}

.social-item ~ .social-item {
    margin-left: 20px;
}

footer .content {
    margin-top: 20px;
}

.footer-menu {
    list-style-type: none;
}

.footer-menu a {
    display: inline-block;
    transition: transform 0.2s ease-in-out;
}

.footer-menu a:hover {
    transform: translateX(5px);
}
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php" class="back-button"><i class='bx bxs-left-arrow-circle'></i></a>
        <a href="#" class="logo">
            <i class='bx bx-movie-play bx-tada main-color'></i>Flix<span class="main-color"> Guide</span>
        </a>
        <h1>Welcome to Flix Guide</h1>
    </div>
    <div class="container">
        <div class="section">
            <img src="image/photo_2025-03-12_11-30-55.jpg" alt="Our Journey">
            <div class="text">
                <h2>Introduction</h2>
                <p>Welcome to Flix Guide! We love movies and want to make it easy for you find great films to watch. Whether you're looking for the latest releases or timeless classics our simple and honest recommendations are here to help you decide.</p>
            </div>
        </div>

        <div class="section">
            <img src="image/photo_2025-03-12_11-31-27.jpg" alt="Our Mission">
            <div class="text">
                <h2>Our Mission</h2>
                <p>Our goal is to help you enjoy movies more by:</p>
                <p>Finding amazing films without any hassle.</p>
                <p>Offering clear, honest reviews and ratings.</p>
                <p>Creating a fun space for movie lovers to connect.</p>
            </div>
        </div>

        <div class="section">
            <img src="image/photo_2025-03-12_11-40-37.jpg" alt="Our Promise">
            <div class="text">
                <h2>What We Offer</h2>
                <p>Handpicked Movies: Carefully selected films we think you'll love.</p>
                <p>Simple Reviews & Rating: Easy-to-understand opinions to guide your choices.</p>
                <p>Latest Movie News: Stay updated with the newest trailars and film releases.</p>
                <p>Community Space: A friendly area for movie fans to share tooughts and recommendations.</p>
            </div>
        </div>

        <div class="section">
            <img src="image/aboutus/joincommunity.jfif" alt="Join Our Community">
            <div class="text">
                <h2>Why Choose Us?</h2>
                <p>Trust and Honest: We only share recommendations we truly believe in.</p>
                <p>User-Friendly: Our website is designed to be simple and enjoyable to user.</p>
                <p>Passionate Team: We are movie enthusiasts just like you.</p>
                <p>Always Evolving: We listen to your feedback and keep improving our site.</p>
            </ul>

                
            </div>

        </div>
    </div>
  <!-- FOOTER SECTION -->
  <footer class="section1">
    <div class="container1">
        <div class="row">
            <div class="col-4 col-md-6 col-sm-12">
                <div class="content">
                    <a href="#" class="logo">
                        <i class='bx bx-movie-play bx-tada main-color'></i>Flix<span class="main-color"> Guide</span>
                    </a>
                    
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
                            <h2><b>Address</b></h2>
                            <ul class="footer-menu">
                                <li><a href="https://www.google.com/search?q=myeik+computer+university"><i class="fa-solid fa-location-dot"></i> Myeik</a></li>
                                <li><a href="https://www.google.com/search?q=thanintharyim+map">Thnintharyi</a></li>
                                <li><a href="#">Myanmar</a></li>
                                
                            </ul>
                        </div>
                    </div>
                    <div class="col-3 col-md-6 col-sm-6">
                        <div class="content">
                            <h2><b>Contact us</b></h2>
                            <ul class="footer-menu">
                                <li><a href="#"><i class='bx bx-phone-call'></i> +959772114775</a></li>
                                <li><a href="https://www.google.com/"><i class='bx bx-envelope' ></i> nanda345tun@gmail.com</a></li>
                                
                            </ul>
                        </div>
                    </div>
                    <div class="col-3 col-md-6 col-sm-6">
                        <div class="content">
                            <p><h2>about us</b></h2>
                            <ul class="footer-menu">
                                <li><a href="#">Introduction</a></li>
                                <li><a href="#">Our Mission</a></li>
                                <li><a href="#">What We Offer</a></li>
                                <li><a href="#">Why Choose Us</a></li>
                            </ul>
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
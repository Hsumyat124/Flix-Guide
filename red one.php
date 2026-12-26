<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A2 Detail</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<style>
 body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: black;
    color: white;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #222;
    padding: 15px 30px;
}

.logo {
    font-size: 28px;
    font-weight: bold;
    color: #ff4757;
}

.logo span {
    color: #fff;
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
    background: #ff4757;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 0 5px 5px 0;
}



.nav-links {
    list-style: none;
    display: flex;
    padding:0;
}

.nav-links li {
    margin: 0 15px;
    position: relative;
}

.nav-links a {

    color: white;
    text-decoration: none;
    font-size: 18px;
    padding: 7px;

}

.nav-links a:hover {
     color:#ff4757;
}

/* Dropdown Categories */
.dropdown-categories {
    position: absolute;
    right: 6px;
    left: 0px;
    top: 53px; 
    list-style: none;
    padding: 0;
    height: 100px;
    width: 90px;
    display: none;
    
}

.dropdown-categories li {
 
    display: flex;
    padding: 0;
    margin: 0;
    background-color: rgba(50, 50, 50, 0.9);
    border: 1px solid black;
    border-radius: 6px;
}

.dropdown-categories li a {
    
    color: lightgray;
    display: block;
}
.dropdown-categories a{display:b !important;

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
    box-shadow: 0px 0px 10px rgba(234, 232, 232, 0.2);
    margin-left: 8%;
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
    margin:20px;
}


.movie-info {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.movie-info p{
    font-size: 20px;
}

.movie-info p strong{
    color: #ff4757;
}

.cast-container {
            max-width: 400px;
            margin-left: 8%;
            background-color: black;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(234, 232, 232, 0.2);
}
       .cast-container h2{
        color: gold;
        padding-left: 43%;
        font-size: 1.5em;
}

.cast-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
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
}

.movie-info h2 {
    color: gold;
    text-align: center;
    font-size: 2em;
}

.review{
    width: 750px;
    height: 400px;
    margin-top: 20px;
    background-color: #444;
    padding: 10px;
    
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(234, 232, 232, 0.2);
}


.review span{

            font-size: 1.5em;
            font-weight: bold;
            background-color: red;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
            margin: 43%;

}

</style>

<body>
    <nav class="navbar">
        <div class="logo">Movie<span> Hub</span></div>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li class="dropdown">
                <a href="#" onclick="toggleMenu(event)">Movies</a>
                <ul class="dropdown-categories" id="movieCategories">
                    <li><a href="action.html">Action</a></li>
                    <li><a href="#">Horror</a></li>
                    <li><a href="#">Funny</a></li>
                    <li><a href="#">Thriller</a></li>
                    <li><a href="#">Romantic</a></li>
                    <li><a href="#">Cartoon</a></li>
                </ul>
            </li>
            <li><a href="#">Trends</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">About Us</a></li>
        </ul>
    

        <div class="search-box">
            <input type="text" placeholder="Search movies...">
            <button><i class="fas fa-search"></i></button>
        </div>
    </nav>

    <div class="info">
    <div class="movie-card">
        <img src="image/A2.jpg" alt="Red One Movie Poster" class="movie-poster">
        <div class="movie-info">
            <h2>Red One</h2>
            <p><strong>Release Date:</strong> 16 June 2023</p>
            <p><strong>Rating:</strong> R</p>
            <p><strong>Duration:</strong> 2h 5min</p>
            <p><strong>IMDB:</strong> <i  class="fas fa-star"></i> 6.8/10</p>
            <p><strong>Director:</strong> Jake Kasdan</p>
        </div>
    </div>
    <div class="cast-container">
        <h2>Cast</h2>
        <div class="cast-list">
            <span>Dwayne Johnson</span>
            <span>Adam Boyer</span>
            <span>Ahmad Ghafouri</span>
            <span>Amber Abara</span>
            <span>Ashleigh Domangue</span>
            <span>Bonnie Hunt</span>
            <span>Brandon M. Shaw</span>
            <span>Chris Evans</span>
            <span>CJ Padera</span>
            <span>Cody Easterbrook</span>
            <span>Cora Kass</span>
            <span>Cynthia Barrett</span>
        </div>
    </div>
    </div>

    <h1>Trailar</h1>
    <div class="video-box">
        <iframe id="youtubeVideo" src="extraction2.mp4" frameborder="1" allowfullscreen>
    </div>
        </iframe>

    <div class="review">
        <br>
        <span>REVIEW</span>
        <p></p>
    </div>
    <script src="script.js"></script>
</body>
</html>
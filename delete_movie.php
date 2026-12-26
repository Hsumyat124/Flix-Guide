<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add item Page</title>
   <link rel="stylesheet" href="delete.css" type="text/css">
</head>
<body>
<body>
    <div class="containers">
        <div class="navigation">
            <ul>
                <li>
                    <a href="">
                        <span class="icon"><ion-icon name="film-outline"></ion-icon></span></ion-icon></span>
                        <span class="title"><h1>Felix Guide</h1></span>
                    </a>
                </li>
                <li>
                    <a href="admin.php">
                        <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                        <span class="title">Home</span>
                    </a>
                </li>
                <li>
                    <a href="addmovie.php">
                        <span class="icon"><ion-icon name="add-circle-outline"></ion-icon></span>
                        <span class="title">Add Movies</span>
                    </a>
                </li>
                <li>
                    <a href="delete_movie.php">
                        <span class="icon"><ion-icon name="trash-outline"></ion-icon></span>
                        <span class="title">Delete</span>
                    </a>
                </li>
                <li>
                    <a href="">
                        <span class="icon"><ion-icon name="log-out-outline"></ion-icon></span>
                        <span class="title">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
   
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

            </div>
        </div>
<div class="container">
<form action="delete.php" method="POST">
    <h1>ID to Remove</h1>
    <input type="text" name="category_id" placeholder="Categories ID" required>
    <input type="text" name="movie_id" placeholder="Movie ID" required>
    <button type="submit">Delete Movies</button>
</form>

    </div>
</div>
<script>
    let list = document.querySelectorAll(".navigation li");

function activeLink(){
list.forEach((item)=>{
item.classList.remove("hovered");
});
this.classList.add("hovered");
}
list.forEach((item) => item.addEventListener("mouseover",activeLink));

let toggle = document.querySelector(".toggle");
let navigation = document.querySelector(".navigation");
let main = document.querySelector(".main");

toggle.onclick = function() {
navigation.classList.toggle("active");
main.classList.toggle("active");
};
</script>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
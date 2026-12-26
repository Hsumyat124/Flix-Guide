<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add item Page</title>
   <link rel="stylesheet" href="b.css" type="text/css">
   <link rel="stylesheet" href="admin.css" type="text/css">
</head>
<body>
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
   
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

            </div>
        
        <form id="photo-form">
            <h1 style="font-size:60px";>Hello, Welcome Admin</h1>
        </form>
    </div>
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
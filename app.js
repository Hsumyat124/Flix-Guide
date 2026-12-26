$(document).ready(() => {
    $('#hamburger-menu').click(() => {
        $('#hamburger-menu').toggleClass('active')
        $('#nav-menu').toggleClass('active')
    })

    // setting owl carousel

    let navText = ["<i class='bx bx-chevron-left'></i>", "<i class='bx bx-chevron-right'></i>"]

    $('#hero-carousel').owlCarousel({
        items: 1,
        dots: false,
        loop: true,
        nav:true,
        navText: navText,
        autoplay: true,
        autoplayHoverPause: true
    })

    $('#top-movies-slide').owlCarousel({
        items: 2,
        dots: false,
        loop: true,
        autoplay: true,
        autoplayHoverPause: true,
        responsive: {
            500: {
                items: 3
            },
            1280: {
                items: 4
            },
            1600: {
                items: 6
            }
        }
    })

    $('.movies-slide').owlCarousel({
        items: 2,
        dots: false,
        nav:true,
        navText: navText,
        margin: 15,
        responsive: {
            500: {
                items: 2
            },
            1280: {
                items: 4
            },
            1600: {
                items: 6
            }
        }
    })
})
document.addEventListener("DOMContentLoaded", function() {
    let dropdown = document.querySelector(".dropbtn");
    let dropdownMenu = document.querySelector(".dropdown-content");
    let dropdownContainer = document.querySelector(".dropdown"); // Parent div

    dropdown.addEventListener("click", function(event) {
        event.preventDefault();
        event.stopPropagation(); // Prevent click event bubbling
        dropdownMenu.style.display = (dropdownMenu.style.display === "block") ? "none" : "block";
    });

    document.addEventListener("click", function(event) {
        if (!dropdownContainer.contains(event.target)) {
            dropdownMenu.style.display = "none";
        }
    });
});


document.addEventListener("DOMContentLoaded", () => {
    const searchBox = document.querySelector(".search-box input");
    const searchBtn = document.querySelector(".search-box button");

    searchBtn.addEventListener("click", () => {
        let query = searchBox.value.trim();
        if (query) {
            alert("Searching for: " + query);
        }
    });
});

function toggleMenu(event) {
    event.preventDefault(); // Prevent page reload
    var menu = document.getElementById("movieCategories");

    if (menu.style.display === "block") {
        menu.style.display = "none";
        document.removeEventListener("click", closeMenuOnClickOutside);
    } else {
        menu.style.display = "block";
        setTimeout(() => {
            document.addEventListener("click", closeMenuOnClickOutside);
        }, 100);
    }
}

function closeMenuOnClickOutside(event) {
    var menu = document.getElementById("movieCategories");
    var dropdown = document.querySelector(".dropdown");

    if (!dropdown.contains(event.target)) {
        menu.style.display = "none";
        document.removeEventListener("click", closeMenuOnClickOutside);
    }
}
if (localStorage.getItem('isLoggedIn') === 'true') {
    // Hide the Sign In button and show profile
    document.getElementById('signInBtn').style.display = 'none';
    document.getElementById('profileContainer').style.display = 'block';
    document.getElementById('displayName').innerText = localStorage.getItem('username');
  }

    // Check if the user is logged in from localStorage
    if (localStorage.getItem('isLoggedIn') === 'true') {
        // Hide the Sign In button and show profile
        document.getElementById('signInBtn').style.display = 'none';
        document.getElementById('profileContainer').style.display = 'block';
        document.getElementById('displayName').innerText = localStorage.getItem('username');
      }
    
      // Change Profile Photo
      document.getElementById('changePhotoBtn').addEventListener('click', function() {
        document.getElementById('profileUpload').click();
      });
    
      document.getElementById('profileUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            document.getElementById('profilePhoto').src = e.target.result;
          };
          reader.readAsDataURL(file);
        }
      });

      document.getElementById("logoutBtn").addEventListener("click", function() {
        // Add class to trigger the animation
        document.querySelector(".profile-container").classList.add("hidden");
    
        // Optionally, clear the login state from localStorage or sessionStorage
        localStorage.removeItem('isLoggedIn');
        localStorage.removeItem('username');
        localStorage.removeItem('password');
    
        // Redirect the user to the login page (or anywhere else)
        setTimeout(function() {
            window.location.href = 'index.html';
        }, 300); // Wait for the animation to finish before redirecting
    });
      

document.addEventListener("DOMContentLoaded", function () {
    let logoutBtn = document.getElementById('logoutBtn');
    let profilePhoto = document.getElementById('profilePhoto');
    let changePhotoBtn = document.getElementById('changePhotoBtn');
    let profileUpload = document.getElementById('profileUpload');
    let dropdownMenu = document.getElementById('dropdownMenu');

    // Load Username & Profile Photo
    let storedUsername = localStorage.getItem('username');
    let storedProfilePhoto = localStorage.getItem('profilePhoto');

    if (storedUsername) {
        document.getElementById('displayName').innerText = storedUsername;
        if (storedProfilePhoto) {
            profilePhoto.src = storedProfilePhoto;
        }
    }

    // Profile Photo Click Event (Toggle Dropdown)
    profilePhoto.addEventListener('click', function(event) {
        event.stopPropagation();
        dropdownMenu.style.display = dropdownMenu.style.display === "block" ? "none" : "block";
    });

    // Hide Dropdown Menu When Clicking Outside
    document.addEventListener('click', function(event) {
        if (!dropdownMenu.contains(event.target) && event.target !== profilePhoto) {
            dropdownMenu.style.display = "none";
        }
    });

    // Change Photo Button Click Event
    changePhotoBtn.addEventListener('click', function() {
        profileUpload.click(); // Trigger file input click
    });

    // Profile Photo Upload
    profileUpload.addEventListener('change', function(event) {
        let file = event.target.files[0];

        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                let imageData = e.target.result;
                profilePhoto.src = imageData;
                localStorage.setItem('profilePhoto', imageData); // Save to localStorage
            };
            reader.readAsDataURL(file);
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const signInBtn = document.getElementById("signInBtn");
    const profileContainer = document.getElementById("profileContainer");
    const logoutBtn = document.getElementById("logoutBtn");

    // Check if the user is already logged in
    if (localStorage.getItem("isLoggedIn") === "true") {
        signInBtn.style.display = "none"; // Hide Sign in button
        profileContainer.style.display = "block"; // Show profile
    } else {
        signInBtn.style.display = "block"; // Show Sign in button
        profileContainer.style.display = "none"; // Hide profile
    }

    // Logout button function
    logoutBtn.addEventListener("click", function () {
        localStorage.removeItem("isLoggedIn"); // Remove login state
        localStorage.removeItem("username"); // Remove stored username

        // Show Sign in button and hide profile
        signInBtn.style.display = "block";
        profileContainer.style.display = "none";
        
        // Redirect to login page
        window.location.href = "index.html";
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const profilePhoto = document.getElementById("profilePhoto");
    const logoutBox = document.getElementById("logoutBox");

    if (profilePhoto) {
        profilePhoto.addEventListener("click", function () {
            logoutBox.style.display = logoutBox.style.display === "block" ? "none" : "block";
        });

        document.addEventListener("click", function (event) {
            if (!profilePhoto.contains(event.target) && !logoutBox.contains(event.target)) {
                logoutBox.style.display = "none";
            }
        });
    }
});

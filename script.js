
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

    dropdown.addEventListener("click", function(event) {
        event.preventDefault();
        dropdownMenu.style.display = dropdownMenu.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function(event) {
        if (!dropdown.contains(event.target) && !dropdownMenu.contains(event.target)) {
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

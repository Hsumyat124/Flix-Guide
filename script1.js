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

    // Toggle Show/Hide
    if (menu.style.display === "block") {
        menu.style.display = "none";
        document.removeEventListener("click", closeMenuOnClickOutside);
    } else {
        menu.style.display = "block";
        setTimeout(() => {
            document.addEventListener("click", closeMenuOnClickOutside);
        }, 100); // Small delay to avoid immediate closing
    }
}

// Function to close menu when clicking outside
function closeMenuOnClickOutside(event) {
    var menu = document.getElementById("movieMenu");
    var dropdown = document.querySelector(".dropdown");

    if (!dropdown.contains(event.target)) {
        menu.style.display = "none";
        document.removeEventListener("click", closeMenuOnClickOutside);
    }
}

const container = document.getElementById("container");
const registerBtn = document.getElementById("register");
const loginBtn = document.getElementById("login");

registerBtn.addEventListener("click", () => {
  container.classList.add("active");
});

loginBtn.addEventListener("click", () => {
  container.classList.remove("active");
});
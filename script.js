// Script File

// Home Section Starts end of the point
var hamburgerBtn = document.querySelector('.main-navbar .hamburger-btn');
var navList = document.querySelector('.main-navbar .nav-list');
var navListItems = document.querySelectorAll('.nav-list li a');

hamburgerBtn.addEventListener('click', activeClass);

function activeClass() {
    hamburgerBtn.classList.toggle('active');
    navList.classList.toggle('active');
}

// Closing menu when a list item is clicked
navListItems.forEach(item => {
    item.addEventListener('click', listItemClicked);
});

function listItemClicked() {
    hamburgerBtn.classList.remove('active');
    navList.classList.remove('active');
}

// Code For Navbar (Home Section)
var homeSection = document.querySelector('#home');

// Function for handling scroll and load events
function pageScrollFunction() {
    if (window.scrollY > 150) {
        homeSection.classList.add('active');
    } else {
        homeSection.classList.remove('active');
    }
}

// Only need to call the pageScrollFunction once for both events
window.addEventListener('scroll', pageScrollFunction);
window.addEventListener('load', pageScrollFunction);

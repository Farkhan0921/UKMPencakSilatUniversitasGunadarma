console.log("UKM Pencak Silat Loaded");

/* Navbar Shadow */

window.addEventListener("scroll", function(){

    const navbar = document.querySelector(".custom-navbar");

    navbar.classList.toggle(
        "shadow-sm",
        window.scrollY > 20
    );

});
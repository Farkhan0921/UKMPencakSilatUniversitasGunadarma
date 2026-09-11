console.log("UKM Pencak Silat Loaded");

/* ==========================================
   Jalankan setelah halaman selesai dimuat
========================================== */

document.addEventListener("DOMContentLoaded", function () {

    /* ==========================================
       Navbar Shadow
    ========================================== */

    const navbar = document.querySelector(".navbar");

    window.addEventListener("scroll", function () {

        if (navbar) {
            navbar.classList.toggle("shadow-sm", window.scrollY > 20);
        }

    });

    /* ==========================================
       Responsive Navbar
    ========================================== */

    const menuToggle = document.getElementById("menu-toggle");
    const menu = document.getElementById("menu");

    if (menuToggle && menu) {

        menuToggle.addEventListener("click", function () {

            menu.classList.toggle("active");

            const icon = menuToggle.querySelector("i");

            if (menu.classList.contains("active")) {

                icon.classList.remove("fa-bars");
                icon.classList.add("fa-xmark");

            } else {

                icon.classList.remove("fa-xmark");
                icon.classList.add("fa-bars");

            }

        });

    }

    /* ==========================================
       Tutup Menu Setelah Klik Link
    ========================================== */

    const menuLinks = document.querySelectorAll("#menu a");

    menuLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            if (menu) {
                menu.classList.remove("active");
            }

            if (menuToggle) {

                const icon = menuToggle.querySelector("i");

                icon.classList.remove("fa-xmark");
                icon.classList.add("fa-bars");

            }

        });

    });

});
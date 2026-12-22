// // const hamburgerEl = document.getElementById("hamburger");
// // const menuEl = document.getElementById("main-menu");

// // // open hamburger menu 
// // if (hamburgerEl && menuEl) {
    
// //     hamburgerEl.addEventListener("click", () => {
    
// //     menuEl.classList.toggle("open");
    
// //     });
// // }


// const hamburger = document.getElementById("hamburger");
// const mainMenu = document.getElementById("main-menu");


// // HAMBURGERMENY
// if (hamburger && mainMenu) {

//     hamburger.addEventListener("click", function () {

//         const isOpen = mainMenu.classList.toggle("open");

//         hamburger.setAttribute("aria-expanded", isOpen);

//         hamburger.setAttribute(
//             "aria-label",
//             isOpen ? "Stäng meny" : "Öppna meny"
//         );

//     });

// }


// // DROPDOWN-MENY
// const menuItems = document.querySelectorAll(
//     ".main-menu .menu-item-has-children"
// );

// menuItems.forEach(function (item, index) {

//     const link = item.querySelector(":scope > a");
//     const submenu = item.querySelector(":scope > .sub-menu");

//     if (!link || !submenu) {
//         return;
//     }

//     // Skapa dropdown-knapp
//     const toggleButton = document.createElement("button");

//     toggleButton.type = "button";
//     toggleButton.classList.add("submenu-toggle");

//     toggleButton.setAttribute(
//         "aria-label",
//         "Visa undermeny för " + link.textContent.trim()
//     );

//     toggleButton.setAttribute("aria-expanded", "false");

//     toggleButton.setAttribute("aria-controls", "submenu-" + index);

//     submenu.id = "submenu-" + index;

//     toggleButton.innerHTML =
//         '<span class="submenu-arrow" aria-hidden="true"></span>';

//     link.insertAdjacentElement("afterend", toggleButton);


//     // Öppna och stäng dropdown
//     toggleButton.addEventListener("click", function () {

//         const isOpen = item.classList.toggle("submenu-open");

//         toggleButton.setAttribute("aria-expanded", isOpen);

//         toggleButton.setAttribute(
//             "aria-label",
//             (isOpen ? "Dölj" : "Visa") +
//             " undermeny för " + link.textContent.trim()
//         );

//     });

// });


// // STÄNG DROPDOWN VID KLICK UTANFÖR
// document.addEventListener("click", function (event) {

//     menuItems.forEach(function (item) {

//         if (!item.contains(event.target)) {

//             item.classList.remove("submenu-open");

//             const button = item.querySelector(".submenu-toggle");

//             if (button) {
//                 button.setAttribute("aria-expanded", "false");
//                 button.setAttribute(
//                     "aria-label",
//                     "Visa undermeny för " +
//                     item.querySelector(":scope > a").textContent.trim()
//                 );
//             }

//         }

//     });

// });

// // STÄNG DROPDOWN NÄR ANVÄNDAREN KLICKAR PÅ LÄNK
// mainMenu.querySelectorAll(".menu-item a").forEach(function (link) {

//     link.addEventListener("click", function () {

//         if (window.innerWidth < 1024) {

//             mainMenu.classList.remove("open");

//             hamburger.setAttribute("aria-expanded", "false");

//             hamburger.setAttribute("aria-label", "Öppna meny");

//         }

//     });

// });


const hamburger = document.getElementById("hamburger");
const mainMenu = document.getElementById("main-menu");


// HAMBURGERMENY
if (hamburger && mainMenu) {

    hamburger.addEventListener("click", function () {

        const isOpen = mainMenu.classList.toggle("open");

        hamburger.setAttribute("aria-expanded", isOpen);

        hamburger.setAttribute(
            "aria-label",
            isOpen ? "Stäng meny" : "Öppna meny"
        );

    });

}


// DROPDOWN-MENY
const menuItems = document.querySelectorAll(
    ".main-menu .menu-item-has-children"
);

menuItems.forEach(function (item, index) {

    const link = item.querySelector(":scope > a");
    const submenu = item.querySelector(":scope > .sub-menu");

    if (!link || !submenu) {
        return;
    }

    // Skapa dropdown-knapp
    const toggleButton = document.createElement("button");

    toggleButton.type = "button";
    toggleButton.classList.add("submenu-toggle");

    toggleButton.setAttribute(
        "aria-label",
        "Visa undermeny för " + link.textContent.trim()
    );

    toggleButton.setAttribute("aria-expanded", "false");

    toggleButton.setAttribute("aria-controls", "submenu-" + index);

    submenu.id = "submenu-" + index;

    toggleButton.innerHTML =
        '<span class="submenu-arrow" aria-hidden="true"></span>';

    link.insertAdjacentElement("afterend", toggleButton);


    // Funktion för att öppna/stänga dropdown
    function toggleSubmenu() {

        const isOpen = item.classList.toggle("submenu-open");

        toggleButton.setAttribute("aria-expanded", isOpen);

        toggleButton.setAttribute(
            "aria-label",
            (isOpen ? "Dölj" : "Visa") +
            " undermeny för " + link.textContent.trim()
        );

    }


    // Klick på pilen
    toggleButton.addEventListener("click", function (event) {

        event.stopPropagation();

        toggleSubmenu();

    });


    // Klick på Tjänster
    link.addEventListener("click", function (event) {

        // På små skärmar öppnar Tjänster undermenyn
        if (window.innerWidth < 1024) {

            event.preventDefault();

            toggleSubmenu();

        }

    });

});


// STÄNG DROPDOWN VID KLICK UTANFÖR
document.addEventListener("click", function (event) {

    menuItems.forEach(function (item) {

        if (!item.contains(event.target)) {

            item.classList.remove("submenu-open");

            const button = item.querySelector(".submenu-toggle");

            if (button) {

                button.setAttribute("aria-expanded", "false");

                button.setAttribute(
                    "aria-label",
                    "Visa undermeny för " +
                    item.querySelector(":scope > a").textContent.trim()
                );

            }

        }

    });

});


// STÄNG HAMBURGERMENYN VID KLICK PÅ EN UNDERSIDELÄNK
mainMenu.querySelectorAll(".sub-menu a, .menu > .menu-item:not(.menu-item-has-children) > a")
    .forEach(function (link) {

        link.addEventListener("click", function () {

            if (window.innerWidth < 1024) {

                mainMenu.classList.remove("open");

                hamburger.setAttribute("aria-expanded", "false");

                hamburger.setAttribute("aria-label", "Öppna meny");

            }

        });

    });

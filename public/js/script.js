
// document.querySelector('.checkbtn').addEventListener('click', function() {
//     document.getElementById('check').checked = !document.getElementById('check').checked;
// });



document.addEventListener("DOMContentLoaded", function () {
    // Select all cards
    const cards = document.querySelectorAll(".card-link");
    const overlay = document.getElementById("overlay");
    const overlayContent = document.querySelector(".overlay-content");
    const closeButton = document.querySelector(".close-btn");

    // Function to show overlay
    function showOverlay(title, description, modules) {
        document.getElementById("overlay-title").innerText = title;
        document.getElementById("overlay-description").innerText = description;
        document.getElementById("overlay-modules").innerText = modules;
        overlay.style.display = "flex";
    }

    // Function to close overlay
    function closeOverlay() {
        overlay.style.display = "none";
    }

    // Add event listeners to cards
    cards.forEach(card => {
        card.addEventListener("click", function (event) {
            event.preventDefault(); // Prevent default link action
            let title = this.querySelector(".card-header").innerText;
            let description = this.querySelector(".card-text").innerText;
            let modules = this.querySelector(".modules").innerText;
            showOverlay(title, description, modules);
        });
    });

    // Close overlay when clicking the close button
    closeButton.addEventListener("click", closeOverlay);

    // Close overlay when clicking outside the overlay-content
    overlay.addEventListener("click", function (event) {
        if (!overlayContent.contains(event.target)) {
            closeOverlay();
        }
    });
});

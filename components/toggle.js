// Enable mobile click toggle for dropdowns
document.addEventListener("DOMContentLoaded", function () {
  const dropdowns = document.querySelectorAll(".nav-item.dropdown");

  dropdowns.forEach((dropdown) => {
    const toggleLink = dropdown.querySelector(".dropdown-toggle");

    toggleLink.addEventListener("click", function (e) {
      const isMobile = window.innerWidth < 992;
      if (isMobile) {
        e.preventDefault();
      }
      const dropdownMenu = dropdown.querySelector(".dropdown-menu");
      dropdownMenu.classList.toggle("show");
    });

    // Close the dropdown if clicked outside
    document.addEventListener("click", function (e) {
      if (!dropdown.contains(e.target)) {
        const menu = dropdown.querySelector(".dropdown-menu");
        menu.classList.remove("show");
      }
    });
  });
});

// Set the current year in the element with id "demo"
const D = new Date();
document.getElementById("demo").innerHTML = D.getFullYear();

document.addEventListener("ContentLoaded", function () {
  const toggler = document.getElementById("toggler");
  const sidebarNav = document.querySelector(".sidebar_nav");
  toggler.addEventListener("change", function () {
    if (toggler.checked) {
      sidebarNav.classList.add("expanded");
    } else {
      sidebarNav.classList.remove("expanded");
    }
  });
});

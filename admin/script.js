// Initialize Bootstrap components
document.addEventListener("DOMContentLoaded", function () {
  // ======================
  // NEW OFF-CANVAS LOGIC
  // ======================

  // Auto-close when clicking nav links (mobile-friendly)
  document
    .querySelectorAll('#sidebar .nav-link:not([data-bs-toggle="collapse"])')
    .forEach((link) => {
      link.addEventListener("click", () => {
        const offcanvas = bootstrap.Offcanvas.getInstance("#sidebar");
        offcanvas.hide();
      });
    });

  // Persist sidebar state (optional)
  document
    .getElementById("sidebar")
    .addEventListener("hidden.bs.offcanvas", () => {
      localStorage.setItem("sidebarClosed", "true");
    });

  document
    .getElementById("sidebar")
    .addEventListener("shown.bs.offcanvas", () => {
      localStorage.removeItem("sidebarClosed");
    });

  // Initialize on page load
  if (localStorage.getItem("sidebarClosed") === "true") {
    new bootstrap.Offcanvas("#sidebar").hide();
  }

  // Toast Notifications
  window.showToast = function (message, type = "success") {
    const toast = new bootstrap.Toast(document.createElement("div"));
    toast._element.className = `toast show position-fixed bottom-0 end-0 m-3 bg-${type}`;
    toast._element.innerHTML = `
        <div class="toast-body text-white">
          <button type="button" class="btn-close btn-close-white me-2" data-bs-dismiss="toast"></button>
          ${message}
        </div>
      `;
    document.body.appendChild(toast._element);
    toast.show();

    setTimeout(() => {
      toast.dispose();
    }, 5000);
  };
});

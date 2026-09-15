// Theme Toggle System

document.addEventListener('DOMContentLoaded', function() {
  // Initialize theme
  initializeTheme();
  
  // Create theme toggle button
  createThemeToggle();
});

function initializeTheme() {
  // Check for saved theme preference or default to light
  const currentTheme = localStorage.getItem('admin-theme') || 'light';
  document.documentElement.setAttribute('data-theme', currentTheme);
  updateThemeIcon(currentTheme);
}

function createThemeToggle() {
  // Find or create theme toggle button
  const navElement = document.querySelector('.navbar-nav') || document.querySelector('nav');
  
  if (!navElement) return;
  
  // Check if toggle already exists
  if (document.getElementById('theme-toggle')) return;
  
  // Create the toggle button
  const toggleDiv = document.createElement('div');
  toggleDiv.className = 'ms-auto d-flex align-items-center ms-3';
  toggleDiv.innerHTML = `
    <button id="theme-toggle" class="btn btn-sm btn-outline-secondary rounded-circle p-2" 
            title="Toggle theme" aria-label="Toggle light/dark theme">
      <i class="fas fa-moon"></i>
    </button>
  `;
  
  // Find the right place to add the toggle (look for nav-item at the end)
  const navItems = navElement.querySelectorAll('.nav-item');
  const lastNavItem = navItems[navItems.length - 1];
  
  if (lastNavItem) {
    lastNavItem.parentNode.insertBefore(toggleDiv, lastNavItem.nextSibling);
  } else {
    navElement.appendChild(toggleDiv);
  }
  
  // Add event listener
  const toggleBtn = document.getElementById('theme-toggle');
  if (toggleBtn) {
    toggleBtn.addEventListener('click', toggleTheme);
  }
}

function toggleTheme() {
  const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
  const newTheme = currentTheme === 'light' ? 'dark' : 'light';
  
  // Update DOM
  document.documentElement.setAttribute('data-theme', newTheme);
  
  // Save preference
  localStorage.setItem('admin-theme', newTheme);
  
  // Update icon
  updateThemeIcon(newTheme);
}

function updateThemeIcon(theme) {
  const toggle = document.getElementById('theme-toggle');
  if (toggle) {
    const icon = toggle.querySelector('i');
    if (icon) {
      if (theme === 'light') {
        icon.classList.remove('fa-sun');
        icon.classList.add('fa-moon');
      } else {
        icon.classList.remove('fa-moon');
        icon.classList.add('fa-sun');
      }
    }
  }
}

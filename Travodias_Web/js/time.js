(() => {
  const root = document.documentElement;
  let dark = false;
  try {
    const saved = localStorage.getItem('theme');
    dark = ['Dark', 'dark', 'Evening', 'Night'].includes(saved);
  } catch { /* Use light mode when storage is unavailable. */ }
  root.classList.toggle('dark-theme', dark);

  document.addEventListener('DOMContentLoaded', () => {
    const button = document.querySelector('.theme-toggle');
    const icon = button.querySelector('i');
    function updateButton() {
      button.title = dark ? 'Switch to light mode' : 'Switch to dark mode';
      button.setAttribute('aria-label', button.title);
      icon.className = dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
    updateButton();
    button.addEventListener('click', () => {
      dark = root.classList.toggle('dark-theme');
      updateButton();
      try {
        localStorage.setItem('theme', dark ? 'Dark' : 'Light');
      } catch { /* The button still works for the current page. */ }
    });
  });
})();

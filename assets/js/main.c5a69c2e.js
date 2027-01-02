import { BUILD_VERSION } from './config.0d98e6e3.js';
import { API_BASE_URL } from './config.0d98e6e3.js';
import { toast } from './toasts.0c133140.js';

const versionTags = document.querySelectorAll('[id="version-tag"]');

versionTags.forEach(tag => {
    tag.innerText = 'Version: ' + BUILD_VERSION;
});

const grid = document.getElementById('iconGrid');
const icons = [
'alarm-bell', 'backpack', 'blackboard', 'clock',
'open-book', 'pen', 'pencil-case'
];

function buildBackground() {
    grid.innerHTML = '';
    const rows = Math.ceil((window.innerHeight * 2) / 70);
    const cols = Math.ceil((window.innerWidth * 2) / 70);

    for (let r = 0; r < rows; r++) {
        const row = document.createElement('div');
        row.className = 'icon-row';

        for (let c = 0; c < cols; c++) {
            const icon = document.createElement('span');
            const iconName = icons[(r + c) % icons.length];
            
            icon.className = 'icon-row-icon';
            icon.style.setProperty('--icon-url', `url("../../assets/img/brandIcons/${iconName}.svg")`);
            row.appendChild(icon);
        }

        grid.appendChild(row);
    }
}

buildBackground();
window.addEventListener('resize', buildBackground);


const response = await fetch('/api/me');
const userData = await response.json();

const userFirstNameTags = document.querySelectorAll('[id="userFirstName"]');
userFirstNameTags.forEach(tag => {
    tag.innerText = userData.first_name
});
const userLastNameTags = document.querySelectorAll('[id="userLastName"]');
userLastNameTags.forEach(tag => {
    tag.innerText = userData.last_name
});
const userUsernameTags = document.querySelectorAll('[id="userUsername"]');
userUsernameTags.forEach(tag => {
    tag.innerText = userData.username
});

document.getElementById('logoutBtn').addEventListener('click', async function(e) {
    e.preventDefault();

    try {
        const response = await fetch(`${API_BASE_URL}/auth`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                act: 'logout'
            })
        });

        const result = await response.json();

        if (result.success) {
            window.location.href = '../login';
        }
    } catch (error) {
        console.error('Logout failed:', error);
    }
});

(function () {
  var nav = document.getElementById('gen-nav');
  var menu = document.getElementById('gen-menu');
  var button = nav.querySelector('.gen-hamburger');

  function setOpen(open) {
    menu.classList.toggle('open', open);
    nav.classList.toggle('mobile-open', open);
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  button.addEventListener('click', function () {
    setOpen(!menu.classList.contains('open'));
  });
  document.addEventListener('click', function (e) {
    if (!nav.contains(e.target)) setOpen(false);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menu.classList.contains('open')) {
      setOpen(false);
      button.focus();
    }
  });
})();

const toggle = document.getElementById('theme-toggle');
const html = document.documentElement;

function getTheme() {
    return html.getAttribute('data-theme') || 
           (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
}

function setTheme(theme) {
    html.setAttribute('data-theme', theme);
    localStorage.setItem('schuhu-theme', theme);
    updateToggleText(theme);
}

function updateToggleText(theme) {
    const text = toggle.querySelector('.toggle-text');
    text.textContent = theme === 'dark' ? 'Light' : 'Dark';
    toggle.setAttribute('aria-label', `Switch to ${theme === 'dark' ? 'light' : 'dark'} mode`);
}

updateToggleText(getTheme());

toggle.addEventListener('click', () => {
    const current = getTheme();
    setTheme(current === 'dark' ? 'light' : 'dark');
});

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    if (!localStorage.getItem('schuhu-theme')) {
        setTheme(e.matches ? 'dark' : 'light');
    }
});

document.querySelectorAll(".mobile-footer-link").forEach(item => {
  item.addEventListener("click", function () {
    document.querySelectorAll(".mobile-footer-link")
      .forEach(link => link.classList.remove("active"));

    this.classList.add("active");
  });
});

const isShareSupported = !!navigator.share;

document.querySelector('.header-share-button').addEventListener('click', async () => {
if (isShareSupported) {
    try {
    await navigator.share({
        title: document.title,
        text: 'Schau dir diese Seite an!',
        url: window.location.href
    });
    } catch (err) {
    console.warn('Sharing failed', err);
    }
} else {
    try {
    await navigator.clipboard.writeText(window.location.href);
    alert('Link in die Zwischenablage kopiert!');
    } catch (err) {
    alert('Share nicht unterstützt und Clipboard nicht verfügbar.');
    }
}
});
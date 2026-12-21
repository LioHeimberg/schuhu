import { BUILD_VERSION } from './config.1ea26af6.js';
import { API_BASE_URL } from './config.1ea26af6.js';
import { toast } from './toasts.d0a7f3d2.js';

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
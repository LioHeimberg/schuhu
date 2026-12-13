import { BUILD_VERSION } from './config.js';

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
    // Calculate enough rows and columns to cover oversized container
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
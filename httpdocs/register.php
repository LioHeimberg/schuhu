<?php
    require_once __DIR__ . '/api/auth.php';

    if (isAuthenticatet()) {
        header('Location: /dashboard');
        exit;
    }
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control"
    content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>SCHUHU - Registrieren</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/suai.css">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <!-- FAVICONS -->
    <link rel="icon" type="image/png" href="/assets/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/assets/favicon/favicon.svg" />
    <link rel="shortcut icon" href="/assets/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/favicon/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="SCHUHU" />
    <link rel="manifest" href="/assets/favicon/site.webmanifest" />

    <!-- HTML Tags -->
    <meta name="description" content="SCHUHU - Registrieren">

    <!-- Open Graph Meta Tags -->
    <meta property="og:url" content="https://schuhu.liolp.ch">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SCHUHU">
    <meta property="og:description" content="SCHUHU - Registrieren">
    <meta property="og:image" content="https://schuhu.liolp.ch/assets/img/branding/openGraph.png"><!-- Load error, please check URL -->

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="schuhu.liolp.ch">
    <meta property="twitter:url" content="https://schuhu.liolp.ch">
    <meta name="twitter:title" content="SCHUHU">
    <meta name="twitter:description" content="SCHUHU - Registrieren">
    <meta name="twitter:image" content="https://schuhu.liolp.ch/assets/img/branding/openGraph.png">
</head>
<body>
    <div class="bg-wrapper">
        <div class="icon-grid" id="iconGrid"></div>
    </div>
    <script>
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
    </script>
    <div class="container">
        <img src="assets/img/branding/schuhu_text.svg" width="250"/>
        <h2>Konto erstellen!</h2>
        <strong>SCHUHU beitreten.</strong>

        <form id="regForm">
            <div id="regStep" class="regStep">
                <div class="input-group-row">
                    <div>
                        <label>Vorname</label>
                        <input type="text" id="regFirstName" placeholder="Hans" required="">
                    </div>
                    <div>
                        <label>Nachname</label>
                        <input type="text" id="regLastName" placeholder="Meier" required="">
                    </div>
                </div>
                <div class="input-group">
                    <label>Benutzername</label>
                    <input type="text" id="regUsername" placeholder="hans_meier" required="" disabled>
                </div>
                <script>
                    const firstNameInput = document.getElementById('regFirstName');
                    const lastNameInput = document.getElementById('regLastName');
                    const usernameInput = document.getElementById('regUsername');
                    function updateUsername() {
                        const first = firstNameInput.value.trim().toLowerCase().replace(/[\s\p{Emoji}]/gu, '');
                        const last = lastNameInput.value.trim().toLowerCase().replace(/[\s\p{Emoji}]/gu, '');

                        if (first && last) {
                        usernameInput.value = `su.${first}${last}#` + Math.floor(100000 + Math.random() * 900000);
                        } else {
                        usernameInput.value = first || last;
                        }
                    }
                    firstNameInput.addEventListener('input', updateUsername);
                    lastNameInput.addEventListener('input', updateUsername);
                </script>
                <div class="input-group">
                    <label>E-Mail</label>
                    <input type="email" id="regMail" placeholder="name@example.com" required="">
                </div>
                
                <div class="input-group">
                    <label>Passwort</label>
                    <input type="password" id="regPassword" placeholder="Super geheimes Passwort." required="">
                </div>
                <button type="submit" class="btn-submit" id="submitBtn">Code senden</button>
            </div>
        </form>
        
        <p class="register-text">
            Hast du bereits ein Konto? <a href="login">Anmelden</a>
        </p>
        <footer>
            <p>© <span id="copyright"><script>document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))</script></span> SCHUHU. Alle Rechte vorbehalten.</p>
        <p id="version-tag" style="font-size: 16px; color: var(--text-muted); margin-top: 4px; opacity: 0.85;">Version ?.?.?</p></footer>
    </div>
    <script type="module">
        import { BUILD_VERSION } from './assets/js/config.js';
        const versionTags = document.querySelectorAll('[id="version-tag"]');
        versionTags.forEach(tag => {
            tag.innerText = 'Version ' + BUILD_VERSION;
        });
    </script>
    <script type="module">
        import { API_BASE_URL } from './assets/js/config.js';
        import { toast } from './assets/js/toasts.js';

        document.getElementById('authForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = document.getElementById('loginMail').value.trim();
            const password = document.getElementById('loginPassword').value;

            try {
                const response = await fetch(`${API_BASE_URL}/auth`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    credentials: 'include',
                    body: JSON.stringify({
                        act: 'login',
                        email,
                        password
                    })
                });

                const result = await response.json();

                if (result.success) {
                    toast.show('success', 'Erfolg!', 'Du bist angemeldet!');

                    window.location.href = 'dashboard';

                } else {
                    toast.show(
                        'error',
                        'Fehler',
                        result.message || 'Falsche Anmeldedaten.'
                    );
                }

            } catch (error) {
                console.error(error);
                toast.show('error', 'Netzwerkfehler', 'Server konnte nicht erreicht werden.');
            }
        });
    </script>
</body>
</html>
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
    <title>SCHUHU - Login</title>
    <link rel="stylesheet" href="assets/css/styles.7fc45183.css">
    <link rel="stylesheet" href="assets/css/suai.e36cb4d3.css">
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
    <meta name="description" content="SCHUHU - Login">

    <!-- Open Graph Meta Tags -->
    <meta property="og:url" content="https://schuhu.liolp.ch">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SCHUHU">
    <meta property="og:description" content="SCHUHU - Login">
    <meta property="og:image" content="https://schuhu.liolp.ch/assets/img/branding/openGraph.png"><!-- Load error, please check URL -->

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="schuhu.liolp.ch">
    <meta property="twitter:url" content="https://schuhu.liolp.ch">
    <meta name="twitter:title" content="SCHUHU">
    <meta name="twitter:description" content="SCHUHU - Login">
    <meta name="twitter:image" content="https://schuhu.liolp.ch/assets/img/branding/openGraph.png">
</head>
<body>
    <script>
        (function() {
            const saved = localStorage.getItem('schuhu-theme');
            if (saved) {
                document.documentElement.setAttribute('data-theme', saved);
            } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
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
        <h2>Willkommen zurück!</h2>
        <strong>Melde dich bitte an.</strong>

        <form id="authForm">
            <div id="loginStep">
                <div class="input-group">
                    <label>E-Mail</label>
                    <input type="email" id="loginMail" placeholder="name@example.com" required="">
                </div>
                
                <div class="input-group">
                    <label>Passwort</label>
                    <input type="password" id="loginPassword" placeholder="Super geheimes Passwort." required="">
                    <a href="resetPassword" class="forgot-password" id="forgotLink">Shit, Passwort vergessen!  </a>
                </div>
                <button type="submit" class="btn-submit" id="submitBtn">Anmelden</button>
            </div>
        </form>
        
        <p class="register-text">
            Hast du kein Konto? <a href="register">Registrieren</a>
        </p>
        <footer>
            <p>© <span id="copyright"><script>document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))</script></span> SCHUHU. Alle Rechte vorbehalten.</p>
        <p id="version-tag" style="font-size: 16px; color: var(--text-muted); margin-top: 4px; opacity: 0.85;">Version ?.?.?</p></footer>
    </div>
    <script type="module">
        import { BUILD_VERSION } from './assets/js/config.8dfc1371.js';
        const versionTags = document.querySelectorAll('[id="version-tag"]');
        versionTags.forEach(tag => {
            tag.innerText = 'Version ' + BUILD_VERSION;
        });
    </script>
    <script type="module">
        import { API_BASE_URL } from './assets/js/config.8dfc1371.js';
        import { toast } from './assets/js/toasts.d0a7f3d2.js';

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
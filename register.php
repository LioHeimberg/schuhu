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
                    <input type="text" id="regUsername" placeholder="su.hansmeier#123456" required="" disabled>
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
                        usernameInput.value = `su.${first || last}#` + Math.floor(100000 + Math.random() * 900000);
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
            <div id="codeStep" style="display: none;">
                <div class="input-group">
                    <label for="otp">Verifikations code</label>
                <div class="otp-wrapper">
                <input
                    id="otp"
                    class="otp-real-input"
                    name="code"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    pattern="[0-9]{6}"
                />
                <div class="otp-slots" aria-hidden="true">
                    <div class="otp-slot"></div>
                    <div class="otp-slot"></div>
                    <div class="otp-slot"></div>
                    <div class="otp-slot"></div>
                    <div class="otp-slot"></div>
                    <div class="otp-slot"></div>
                </div>
                </div>
                <p id="otp-error" class="otp-error" role="alert"></p>
                </div>
                <button type="submit" class="btn-submit">Code Prüfen</button>
                <script>
                    const input = document.getElementById('otp');
                    const slots = document.querySelectorAll('.otp-slot');
                    const errorEl = document.getElementById('otp-error');

                    function syncSlots() {
                        const digits = input.value.replace(/\D/g, '').slice(0, 6);
                        input.value = digits;

                        slots.forEach((slot, i) => {
                            slot.textContent = digits[i] || '';
                            slot.classList.toggle('is-active', i === Math.min(digits.length, 5));
                        });
                    }
                    input.addEventListener('invalid', (e) => {
                    e.preventDefault();
                    if (errorEl) errorEl.textContent = 'Enter all 6 digits.';
                        slots.forEach((slot) => slot.classList.add('is-error'));
                    });

                    input.addEventListener('input', () => {
                    if (errorEl) errorEl.textContent = '';
                        slots.forEach((slot) => slot.classList.remove('is-error'));
                        syncSlots();
                    });
                    input.addEventListener('focus', syncSlots);
                </script>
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
        import { BUILD_VERSION } from './assets/js/config.d264081a.js';
        const versionTags = document.querySelectorAll('[id="version-tag"]');
        versionTags.forEach(tag => {
            tag.innerText = 'Version ' + BUILD_VERSION;
        });
    </script>
    <script type="module">
        import { API_BASE_URL } from './assets/js/config.d264081a.js';
        import { toast } from './assets/js/toasts.d0a7f3d2.js';

        document.getElementById('regForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const isCodeStep = document.getElementById('codeStep').style.display !== 'none';
            if (isCodeStep) {
                const email = document.getElementById('regMail').value.trim();
                const first_name = document.getElementById('regFirstName').value.trim();
                const last_name = document.getElementById('regLastName').value.trim();
                const username = document.getElementById('regUsername').value.trim();
                const password = document.getElementById('regPassword').value.trim();
                const code = document.getElementById('otp').value.trim();

                try {
                    const response = await fetch(`${API_BASE_URL}/auth`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        credentials: 'include',
                        body: JSON.stringify({
                            act: 'checkAndRegister',
                            email,
                            first_name,
                            last_name,
                            username,
                            password,
                            code
                        })
                    });

                    const result = await response.json();

                    if (result.success) {
                        toast.show('success', 'Erfolg!', result.message || 'Keine Probleme!');
                        const sleep = ms => new Promise(resolve => {
                            setTimeout(
                                () => {resolve()},
                                ms
                            );
                        });
                        sleep(2000).then(() => window.location.href = 'login');

                    } else {
                        toast.show(
                            'error',
                            'Fehler',
                            result.message || 'Fehler.'
                        );
                    }

                } catch (error) {
                    console.error(error);
                    toast.show('error', 'Netzwerkfehler', 'Server konnte nicht erreicht werden.');
                }
            } else {

                    const email = document.getElementById('regMail').value.trim();

                    try {
                        const response = await fetch(`${API_BASE_URL}/auth`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            credentials: 'include',
                            body: JSON.stringify({
                                act: 'sendCode',
                                codeType: 'register',
                                email
                            })
                        });

                        const result = await response.json();

                        if (result.success) {
                            toast.show('success', 'Erfolg!', result.message || 'Keine Probleme!');

                            //window.location.href = 'dashboard';
                            document.querySelectorAll('#regStep input').forEach(input => {
                                input.required = false;
                            });

                            document.getElementById('regStep').style.display = 'none';
                            document.getElementById('codeStep').style.display = 'block';

                            document.getElementById('otp').required = true;
                            document.getElementById('otp').focus();

                        } else {
                            toast.show(
                                'error',
                                'Fehler',
                                result.message || 'Fehler.'
                            );
                        }

                    } catch (error) {
                        console.error(error);
                        toast.show('error', 'Netzwerkfehler', 'Server konnte nicht erreicht werden.');
                    }
                };
            });
    </script>
</body>
</html>
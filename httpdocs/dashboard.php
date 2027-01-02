<?php
    require_once __DIR__ . '/api/auth.php';

    if (!isAuthenticatet()) {
        header('Location: /login');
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
    <title>SCHUHU - Home</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <!-- FAVICONS -->
    <link rel="icon" type="image/png" href="..//assets/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="..//assets/favicon/favicon.svg" />
    <link rel="shortcut icon" href="..//assets/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="..//assets/favicon/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="SCHUHU" />
    <link rel="manifest" href="..//assets/favicon/site.webmanifest" />

    <!-- HTML Tags -->
    <meta name="description" content="SCHUHU - Home">

    <!-- Open Graph Meta Tags -->
    <meta property="og:url" content="https://schuhu.liolp.ch">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SCHUHU">
    <meta property="og:description" content="SCHUHU - Home">
    <meta property="og:image" content="https://schuhu.liolp.ch/assets/img/branding/openGraph.png"><!-- Load error, please check URL -->

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="schuhu.liolp.ch">
    <meta property="twitter:url" content="https://schuhu.liolp.ch">
    <meta name="twitter:title" content="SCHUHU">
    <meta name="twitter:description" content="SCHUHU - Home">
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
    <nav class="gen-nav" id="gen-nav" aria-label="Main">
        <img src="assets/img/branding/schuhu_text.svg" alt="SCHUHU Logo" class="gen-logo"/>
        <button type="button" class="gen-hamburger" aria-label="Menu" aria-expanded="false" aria-controls="gen-menu"><span></span><span></span><span></span></button>
        <ul id="gen-menu">
            <li><a href="/">Home</a></li>
            <li class="has-sub">
            <a href="#">Products <span class="gen-arrow" aria-hidden="true">▾</span></a>
            <ul id="gen-sub-2">
                <li><a href="#">Products 1</a></li>
                <li><a href="#">Products 2</a></li>
                <li><a href="#">Products 3</a></li>
            </ul>
            </li>
            <li><a href="#">About</a></li>
            <li class="has-sub">
            <a href="#">Services <span class="gen-arrow" aria-hidden="true">▾</span></a>
            <ul id="gen-sub-4">
                <li><a href="#">Services 1</a></li>
                <li><a href="#">Services 2</a></li>
            </ul>
            </li>
            <li><a href="#">Kontakt</a></li>
            <li class="has-sub-account">
                <a><strong id="userFirstName"></strong> <strong id="userLastName"></strong><span class="gen-arrow" aria-hidden="true">▾</span></a>
                <ul id="gen-account-sub">
                    <li><a href="#">Profil</a></li>
                    <li><a href="#">Einstellungen</a></li>
                    <li><a id="logoutBtn" style="font-weight: bold;">Abmelden</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <nav class="mobile-footer-nav" role="navigation" aria-label="Mobile Navigation">
        <a href="/" class="mobile-footer-link active" aria-current="page">
            <small>Home</small>
        </a>

        <a href="/grades" class="mobile-footer-link">
            <small>Noten</small>
        </a>

        <a href="/calendar" class="mobile-footer-link">
            <small>Kalender</small>
        </a>

        <a href="/profile" class="mobile-footer-link">
            <small>Profil</small>
        </a>
    </nav>
    <nav class="mobile-header">
        <div class="mobile-header-button">
            <button class="header-share-button" aria-label="Share page">
                <span></span>
            </button>
        </div>
        <a href="/" class="mobile-header-logo">
            <img src="../assets/img/branding/schuhu_text.svg" alt="Schuhu Logo" width="230"/>
        </a>
        <div class="mobile-header-button">
            <a href="/settings" class="header-settings-button" aria-label="Open settings">
                <span></span>
            </a>
        </div>
    </nav>
    <div class="container">
        <img src="../assets/img/branding/schuhu_text.svg" width="250"/>
        <h2>In Arbeit</h2>
        <h3>Hallo <strong id="userFirstName"></strong>!</h3>
        <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="btn-secondary">
            <span class="toggle-text">Dark</span>
        </button>
        <p>Diese Seite ist im Moment noch in Arbeit.</p>
        <p>IVE-Projekt <strong>2027</strong></p>
        <a href="https://lio.familieheimberg.ch">Lio Heimberg</a>
        <footer>
            <p>© <span id="copyright"><script>document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))</script></span> SCHUHU. Alle Rechte vorbehalten.</p>
        <p id="version-tag" style="font-size: 16px; color: var(--text-muted); margin-top: 4px; opacity: 0.85;">Version ?.?.?</p></footer>
    </div>
    <script type="module" src="../assets/js/main.js"></script>
</body>
</html>
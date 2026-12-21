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
    <title>SCHUHU - SOON TO BE!</title>
    <link rel="stylesheet" href="../assets/css/styles.56cca09a.css">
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
    <meta name="description" content="SCHUHU - SOON TO BE">

    <!-- Open Graph Meta Tags -->
    <meta property="og:url" content="https://schuhu.liolp.ch">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SCHUHU">
    <meta property="og:description" content="SCHUHU - SOON TO BE">
    <meta property="og:image" content="https://schuhu.liolp.ch/assets/img/branding/openGraph.png"><!-- Load error, please check URL -->

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="schuhu.liolp.ch">
    <meta property="twitter:url" content="https://schuhu.liolp.ch">
    <meta name="twitter:title" content="SCHUHU">
    <meta name="twitter:description" content="SCHUHU - SOON TO BE">
    <meta name="twitter:image" content="https://schuhu.liolp.ch/assets/img/branding/openGraph.png">
</head>
<body>
    <div class="bg-wrapper">
        <div class="icon-grid" id="iconGrid"></div>
    </div>
    <div class="container">
        <img src="../assets/img/branding/schuhu_text.svg" width="250"/>
        <h2>In Arbeit</h2>
        <h3>Hallo <strong id="userFirstName"></strong>!</h3>
        <p>Diese Seite ist im Moment noch in Arbeit.</p>
        <button class="btn-secondary" id="logoutBtn">Abmelden</button>
        <p>IVE-Projekt <strong>2026</strong></p>
        <a href="https://lio.familieheimberg.ch">Lio Heimberg</a>
    </div>
    <script type="module" src="../assets/js/main.c26f5071.js"></script>
</body>
</html>
<?php

function schuhuSendMail(
    string $email,
    string $subject,
    string $body,
    string $headers
): bool {
    $transport = $GLOBALS['SCHUHU_MAIL_TRANSPORT'] ?? null;

    if (is_callable($transport)) {
        return (bool) $transport(
            $email,
            $subject,
            $body,
            $headers
        );
    }

    if (getenv('SCHUHU_MAIL_DISABLED') === 'true') {
        return true;
    }

    return mail($email, $subject, $body, $headers);
}

function mailVerifyCode (int $code, string $email) {
    $subject = "SCHUHU - Verifizierungscode";
    $htmlBody = "<!DOCTYPE html>
    <html lang='de'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <meta http-equiv='X-UA-Compatible' content='IE=edge'>
        <title>SCHUHU - E-Mail verifizieren</title>
    </head>

    <body style='
        margin: 0;
        padding: 0;
        background-color: #F3EFE4;
        font-family: Arial, Helvetica, sans-serif;
        color: #354A3B;
    '>
        <table role='presentation' width='100%' cellpadding='0' cellspacing='0'
            border='0' style='background-color: #F3EFE4;'>
            <tr>
                <td align='center' style='padding: 40px 15px;'>
                    <table role='presentation' width='100%' cellpadding='0' cellspacing='0'
                        border='0' style='
                            max-width: 450px;
                            background-color: #E5DFD1;
                            border-radius: 16px;
                            overflow: hidden;
                        '>

                        <tr>
                            <td align='center' style='padding: 35px 25px 20px;'>
                                <img
                                    src='https://schuhu.liolp.ch/assets/img/branding/schuhu_text.svg'
                                    alt='SCHUHU'
                                    width='250'
                                    style='
                                        display: block;
                                        max-width: 100%;
                                        height: auto;
                                        border: 0;
                                    '
                                >
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 10px 30px 0;'>
                                <h1 style='
                                    margin: 0;
                                    font-size: 26px;
                                    font-weight: 700;
                                    line-height: 1.4;
                                    color: #354A3B;
                                '>
                                    Fast geschafft!
                                </h1>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 15px 30px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 16px;
                                    line-height: 1.6;
                                    color: #354A3B;
                                '>
                                    Willkommen bei SCHUHU!<br>
                                    Bitte bestätige deine E-Mail-Adresse,
                                    indem du den folgenden Verifizierungscode eingibst.
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 20px 25px;'>

                                <table role='presentation' cellpadding='0' cellspacing='0'
                                    border='0' style='
                                        background-color: #F3EFE4;
                                        border: 2px solid #B9B9A4;
                                        border-radius: 12px;
                                    '>
                                    <tr>
                                        <td align='center' style='
                                            padding: 20px 30px;
                                            font-size: 36px;
                                            font-weight: 700;
                                            letter-spacing: 10px;
                                            color: #354A3B;
                                            font-family: Arial, Helvetica, sans-serif;
                                        '>
                                            $code
                                        </td>
                                    </tr>
                                </table>

                            </td>
                        </tr>

                        <tr>
                            <td align='center' style='padding: 5px 30px 20px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 14px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    Dein Code ist <strong>5 Minuten</strong> gültig.
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 0 30px 30px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 13px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    Falls du kein Konto bei SCHUHU erstellt hast,
                                    kannst du diese E-Mail einfach ignorieren.
                                    Teile diesen Code niemals mit anderen Personen.
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td style='padding: 0 30px;'>
                                <div style='
                                    height: 1px;
                                    background-color: #B9B9A4;
                                    line-height: 1px;
                                    font-size: 1px;
                                '>
                                    &nbsp;
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 20px 25px 30px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 12px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    © <?= date('Y') ?> SCHUHU. Alle Rechte vorbehalten.
                                </p>

                                <p style='
                                    margin: 8px 0 0;
                                    font-size: 12px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    <a
                                        href='https://schuhu.liolp.ch'
                                        style='
                                            color: #DAA533;
                                            text-decoration: none;
                                            font-weight: 600;
                                        '
                                    >
                                        schuhu.liolp.ch
                                    </a>
                                </p>
                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>    

    </body>
    </html>";

    $plainBody = "Hi!\n\n".
        "Dein Code für die Anmeldung lautet\n".
        "$code".
        "Wichtig: Teile niemals anderen deine Sicherheitscodes mit. SCHUHU wird dich niemals auffordern, deine Codes zu teilen. weder per SMS, Screensharing oder Sonstiges. Durch das Teilen deines Sicherheitscodes mit anderen gefährdest du dein Konto und dessen Inhalt.".
        "Mit freundlichen Grüßen\n".
        "Das SCHUHU-Team\n".
        "https://schuhu.liolp.ch";

    $boundary = md5(uniqid(time()));
    $headers = "From: SCHUHU <schuhu@liolp.ch>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/alternative; boundary=\"$boundary\"\r\n";

    $body = "--$boundary\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $body .= $plainBody . "\r\n";
    $body .= "--$boundary\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $body .= $htmlBody . "\r\n";
    $body .= "--$boundary--";

    return schuhuSendMail($email, $subject, $body, $headers);
}

function mailResetPasswordCode (int $code, string $email) {
    $subject = "SCHUHU - Passwort zurücksetzen";
    $htmlBody = "<!DOCTYPE html>
    <html lang='de'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <meta http-equiv='X-UA-Compatible' content='IE=edge'>
        <title>SCHUHU - Passwort zurücksetzen</title>
    </head>

    <body style='
        margin: 0;
        padding: 0;
        background-color: #F3EFE4;
        font-family: Arial, Helvetica, sans-serif;
        color: #354A3B;
    '>
        <table role='presentation' width='100%' cellpadding='0' cellspacing='0'
            border='0' style='background-color: #F3EFE4;'>
            <tr>
                <td align='center' style='padding: 40px 15px;'>
                    <table role='presentation' width='100%' cellpadding='0' cellspacing='0'
                        border='0' style='
                            max-width: 450px;
                            background-color: #E5DFD1;
                            border-radius: 16px;
                            overflow: hidden;
                        '>

                        <tr>
                            <td align='center' style='padding: 35px 25px 20px;'>
                                <img
                                    src='https://schuhu.liolp.ch/assets/img/branding/schuhu_text.svg'
                                    alt='SCHUHU'
                                    width='250'
                                    style='
                                        display: block;
                                        max-width: 100%;
                                        height: auto;
                                        border: 0;
                                    '
                                >
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 10px 30px 0;'>
                                <h1 style='
                                    margin: 0;
                                    font-size: 26px;
                                    font-weight: 700;
                                    line-height: 1.4;
                                    color: #354A3B;
                                '>
                                    Fast geschafft!
                                </h1>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 15px 30px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 16px;
                                    line-height: 1.6;
                                    color: #354A3B;
                                '>
                                    Reset deines Passworts!<br>
                                    Bitte bestätige deine E-Mail-Adresse,
                                    indem du den folgenden Verifizierungscode eingibst.
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 20px 25px;'>

                                <table role='presentation' cellpadding='0' cellspacing='0'
                                    border='0' style='
                                        background-color: #F3EFE4;
                                        border: 2px solid #B9B9A4;
                                        border-radius: 12px;
                                    '>
                                    <tr>
                                        <td align='center' style='
                                            padding: 20px 30px;
                                            font-size: 36px;
                                            font-weight: 700;
                                            letter-spacing: 10px;
                                            color: #354A3B;
                                            font-family: Arial, Helvetica, sans-serif;
                                        '>
                                            $code
                                        </td>
                                    </tr>
                                </table>

                            </td>
                        </tr>

                        <tr>
                            <td align='center' style='padding: 5px 30px 20px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 14px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    Dein Code ist <strong>5 Minuten</strong> gültig.
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 0 30px 30px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 13px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    Falls du das Passwort deines Kontos bei SCHUHU NICHT zurücksetzen wolltest,
                                    kannst du diese E-Mail einfach ignorieren.
                                    Teile diesen Code niemals mit anderen Personen.
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td style='padding: 0 30px;'>
                                <div style='
                                    height: 1px;
                                    background-color: #B9B9A4;
                                    line-height: 1px;
                                    font-size: 1px;
                                '>
                                    &nbsp;
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style='padding: 20px 25px 30px;'>
                                <p style='
                                    margin: 0;
                                    font-size: 12px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    © <?= date('Y') ?> SCHUHU. Alle Rechte vorbehalten.
                                </p>

                                <p style='
                                    margin: 8px 0 0;
                                    font-size: 12px;
                                    line-height: 1.6;
                                    color: #77675A;
                                '>
                                    <a
                                        href='https://schuhu.liolp.ch'
                                        style='
                                            color: #DAA533;
                                            text-decoration: none;
                                            font-weight: 600;
                                        '
                                    >
                                        schuhu.liolp.ch
                                    </a>
                                </p>
                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>    

    </body>
    </html>";

    $plainBody = "Hi!\n\n".
        "Dein Code für das Zurücksetzen des Passworts lautet\n".
        "$code".
        "Wichtig: Teile niemals anderen deine Sicherheitscodes mit. SCHUHU wird dich niemals auffordern, deine Codes zu teilen. weder per SMS, Screensharing oder Sonstiges. Durch das Teilen deines Sicherheitscodes mit anderen gefährdest du dein Konto und dessen Inhalt.".
        "Mit freundlichen Grüßen\n".
        "Das SCHUHU-Team\n".
        "https://schuhu.liolp.ch";

    $boundary = md5(uniqid(time()));
    $headers = "From: SCHUHU <schuhu@liolp.ch>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/alternative; boundary=\"$boundary\"\r\n";

    $body = "--$boundary\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $body .= $plainBody . "\r\n";
    $body .= "--$boundary\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $body .= $htmlBody . "\r\n";
    $body .= "--$boundary--";

    return schuhuSendMail($email, $subject, $body, $headers);
}
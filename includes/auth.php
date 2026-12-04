<?php
require_once __DIR__ . '/db.php';

const SESSIE_DUUR = 30 * 60;      // automatisch uitloggen na 30 minuten zonder activiteit
const MAX_POGINGEN = 5;           // daarna blokkade
const BLOKKADE_DUUR = 15 * 60;    // 15 minuten per account

function start_sessie(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    session_name('og_cms');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', // live altijd HTTPS via .htaccess
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

/** Stuurt naar de loginpagina als er niemand (meer) is ingelogd. */
function vereis_login(): array
{
    start_sessie();
    $verlopen = time() - ($_SESSION['laatst_actief'] ?? 0) > SESSIE_DUUR;
    if (empty($_SESSION['beheerder_id']) || $verlopen) {
        $wasIngelogd = !empty($_SESSION['beheerder_id']);
        $_SESSION = [];
        session_destroy();
        header('Location: login.php' . ($wasIngelogd ? '?verlopen=1' : ''));
        exit;
    }
    $_SESSION['laatst_actief'] = time();
    return ['id' => $_SESSION['beheerder_id'], 'naam' => $_SESSION['beheerder_naam']];
}

/** Geeft true bij succes, anders een foutmelding. */
function probeer_login(string $email, string $wachtwoord): true|string
{
    $pdo = db('cms');
    $st = $pdo->prepare('SELECT id, naam, wachtwoord_hash, mislukte_pogingen, geblokkeerd_tot FROM beheerders WHERE email = ?');
    $st->execute([$email]);
    $b = $st->fetch();

    if (!$b) {
        password_hash($wachtwoord, PASSWORD_DEFAULT); // zelfde rekentijd als bij een bestaand account
        return 'Onjuist e-mailadres of wachtwoord.';
    }
    if ($b['geblokkeerd_tot'] !== null && strtotime($b['geblokkeerd_tot']) > time()) {
        return 'Dit account is tijdelijk geblokkeerd. Probeer het over 15 minuten opnieuw.';
    }
    if (!password_verify($wachtwoord, $b['wachtwoord_hash'])) {
        $pogingen = $b['mislukte_pogingen'] + 1;
        $blok = $pogingen >= MAX_POGINGEN ? date('Y-m-d H:i:s', time() + BLOKKADE_DUUR) : null;
        $pdo->prepare('UPDATE beheerders SET mislukte_pogingen = ?, geblokkeerd_tot = ? WHERE id = ?')
            ->execute([$blok ? 0 : $pogingen, $blok, $b['id']]);
        return $blok
            ? 'Te vaak een fout wachtwoord. Dit account is 15 minuten geblokkeerd.'
            : 'Onjuist e-mailadres of wachtwoord.';
    }

    $pdo->prepare('UPDATE beheerders SET mislukte_pogingen = 0, geblokkeerd_tot = NULL WHERE id = ?')->execute([$b['id']]);
    session_regenerate_id(true); // tegen session fixation
    $_SESSION['beheerder_id'] = (int) $b['id'];
    $_SESSION['beheerder_naam'] = $b['naam'];
    $_SESSION['laatst_actief'] = time();
    return true;
}

// ---- CSRF ----

function csrf_veld(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function controleer_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Het formulier is verlopen of ongeldig. Ga terug en probeer het opnieuw.');
    }
}

// ---- Meldingen en doorsturen ----

function melding(string $tekst): void
{
    $_SESSION['melding'] = $tekst;
}

function ga_naar(string $url): never
{
    header('Location: ' . $url);
    exit;
}

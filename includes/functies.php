<?php
date_default_timezone_set('Europe/Amsterdam');

function config(): array
{
    static $c;
    return $c ??= require __DIR__ . '/config.php';
}

ini_set('display_errors', config()['debug'] ? '1' : '0');
error_reporting(E_ALL);

/** Uitvoer naar HTML, altijd geëscaped tegen XSS. */
function e(mixed $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Pad uit de database (relatief aan public_html) bruikbaar maken vanuit een submap. */
function media_url(string $pad, string $prefix = ''): string
{
    return preg_match('#^https?://#', $pad) ? $pad : $prefix . $pad;
}

function json_antwoord(callable $maak): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    try {
        echo json_encode($maak(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    } catch (Throwable $fout) {
        error_log((string) $fout);
        http_response_code(500);
        echo '{"fout":"Gegevens konden niet worden geladen."}';
    }
}

// ---- Validatie van formulieren (altijd op de server) ----

function veld_tekst(string $naam, string $label, int $max, array &$fouten, bool $verplicht = true): string
{
    $v = trim((string) ($_POST[$naam] ?? ''));
    if ($verplicht && $v === '') {
        $fouten[$naam] = "$label is verplicht.";
    } elseif (mb_strlen($v) > $max) {
        $fouten[$naam] = "$label mag maximaal $max tekens hebben.";
    }
    return $v;
}

function veld_getal(string $naam, string $label, float $min, float $max, array &$fouten): ?float
{
    $v = filter_var(str_replace(',', '.', trim((string) ($_POST[$naam] ?? ''))), FILTER_VALIDATE_FLOAT);
    if ($v === false || $v < $min || $v > $max) {
        $fouten[$naam] = "$label moet een getal tussen $min en $max zijn.";
        return null;
    }
    return $v;
}

function veld_geheel(string $naam, string $label, int $min, int $max, array &$fouten, bool $verplicht = true): ?int
{
    $ruw = trim((string) ($_POST[$naam] ?? ''));
    if ($ruw === '' && !$verplicht) {
        return null;
    }
    $v = filter_var($ruw, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    if ($v === false) {
        $fouten[$naam] = "$label moet een heel getal tussen $min en $max zijn.";
        return null;
    }
    return $v;
}

/** INSERT bij $id 0, anders UPDATE. Kolomnamen komen uit de code, waarden gaan als parameters mee. */
function opslaan(PDO $pdo, string $tabel, array $d, int $id = 0): void
{
    $kolommen = array_keys($d);
    if ($id) {
        $sql = "UPDATE $tabel SET " . implode(', ', array_map(fn ($k) => "$k = :$k", $kolommen)) . ' WHERE id = :id';
        $d['id'] = $id;
    } else {
        $sql = "INSERT INTO $tabel (" . implode(', ', $kolommen) . ') VALUES (:' . implode(', :', $kolommen) . ')';
    }
    $pdo->prepare($sql)->execute($d);
}

// ---- Uploads ----

const UPLOAD_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];
const UPLOAD_MAX = 10 * 1024 * 1024;

/** public_html, gezien vanuit een pagina in /admin. */
function public_map(): string
{
    return dirname($_SERVER['SCRIPT_FILENAME'], 2);
}

/** Bewaart een upload onder een nieuwe naam en geeft het pad relatief aan public_html, of null. */
function bewaar_upload(array $f, array &$fouten): ?string
{
    $fout = $f['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($fout === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($fout, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $f['size'] > UPLOAD_MAX) {
        $fouten['bestand'] = 'Het bestand is groter dan 10 MB.';
        return null;
    }
    if ($fout !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        $fouten['bestand'] = 'Uploaden is mislukt. Probeer het opnieuw.';
        return null;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION));
    if (!isset(UPLOAD_TYPES[$mime]) || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
        $fouten['bestand'] = 'Alleen jpg, png, webp of pdf is toegestaan.';
        return null;
    }
    $naam = bin2hex(random_bytes(16)) . '.' . UPLOAD_TYPES[$mime];
    if (!move_uploaded_file($f['tmp_name'], public_map() . '/uploads/' . $naam)) {
        $fouten['bestand'] = 'Opslaan is mislukt.';
        return null;
    }
    return 'uploads/' . $naam;
}

/** Verwijdert alleen bestanden die het CMS zelf in /uploads heeft gezet. */
function verwijder_upload(?string $bestand): void
{
    if ($bestand && preg_match('#^uploads/[a-f0-9]{32}\.(jpg|png|webp|pdf)$#', $bestand)) {
        @unlink(public_map() . '/' . $bestand);
    }
}

/** Hoogste toegestane seconde in de video: de ingestelde lengte, anders het maximum van DECIMAL(7,2). */
function max_videotijd(PDO $pdo): float
{
    $duur = (float) $pdo->query("SELECT waarde FROM instellingen WHERE sleutel = 'video_duur'")->fetchColumn();
    return $duur > 0 ? $duur : 99999.99;
}

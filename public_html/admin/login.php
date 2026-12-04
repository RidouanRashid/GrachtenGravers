<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/layout.php';

start_sessie();
if (!empty($_SESSION['beheerder_id'])) {
    ga_naar('dashboard.php');
}
controleer_csrf();

$fout = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $resultaat = probeer_login($email, (string) ($_POST['wachtwoord'] ?? ''));
    if ($resultaat === true) {
        ga_naar('dashboard.php');
    }
    $fout = $resultaat;
}

admin_kop('Inloggen');
?>
<form method="post" class="formulier smal" novalidate>
  <?= csrf_veld() ?>
  <?php if (isset($_GET['verlopen'])): ?><p class="melding">Je was 30 minuten niet actief en bent uitgelogd.</p><?php endif ?>
  <?php if ($fout): ?><p class="fout-blok" role="alert"><?= e($fout) ?></p><?php endif ?>
  <label>E-mailadres
    <input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
  </label>
  <label>Wachtwoord
    <input type="password" name="wachtwoord" autocomplete="current-password" required>
  </label>
  <button class="knop">Inloggen</button>
</form>
<?php admin_voet();

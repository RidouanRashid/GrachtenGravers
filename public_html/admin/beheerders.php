<?php
// Beheerders: geen registratiepagina, een ingelogde beheerder maakt nieuwe accounts aan (TO hoofdstuk 6).
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/layout.php';

$beheerder = vereis_login();
controleer_csrf();
$pdo = db('cms');
$fouten = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verwijder'])) {
        $id = (int) $_POST['verwijder'];
        if ($id === $beheerder['id']) {
            melding('Je kunt je eigen account niet verwijderen.');
        } else {
            $pdo->prepare('DELETE FROM beheerders WHERE id = ?')->execute([$id]);
            melding('De beheerder is verwijderd.');
        }
        ga_naar('beheerders.php');
    }

    $naam = veld_tekst('naam', 'Naam', 100, $fouten);
    $email = veld_tekst('email', 'E-mailadres', 150, $fouten);
    if (!isset($fouten['email']) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fouten['email'] = 'Vul een geldig e-mailadres in.';
    }
    $wachtwoord = (string) ($_POST['wachtwoord'] ?? '');
    if (mb_strlen($wachtwoord) < 12) {
        $fouten['wachtwoord'] = 'Het wachtwoord moet minimaal 12 tekens hebben.';
    } elseif ($wachtwoord !== (string) ($_POST['herhaal'] ?? '')) {
        $fouten['herhaal'] = 'De wachtwoorden zijn niet gelijk.';
    }
    if (!$fouten) {
        try {
            $pdo->prepare('INSERT INTO beheerders (naam, email, wachtwoord_hash) VALUES (?, ?, ?)')
                ->execute([$naam, $email, password_hash($wachtwoord, PASSWORD_DEFAULT)]);
            melding("Beheerder $email is aangemaakt.");
            ga_naar('beheerders.php');
        } catch (PDOException $fout) {
            if ($fout->errorInfo[1] !== 1062) { // 1062: e-mailadres bestaat al (UNIQUE)
                throw $fout;
            }
            $fouten['email'] = 'Er is al een beheerder met dit e-mailadres.';
        }
    }
}

$lijst = $pdo->query('SELECT id, naam, email, aangemaakt_op, geblokkeerd_tot FROM beheerders ORDER BY naam')->fetchAll();
admin_kop('Beheerders', $beheerder);
?>
<table class="tabel">
  <thead><tr><th>Naam</th><th>E-mailadres</th><th>Aangemaakt</th><th>Status</th><th><span class="sr">Acties</span></th></tr></thead>
  <tbody>
  <?php foreach ($lijst as $b): ?>
    <tr>
      <td><?= e($b['naam']) ?><?= (int) $b['id'] === $beheerder['id'] ? ' <em>(jij)</em>' : '' ?></td>
      <td><?= e($b['email']) ?></td>
      <td><?= e(date('d-m-Y', strtotime($b['aangemaakt_op']))) ?></td>
      <td><?= $b['geblokkeerd_tot'] && strtotime($b['geblokkeerd_tot']) > time() ? 'Geblokkeerd tot ' . e(date('H:i', strtotime($b['geblokkeerd_tot']))) : 'Actief' ?></td>
      <td class="acties">
        <?php if ((int) $b['id'] !== $beheerder['id']): ?>
        <form method="post" data-bevestig="Beheerder &quot;<?= e($b['email']) ?>&quot; verwijderen?">
          <?= csrf_veld() ?>
          <button class="knop knop-rood" name="verwijder" value="<?= (int) $b['id'] ?>">Verwijderen</button>
        </form>
        <?php endif ?>
      </td>
    </tr>
  <?php endforeach ?>
  </tbody>
</table>

<form method="post" class="formulier smal" novalidate style="margin-top: 32px">
  <h2>Nieuwe beheerder</h2>
  <?= csrf_veld() ?>
  <?php if ($fouten): ?><p class="fout-blok" role="alert">Controleer de velden met een melding.</p><?php endif ?>
  <label>Naam <?= fout($fouten, 'naam') ?>
    <input name="naam" maxlength="100" value="<?= e($fouten ? ($_POST['naam'] ?? '') : '') ?>" required>
  </label>
  <label>E-mailadres <?= fout($fouten, 'email') ?>
    <input type="email" name="email" maxlength="150" value="<?= e($fouten ? ($_POST['email'] ?? '') : '') ?>" autocomplete="off" required>
  </label>
  <label>Wachtwoord, minimaal 12 tekens <?= fout($fouten, 'wachtwoord') ?>
    <input type="password" name="wachtwoord" minlength="12" autocomplete="new-password" required>
  </label>
  <label>Herhaal wachtwoord <?= fout($fouten, 'herhaal') ?>
    <input type="password" name="herhaal" minlength="12" autocomplete="new-password" required>
  </label>
  <button class="knop">Beheerder aanmaken</button>
</form>
<?php admin_voet();

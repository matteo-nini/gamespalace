<?php
// Pannello di gestione del sito: stile grafico, tocco natalizio, orari, avvisi e dati legali.
declare(strict_types=1);
require __DIR__ . '/../inc/config.php';

header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

gp_avvia_sessione();
const DURATA_SESSIONE = 7200;      // 2 ore
const TENTATIVI_MAX = 5;           // accessi errati consentiti…
const FINESTRA_TENTATIVI = 900;    // …in 15 minuti
$FILE_ACCESSI = GP_DIR_DATI . '/accessi.json.php';

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf'];
$msg = ''; $err = '';

function csrf_ok(): bool { return hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? '')); }
function ip(): string { return (string) ($_SERVER['REMOTE_ADDR'] ?? '?'); }
function campo(string $k, int $max): string {
  $v = trim(preg_replace('/\s+/u', ' ', (string) ($_POST[$k] ?? '')));
  return mb_substr($v, 0, $max);
}

$admin = gp_leggi_json(GP_FILE_ADMIN);
$loggato = !empty($_SESSION['admin']) && ($_SESSION['scade'] ?? 0) > time();
if ($loggato) $_SESSION['scade'] = time() + DURATA_SESSIONE;
$azione = $_POST['azione'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_ok()) {
    $err = 'Sessione scaduta: riprovate.';
  } elseif ($azione === 'login') {
    $accessi = gp_leggi_json($FILE_ACCESSI);
    $ora = time();
    foreach ($accessi as $k => $lista) { $accessi[$k] = array_values(array_filter((array) $lista, fn($t) => $t > $ora - FINESTRA_TENTATIVI)); if (!$accessi[$k]) unset($accessi[$k]); }
    $falliti = count($accessi[ip()] ?? []);
    if ($falliti >= TENTATIVI_MAX) {
      $err = 'Troppi tentativi errati. Riprovate tra 15 minuti.';
    } elseif (!empty($admin['hash']) && password_verify((string) ($_POST['password'] ?? ''), $admin['hash'])) {
      session_regenerate_id(true);
      $_SESSION['admin'] = true; $_SESSION['scade'] = $ora + DURATA_SESSIONE;
      $_SESSION['csrf'] = $csrf = bin2hex(random_bytes(32));
      unset($accessi[ip()]);
      gp_scrivi_json($FILE_ACCESSI, $accessi);
      header('Location: ./'); exit;
    } else {
      $accessi[ip()][] = $ora;
      gp_scrivi_json($FILE_ACCESSI, $accessi);
      usleep(400000);
      $err = 'Password non corretta.';
    }
  } elseif ($loggato && $azione === 'esci') {
    $_SESSION = []; session_destroy();
    setcookie(GP_SESSIONE, '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict']);
    header('Location: ./'); exit;
  } elseif ($loggato && $azione === 'salva') {
    $n = gp_impostazioni();
    $stile = (string) ($_POST['stile'] ?? '');
    if (isset(GP_STILI[$stile])) $n['stile'] = $stile;
    $n['natale'] = !empty($_POST['natale']);
    foreach (['giorni' => 40, 'orario' => 40, 'avviso' => 200, 'concessionario' => 80, 'concessione' => 40, 'licenza' => 60, 'ries' => 40, 'rea' => 40, 'capitale' => 60] as $k => $max) $n[$k] = campo($k, $max);
    if ($n['giorni'] === '') $n['giorni'] = GP_DEFAULT['giorni'];
    if ($n['orario'] === '') $n['orario'] = GP_DEFAULT['orario'];
    $msg = gp_scrivi_json(GP_FILE_IMPOSTAZIONI, $n) ? 'Impostazioni salvate: il sito è già aggiornato.' : '';
    if (!$msg) $err = 'Impossibile salvare: controllate i permessi della cartella «dati».';
  } elseif ($loggato && $azione === 'password') {
    $att = (string) ($_POST['attuale'] ?? ''); $p1 = (string) ($_POST['nuova'] ?? ''); $p2 = (string) ($_POST['ripeti'] ?? '');
    if (!password_verify($att, $admin['hash'] ?? '')) $err = 'La password attuale non è corretta.';
    elseif (mb_strlen($p1) < 12) $err = 'La nuova password deve avere almeno 12 caratteri.';
    elseif ($p1 !== $p2) $err = 'Le due password nuove non coincidono.';
    else {
      $admin['hash'] = password_hash($p1, PASSWORD_DEFAULT);
      $admin['aggiornata'] = date('c');
      if (gp_scrivi_json(GP_FILE_ADMIN, $admin)) { session_regenerate_id(true); $msg = 'Password cambiata.'; }
      else $err = 'Impossibile salvare la password: controllate i permessi della cartella «dati».';
    }
  }
}
$S = gp_impostazioni();
?><!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Pannello · Games Palace</title>
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/assets/brand.css?v=10">
  <link rel="stylesheet" href="admin.css?v=10">
</head>
<body>
<header class="top">
  <img src="/assets/logo.svg" alt="Games Palace" width="120" height="64">
  <span>Pannello del sito</span>
  <?php if ($loggato): ?>
  <form method="post" class="top__esci"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><button name="azione" value="esci" class="link">Esci</button></form>
  <?php endif ?>
</header>
<main class="box">
<?php if ($msg): ?><p class="ok" role="status"><?= e($msg) ?></p><?php endif ?>
<?php if ($err): ?><p class="err" role="alert"><?= e($err) ?></p><?php endif ?>

<?php if (!$loggato): ?>
  <form method="post" class="login">
    <h1>Accesso</h1>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <label>Password<input type="password" name="password" autocomplete="current-password" required autofocus></label>
    <button class="btn" name="azione" value="login">Entra</button>
  </form>
<?php else: ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <section>
      <h2>Stile grafico del sito</h2>
      <p class="hint">Scegliete lo stile e premete «Salva». Con «Anteprima» vedete il sito in quello stile senza cambiarlo per i visitatori.</p>
      <div class="stili">
        <?php foreach (GP_STILI as $id => $st): ?>
        <label class="stile">
          <input type="radio" name="stile" value="<?= e($id) ?>"<?= $S['stile'] === $id ? ' checked' : '' ?>>
          <img src="anteprime/<?= e($id) ?>.jpg" alt="" width="480" height="300" loading="lazy">
          <strong><?= e($st['nome']) ?><?= $S['stile'] === $id ? ' <em>· attivo</em>' : '' ?></strong>
          <small><?= e($st['descr']) ?></small>
          <a href="/?anteprima=<?= e($id) ?>" target="_blank" rel="noopener">Anteprima ↗</a>
        </label>
        <?php endforeach ?>
      </div>
      <label class="check"><input type="checkbox" name="natale" value="1"<?= $S['natale'] ? ' checked' : '' ?>> Tocco natalizio (neve, luci, sezione «Buone Feste»)</label>
    </section>

    <section>
      <h2>Orari e avvisi</h2>
      <div class="grid2">
        <label>Giorni di apertura<input name="giorni" value="<?= e($S['giorni']) ?>" maxlength="40" placeholder="Tutti i giorni"></label>
        <label>Orario<input name="orario" value="<?= e($S['orario']) ?>" maxlength="40" placeholder="10:00 – 03:00"></label>
      </div>
      <label>Avviso in evidenza in cima al sito <small>(lasciate vuoto per non mostrarlo)</small>
        <input name="avviso" value="<?= e($S['avviso']) ?>" maxlength="200" placeholder="Es. 24 e 31 dicembre aperti dalle 10:00 alle 20:00"></label>
    </section>

    <section>
      <h2>Dati legali nel piè di pagina</h2>
      <p class="hint">I campi vuoti non vengono mostrati.</p>
      <div class="grid2">
        <label>Concessionario ADM<input name="concessionario" value="<?= e($S['concessionario']) ?>" maxlength="80"></label>
        <label>Numero di concessione<input name="concessione" value="<?= e($S['concessione']) ?>" maxlength="40"></label>
        <label>Licenza art. 88 TULPS (n.)<input name="licenza" value="<?= e($S['licenza']) ?>" maxlength="60"></label>
        <label>Iscrizione elenco RIES (n.)<input name="ries" value="<?= e($S['ries']) ?>" maxlength="40"></label>
        <label>Numero REA di ALBA74 S.r.l.<input name="rea" value="<?= e($S['rea']) ?>" maxlength="40" placeholder="Es. GR-123456"></label>
        <label>Capitale sociale<input name="capitale" value="<?= e($S['capitale']) ?>" maxlength="60" placeholder="Es. € 10.000,00 i.v."></label>
      </div>
    </section>
    <p class="azioni"><button class="btn" name="azione" value="salva">Salva</button> <a href="/" target="_blank" rel="noopener">Apri il sito ↗</a></p>
  </form>

  <form method="post" class="pw">
    <h2>Cambia password</h2>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <div class="grid3">
      <label>Password attuale<input type="password" name="attuale" autocomplete="current-password" required></label>
      <label>Nuova password <small>(min. 12 caratteri)</small><input type="password" name="nuova" autocomplete="new-password" minlength="12" required></label>
      <label>Ripeti nuova password<input type="password" name="ripeti" autocomplete="new-password" minlength="12" required></label>
    </div>
    <button class="btn btn--light" name="azione" value="password">Cambia password</button>
  </form>
<?php endif ?>
</main>
</body>
</html>

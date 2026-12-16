<?php
// Games Palace — dati fissi del sito e impostazioni modificabili dal pannello /admin
declare(strict_types=1);

const GP_DIR_DATI = __DIR__ . '/../dati';
const GP_FILE_IMPOSTAZIONI = GP_DIR_DATI . '/impostazioni.json.php';
const GP_FILE_ADMIN = GP_DIR_DATI . '/admin.json.php';

// Dati che non cambiano (per modificarli serve mettere mano al codice)
const GP = [
  'nome'      => 'Games Palace',
  'dominio'   => 'https://gamespalace.it',
  'email'     => 'info@gamespalace.it',
  'tel'       => '0587 291514',
  'tel_link'  => '+390587291514',
  'via'       => 'Via del Tiglio 149/F',
  'centro'    => 'Centro Torretta White',
  'cap'       => '56012',
  'citta'     => 'Calcinaia',
  'prov'      => 'PI',
  'maps'      => 'https://www.google.com/maps/search/?api=1&query=Games+Palace+Via+del+Tiglio+149+Calcinaia',
  // Titolare del sito e del trattamento dei dati
  'societa'   => 'ALBA74 S.r.l.',
  'soc_via'   => 'Via Bicocchi 1',
  'soc_citta' => '58022 Follonica (GR)',
  'piva'      => '01716330533',
  'pec'       => 'alba74@arubapec.it',
  'sdi'       => 'T9K4ZHO',
];

const GP_STILI = [
  'avorio'  => ['nome' => 'Boiserie',          'descr' => 'Chiaro, come la sala: pareti bianche a pannelli, medaglione luminoso con l\'orario, tappeto rosso dell\'ingresso.'],
  'notte'   => ['nome' => 'Bacheca del bar',   'descr' => 'Serale: il listino a lettere bianche e rosse su feltro nero, con cornice in alluminio.'],
  'moderno' => ['nome' => 'Cartelli stradali', 'descr' => 'Contemporaneo: cartelli bianchi e freccia rossa sul palo, servizi su pannello blu.'],
  'sera'    => ['nome' => 'Sala di sera',      'descr' => 'La sala com\'è oggi di sera: pareti a pannelli nella luce blu e viola, foto a tutta pagina, visita della sala da scorrere.'],
];

// Valori di partenza delle impostazioni (usati se il file manca o un campo è vuoto)
const GP_DEFAULT = [
  'stile'          => 'avorio',
  'natale'         => true,
  'giorni'         => 'Tutti i giorni',
  'orario'         => '10:00 – 03:00',
  'avviso'         => '',
  'concessionario' => 'SNAITECH S.p.A.',
  'concessione'    => '',
  'licenza'        => '',
  'ries'           => '',
  'rea'            => '',
  'capitale'       => '',
];

// I dati sono salvati in file .php che iniziano con una riga di blocco: se qualcuno
// li apre dal browser vede una pagina vuota, anche se il server ignora i file .htaccess.
const GP_BLOCCO = "<?php http_response_code(404); exit; ?>\n";

function gp_leggi_json(string $file): array {
  $vecchio = substr($file, 0, -4); // vecchio formato «nome.json», usato prima di questo aggiornamento
  if (is_file($file)) $testo = substr((string) file_get_contents($file), strlen(GP_BLOCCO));
  elseif (is_file($vecchio)) $testo = (string) file_get_contents($vecchio);
  else return [];
  $j = json_decode($testo, true);
  if (!is_array($j)) return [];
  if (!is_file($file)) gp_scrivi_json($file, $j); // converte subito il vecchio file e lo cancella
  return $j;
}

function gp_scrivi_json(string $file, array $dati): bool {
  $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp.php';
  $ok = file_put_contents($tmp, GP_BLOCCO . json_encode($dati, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false;
  if (!($ok && rename($tmp, $file))) { @unlink($tmp); return false; }
  $vecchio = substr($file, 0, -4);
  if (is_file($vecchio)) @unlink($vecchio);
  return true;
}

function gp_impostazioni(): array {
  $s = array_merge(GP_DEFAULT, array_intersect_key(gp_leggi_json(GP_FILE_IMPOSTAZIONI), GP_DEFAULT));
  if (!isset(GP_STILI[$s['stile']])) $s['stile'] = GP_DEFAULT['stile'];
  $s['natale'] = (bool) $s['natale'];
  return $s;
}

function e(?string $t): string { return htmlspecialchars((string) $t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Sessione dell'amministratore: il cookie esiste solo per chi ha fatto l'accesso a /admin
const GP_SESSIONE = 'gp_admin';
function gp_avvia_sessione(): void {
  if (session_status() === PHP_SESSION_ACTIVE) return;
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
  session_name(GP_SESSIONE);
  session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict']);
  ini_set('session.use_strict_mode', '1');
  session_start();
}
function gp_admin_loggato(): bool {
  if (!isset($_COOKIE[GP_SESSIONE])) return false;  // i visitatori non ricevono cookie
  gp_avvia_sessione();
  return !empty($_SESSION['admin']) && ($_SESSION['scade'] ?? 0) > time();
}

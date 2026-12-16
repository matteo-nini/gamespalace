<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$S = gp_impostazioni();

// Anteprima di un altro stile (solo per l'amministratore collegato): /?anteprima=notte
$GP_ANTEPRIMA = false;
if (isset($_GET['anteprima']) && isset(GP_STILI[$_GET['anteprima']]) && gp_admin_loggato()) {
  $S['stile'] = $_GET['anteprima'];
  $GP_ANTEPRIMA = true;
}

header('Content-Type: text/html; charset=utf-8');
if ($GP_ANTEPRIMA) header('Cache-Control: no-store');

function gp_indirizzo(): string { return GP['via'] . ', ' . GP['centro'] . ', ' . GP['cap'] . ' ' . GP['citta'] . ' (' . GP['prov'] . ')'; }

// Converte "10:00 – 03:00" in "Mo-Su 10:00-03:00" per i dati strutturati
function gp_orario_schema(string $orario): ?string {
  return preg_match('/(\d{1,2}[:.]\d{2}).*?(\d{1,2}[:.]\d{2})/u', $orario, $m)
    ? 'Mo-Su ' . str_replace('.', ':', $m[1]) . '-' . str_replace('.', ':', $m[2]) : null;
}

function gp_testa(string $titolo, string $descr, string $percorso = '/', bool $indicizza = true): void {
  global $S, $GP_ANTEPRIMA;
  $classi = trim(($S['natale'] ? 'natale' : '') . ($GP_ANTEPRIMA ? ' anteprima' : ''));
  $schema = [
    '@context' => 'https://schema.org', '@type' => 'EntertainmentBusiness', 'name' => GP['nome'],
    'url' => GP['dominio'] . '/', 'telephone' => GP['tel_link'], 'email' => GP['email'],
    'image' => GP['dominio'] . '/foto/accoglienza.jpg',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => GP['via'] . ', ' . GP['centro'], 'addressLocality' => GP['citta'],
                  'postalCode' => GP['cap'], 'addressRegion' => GP['prov'], 'addressCountry' => 'IT'],
  ];
  if ($o = gp_orario_schema($S['orario'])) $schema['openingHours'] = $o;
  $colore = ['avorio' => '#f8f3ea', 'notte' => '#140509', 'moderno' => '#ffffff'][$S['stile']];
  ?><!doctype html>
<html lang="it" data-stile="<?= e($S['stile']) ?>"<?= $classi ? ' class="' . e($classi) . '"' : '' ?>>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titolo) ?></title>
  <meta name="description" content="<?= e($descr) ?>">
  <?php if (!$indicizza || $GP_ANTEPRIMA): ?><meta name="robots" content="noindex"><?php endif ?>
  <link rel="canonical" href="<?= e(GP['dominio'] . $percorso) ?>">
  <meta name="theme-color" content="<?= $colore ?>">
  <meta property="og:title" content="<?= e($titolo) ?>">
  <meta property="og:description" content="<?= e($descr) ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="it_IT">
  <meta property="og:url" content="<?= e(GP['dominio'] . $percorso) ?>">
  <meta property="og:image" content="<?= e(GP['dominio']) ?>/foto/accoglienza.jpg">
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
  <link rel="preload" href="/assets/fonts/cormorant-garamond-latin-500-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/assets/brand.css?v=4">
  <link rel="stylesheet" href="/assets/style.css?v=4">
  <link rel="stylesheet" href="/assets/temi/<?= e($S['stile']) ?>.css?v=4">
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body>
<?php if ($GP_ANTEPRIMA): ?>
  <div class="anteprima-avviso">Anteprima dello stile «<?= e(GP_STILI[$S['stile']]['nome']) ?>» · visibile solo a voi · <a href="/admin/">torna al pannello</a></div>
<?php endif;
}

function gp_header(bool $home = true): void {
  global $S;
  $h = $home ? '' : '/';
  ?>
  <div class="agegate" id="agegate" role="dialog" aria-modal="true" aria-labelledby="agegate-title" hidden>
    <div class="agegate__box">
      <img class="agegate__logo" src="/assets/logo.svg" alt="Games Palace" width="220" height="117">
      <h2 id="agegate-title">Avete almeno 18 anni?</h2>
      <p>Il sito presenta una sala con apparecchi da gioco con vincita in denaro, riservata ai maggiorenni.</p>
      <div class="agegate__actions">
        <button class="btn btn--primary" id="agegate-yes" type="button">Sì, sono maggiorenne</button>
        <a class="btn btn--outline" href="https://www.google.com">No, esco</a>
      </div>
    </div>
  </div>

  <?php if (trim($S['avviso']) !== ''): ?>
  <div class="avviso" role="note"><?= e($S['avviso']) ?></div>
  <?php endif ?>

  <header class="nav<?= $home ? '' : ' nav--pagina' ?>" id="top">
    <a class="nav__brand" href="/" aria-label="Games Palace, pagina iniziale">
      <img class="nav__logo nav__logo--light" src="/assets/logo-light.svg" alt="Games Palace" width="105" height="56">
      <img class="nav__logo nav__logo--dark" src="/assets/logo.svg" alt="" width="105" height="56">
    </a>
    <nav class="nav__links" aria-label="Sezioni">
      <a href="<?= $h ?>#gestione">Nuova gestione</a>
      <a href="<?= $h ?>#sala">La sala</a>
      <a href="<?= $h ?>#galleria">Foto</a>
      <a href="<?= $h ?>#dove">Dove siamo</a>
    </nav>
    <p class="nav__hours"><span><?= e($S['giorni']) ?></span> <?= e($S['orario']) ?></p>
    <a class="btn btn--primary btn--sm" href="tel:<?= GP['tel_link'] ?>">Chiamateci</a>
  </header>
<?php
}

function gp_footer(): void {
  global $S;
  $adm = [];
  if ($S['concessionario'] !== '') $adm[] = 'Concessionario ADM: ' . e($S['concessionario']) . ($S['concessione'] !== '' ? ' (concessione n. ' . e($S['concessione']) . ')' : '');
  if ($S['licenza'] !== '') $adm[] = 'Licenza art. 88 TULPS n. ' . e($S['licenza']);
  if ($S['ries'] !== '') $adm[] = 'Iscrizione elenco RIES n. ' . e($S['ries']);
  $soc = e(GP['societa']) . ' · Sede legale ' . e(GP['soc_via']) . ', ' . e(GP['soc_citta']) . ' · P.IVA ' . e(GP['piva']);
  if ($S['rea'] !== '') $soc .= ' · REA ' . e($S['rea']);
  if ($S['capitale'] !== '') $soc .= ' · Capitale sociale ' . e($S['capitale']);
  ?>
  <footer class="footer">
    <div class="wrap footer__grid">
      <div class="footer__brand">
        <img class="footer__logo footer__logo--dark" src="/assets/logo.svg" alt="Games Palace" width="180" height="96">
        <img class="footer__logo footer__logo--light" src="/assets/logo-light.svg" alt="" width="180" height="96">
        <p class="footer__contacts"><?= e(GP['via']) ?>, <?= e(GP['centro']) ?><br><?= e(GP['cap'] . ' ' . GP['citta'] . ' (' . GP['prov'] . ')') ?><br>
          <a href="tel:<?= GP['tel_link'] ?>">Tel. <?= e(GP['tel']) ?></a> · <a href="mailto:<?= e(GP['email']) ?>"><?= e(GP['email']) ?></a><br>
          <?= e($S['giorni']) ?>, <?= e($S['orario']) ?></p>
      </div>
      <div class="footer__legal">
        <p class="footer__18"><span class="pill18">18+</span> Il gioco è vietato ai minori di 18 anni. Il gioco può causare dipendenza patologica. Gioca responsabilmente.</p>
        <p>Telefono Verde Nazionale per le problematiche legate al gioco d'azzardo: <a href="tel:800558822">800 558 822</a> (Istituto Superiore di Sanità). Le probabilità di vincita sono indicate su ogni apparecchio e sul sito dell'Agenzia delle Dogane e dei Monopoli, <a href="https://www.adm.gov.it" target="_blank" rel="noopener">adm.gov.it</a>.</p>
        <?php if ($adm): ?><p><?= implode(' · ', $adm) ?></p><?php endif ?>
        <p class="footer__small"><?= $soc ?> · PEC <a href="mailto:<?= e(GP['pec']) ?>"><?= e(GP['pec']) ?></a></p>
        <p class="footer__small footer__links">© <?= date('Y') ?> Games Palace · <a href="/privacy">Privacy policy</a> · <a href="/cookie">Cookie policy</a></p>
      </div>
    </div>
  </footer>
  <script src="/assets/main.js?v=4" defer></script>
</body>
</html>
<?php
}

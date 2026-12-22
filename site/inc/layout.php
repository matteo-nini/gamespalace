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

// Ora di apertura e di chiusura ricavate dall'orario del pannello (per «Aperto ora»)
function gp_apre_chiude(): ?array {
  global $S;
  if (!preg_match('/(\d{1,2})[:.](\d{2}).*?(\d{1,2})[:.](\d{2})/u', $S['orario'], $m)) return null;
  if (!preg_match('/^\s*tutti i giorni\s*$/iu', $S['giorni'])) return null;
  return [sprintf('%02d:%s', $m[1], $m[2]), sprintf('%02d:%s', $m[3], $m[4])];
}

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
  $colore = ['luce' => '#0b0a0a', 'bianca' => '#f8f6f2', 'auto' => '#0b0a0a'][$S['stile']] ?? '#0b0a0a';
  $font = 'unbounded-latin-600-normal';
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
  <link rel="preload" href="/assets/fonts/<?= $font ?>.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/assets/style.css?v=10">
  <?php if ($S['stile'] === 'auto'): ?>
  <link rel="stylesheet" href="/assets/temi/luce.css?v=10">
  <link rel="stylesheet" href="/assets/temi/bianca.css?v=10" id="tema-chiaro" media="not all">
  <script src="/assets/tema.js?v=10"></script>
  <?php else: ?>
  <link rel="stylesheet" href="/assets/temi/<?= e($S['stile']) ?>.css?v=10">
  <?php endif ?>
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
      <img class="agegate__logo agegate__logo--dark" src="/assets/logo.svg" alt="Games Palace" width="220" height="117">
      <img class="agegate__logo agegate__logo--light" src="/assets/logo-light.svg" alt="" width="220" height="117">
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

  <svg class="sprite" aria-hidden="true" focusable="false">
    <symbol id="i-tel" viewBox="0 0 24 24"><path d="M6.6 3.5h2.8l1.4 4.3-2 1.4a12 12 0 0 0 6 6l1.4-2 4.3 1.4v2.8a2 2 0 0 1-2.1 2A16.5 16.5 0 0 1 4.6 5.6a2 2 0 0 1 2-2.1Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></symbol>
    <symbol id="i-strada" viewBox="0 0 24 24"><path d="M12 21s-6.5-6-6.5-11a6.5 6.5 0 0 1 13 0c0 5-6.5 11-6.5 11Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.4" fill="none" stroke="currentColor" stroke-width="1.8"/></symbol>
    <symbol id="i-orario" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7.5V12l3 2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-freccia" viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-bar" viewBox="0 0 24 24"><path d="M5 9h11v4.5A5.5 5.5 0 0 1 10.5 19 5.5 5.5 0 0 1 5 13.5V9Zm11 1.5h1.5a2.5 2.5 0 0 1 0 5H15.4M8 3.5c-.8 1 .8 2-.1 3M11.5 3.5c-.8 1 .8 2-.1 3M3.5 21h15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-relax" viewBox="0 0 24 24"><path d="M6 11V7.5A2.5 2.5 0 0 1 8.5 5h7A2.5 2.5 0 0 1 18 7.5V11M4.5 11A1.5 1.5 0 0 1 6 12.5V14h12v-1.5a1.5 1.5 0 1 1 3 0V18H3v-5.5A1.5 1.5 0 0 1 4.5 11ZM5 18v2M19 18v2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-vlt" viewBox="0 0 24 24"><path d="M7 3h10a1 1 0 0 1 1 1v17H6V4a1 1 0 0 1 1-1Zm1.5 3h7v6h-7zM8.5 15h7M5 21h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/></symbol>
    <symbol id="i-slot" viewBox="0 0 24 24"><path d="M4 6h13v14H4zM7 10h7v5H7zM10.5 10v5M17 9h1.5a1.5 1.5 0 0 1 1.5 1.5V12M20 7.5V12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/><circle cx="20" cy="6" r="1.6" fill="currentColor"/></symbol>
    <symbol id="i-persona" viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M5 20.5c.6-4 3.4-6.5 7-6.5s6.4 2.5 7 6.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
    <symbol id="i-clima" viewBox="0 0 24 24"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9M9.5 4.5 12 7l2.5-2.5M9.5 19.5 12 17l2.5 2.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-nofumo" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M5.6 5.6l12.8 12.8M6.5 13.5h7v2.5h-7zM16 13.5h1.5V16H16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></symbol>
    <symbol id="i-vassoio" viewBox="0 0 24 24"><path d="M3 17h18M4.5 17a7.5 7.5 0 0 1 15 0M12 7.5V6M10.5 6h3M2.5 20h19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-p" viewBox="0 0 24 24"><path d="M9 19V5h4.5a4 4 0 0 1 0 8H9" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round"/></symbol>
  </svg>

  <header class="nav<?= $home ? ' nav--home' : ' nav--pagina' ?>" id="top">
    <a class="nav__brand" href="/" aria-label="Games Palace, pagina iniziale">
      <img class="nav__logo nav__logo--light" src="/assets/logo-light.svg" alt="" width="105" height="56">
      <img class="nav__logo nav__logo--dark" src="/assets/logo.svg" alt="" width="105" height="56">
    </a>
    <nav class="nav__links" aria-label="Sezioni">
      <a href="<?= $h ?>#servizio">Il servizio</a>
      <a href="<?= $h ?>#sala">La sala</a>
      <a href="<?= $h ?>#dove">Dove siamo</a>
    </nav>
    <p class="nav__hours"><span><?= e($S['giorni']) ?></span> <?= e($S['orario']) ?></p>
    <a class="nav__tel" href="tel:<?= GP['tel_link'] ?>"><svg aria-hidden="true"><use href="#i-tel"/></svg><span>Chiamate</span></a>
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
  <script src="/assets/main.js?v=10" defer></script>
</body>
</html>
<?php
}

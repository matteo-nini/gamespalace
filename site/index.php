<?php
require __DIR__ . '/inc/layout.php';
gp_testa(
  'Games Palace Calcinaia · Sala VLT & Slot · Nuova gestione',
  'Games Palace, sala VLT e slot a Calcinaia (PI), Centro Torretta White, Via del Tiglio 149/F. Nuova gestione, servizio bar alla postazione, aperti ' . mb_strtolower($S['giorni']) . ' ' . $S['orario'] . '. Gioco riservato ai maggiorenni.'
);
gp_header();
$ac = trim($S['avviso']) === '' ? gp_apre_chiude() : null; // con un avviso attivo (chiusure, feste) lo stato automatico non si mostra
$giorni = mb_strtolower($S['giorni']);
$orario_testo = preg_replace('/\s*[–-]\s*/u', ' alle ', $S['orario']);
$disegno = fn(string $n): string => (string) file_get_contents(__DIR__ . '/assets/illustrazioni/' . $n . '.svg');
?>
  <main>
    <section class="apertura" aria-labelledby="apertura-titolo">
      <div class="fila">
        <div class="postazione postazione--penombra" aria-hidden="true">
          <div class="postazione__cappello"><img src="/assets/logo-light.svg" alt="" width="210" height="112"></div>
          <div class="postazione__schermo"><img src="/foto/logo-bancone.jpg" alt="" width="1572" height="1338" loading="lazy"></div>
          <div class="postazione__schermo2"></div>
          <div class="postazione__tasti postazione__tasti--spenti"><span class="tasto tasto--spento"></span><span class="tasto tasto--spento"></span></div>
          <div class="postazione__base"></div>
        </div>

        <div class="postazione postazione--accesa">
          <div class="postazione__cappello"><img src="/assets/logo-light.svg" alt="Games Palace" width="210" height="112"></div>
          <div class="postazione__schermo">
            <video class="apertura__video" autoplay muted loop playsinline preload="metadata" poster="/foto/sala-loop.jpg" width="720" height="1100" aria-label="La sala di sera: il soffitto stellato, il bancone dell'accoglienza e in fondo il bar con il medaglione luminoso">
              <source src="/assets/media/sala-loop.webm" type="video/webm">
              <source src="/assets/media/sala-loop.mp4" type="video/mp4">
            </video>
            <canvas class="snow" aria-hidden="true"></canvas>
          </div>
          <div class="postazione__targa">
            <h1 class="postazione__titolo" id="apertura-titolo">Sala VLT &amp; Slot a Calcinaia, <span>aperti <?= e($giorni) ?></span></h1>
            <p class="orario">
              <strong class="orario__ore"><?= e($S['orario']) ?></strong>
              <?php if ($ac): ?><span class="stato" data-apre="<?= e($ac[0]) ?>" data-chiude="<?= e($ac[1]) ?>" hidden></span><?php endif ?>
            </p>
          </div>
          <div class="postazione__tasti">
            <a class="tasto tasto--tel" href="tel:<?= GP['tel_link'] ?>">
              <svg aria-hidden="true"><use href="#i-tel"/></svg>
              <span class="tasto__et">Chiamate</span>
              <strong class="tasto__val"><?= e(GP['tel']) ?></strong>
            </a>
            <a class="tasto tasto--strada" href="<?= e(GP['maps']) ?>" target="_blank" rel="noopener">
              <svg aria-hidden="true"><use href="#i-strada"/></svg>
              <span class="tasto__et"><?= e(GP['via']) ?></span>
              <strong class="tasto__val">Indicazioni</strong>
            </a>
          </div>
          <div class="postazione__base"></div>
        </div>

        <div class="postazione postazione--penombra" aria-hidden="true">
          <div class="postazione__cappello"><img src="/assets/logo-light.svg" alt="" width="210" height="112"></div>
          <div class="postazione__schermo"><img src="/foto/sala-relax.jpg" alt="" width="1572" height="1050" loading="lazy"></div>
          <div class="postazione__schermo2"></div>
          <div class="postazione__tasti postazione__tasti--spenti"><span class="tasto tasto--spento"></span><span class="tasto tasto--spento"></span></div>
          <div class="postazione__base"></div>
        </div>
      </div>
    </section>

    <?php if ($S['natale']): ?>
    <section class="feste" id="feste" aria-labelledby="feste-title">
      <div class="lights" aria-hidden="true"></div>
      <div class="wrap feste__in">
        <h2 class="h2" id="feste-title">Buone Feste <span class="sub">da tutti noi</span></h2>
        <p class="feste__lead">Vi auguriamo un sereno Natale e un felice Anno Nuovo. Per tutte le feste vi aspettiamo in sala e al bar, per un caffè, un brindisi e un momento di relax.</p>
      </div>
    </section>
    <?php endif ?>

    <section class="section servizio" id="servizio" aria-labelledby="servizio-title">
      <div class="wrap">
        <div class="servizio__testa">
          <h2 class="h2" id="servizio-title">Nuova gestione, <span class="sub">un servizio attento</span></h2>
          <p class="lead">Games Palace riparte con una nuova gestione e con un obiettivo preciso: farvi sentire a vostro agio dal primo istante.</p>
          <p>Siamo al Centro Torretta White di Calcinaia, <?= e($giorni) ?> dalle <?= e($orario_testo) ?>, in orario continuato.</p>
        </div>
        <div class="pulsantiera">
          <ul class="pulsantiera__grandi">
            <li class="ts ts--caldo">
              <svg class="ts__icona" aria-hidden="true"><use href="#i-vassoio"/></svg>
              <h3>Bar alla postazione</h3>
              <p>Caffè e bibite vi vengono serviti direttamente alla postazione.</p>
            </li>
            <li class="ts ts--caldo">
              <svg class="ts__icona" aria-hidden="true"><use href="#i-persona"/></svg>
              <h3>Personale sempre presente</h3>
              <p>All'accoglienza e in sala trovate sempre qualcuno a disposizione.</p>
            </li>
          </ul>
          <ul class="pulsantiera__piccoli">
            <li class="tp"><svg aria-hidden="true"><use href="#i-clima"/></svg>Aria condizionata</li>
            <li class="tp"><svg aria-hidden="true"><use href="#i-nofumo"/></svg>Ambienti per non fumatori</li>
            <li class="tp"><svg aria-hidden="true"><use href="#i-p"/></svg>Parcheggio del centro</li>
            <li class="tp"><svg aria-hidden="true"><use href="#i-orario"/></svg>Orario continuato</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="section sala" id="sala" aria-labelledby="sala-title">
      <div class="wrap">
        <h2 class="h2" id="sala-title">La sala</h2>
        <p class="sala__intro">VLT e slot in sale ordinate e luminose, un bar e un salotto per una pausa.</p>
        <div class="schermi">
          <figure class="schermo schermo--grande"><img src="/foto/accoglienza.jpg" alt="L'accoglienza, con il bancone, i divani bianchi e il soffitto stellato" width="1572" height="1050" loading="lazy"><figcaption>Accoglienza</figcaption></figure>
          <figure class="schermo"><img src="/foto/sala-vlt.jpg" alt="Una sala VLT con le postazioni" width="1572" height="1050" loading="lazy"><figcaption>Sala VLT</figcaption></figure>
          <figure class="schermo"><img src="/foto/bar.jpg" alt="Il bar con il medaglione luminoso del logo sul bancone" width="1572" height="1050" loading="lazy"><figcaption>Bar</figcaption></figure>
          <figure class="schermo"><img src="/foto/slot.jpg" alt="Una fila di postazioni slot" width="1572" height="1050" loading="lazy"><figcaption>Slot</figcaption></figure>
          <figure class="schermo"><img src="/foto/corridoio.jpg" alt="Il passaggio tra le sale, con le finestre ad arco" width="1572" height="1050" loading="lazy"><figcaption>Passaggio tra le sale</figcaption></figure>
          <figure class="schermo"><img src="/foto/ingresso.jpg" alt="La porta con il logo Games Palace inciso" width="1572" height="1050" loading="lazy"><figcaption>Ingresso</figcaption></figure>
        </div>

        <h3 class="sala__sotto">La sala oggi, disegnata con la luce</h3>
        <ul class="tavole">
          <li><figure class="tavola"><?= $disegno('bar') ?><figcaption><strong>Il bar</strong>Il bancone a pannelli con il medaglione luminoso.</figcaption></figure></li>
          <li><figure class="tavola"><?= $disegno('salotto') ?><figcaption><strong>Il salotto</strong>Divani bianchi capitonné per una pausa.</figcaption></figure></li>
          <li><figure class="tavola"><?= $disegno('sala-vlt') ?><figcaption><strong>Le sale VLT</strong>Pareti a pannelli e postazioni accese.</figcaption></figure></li>
        </ul>
      </div>
    </section>

    <section class="section dove" id="dove" aria-labelledby="dove-title">
      <div class="wrap dove__grid">
        <div class="dove__testo">
          <h2 class="h2" id="dove-title">Dove siamo</h2>
          <dl class="info">
            <div class="info__riga"><dt>Indirizzo</dt><dd><?= e(GP['via']) ?><br><?= e(GP['centro']) ?><br><?= e(GP['cap'] . ' ' . GP['citta'] . ' (' . GP['prov'] . ')') ?></dd></div>
            <div class="info__riga"><dt>Orario</dt><dd><strong class="info__hours"><?= e($S['orario']) ?></strong><br><?= e($S['giorni']) ?>, orario continuato</dd></div>
            <div class="info__riga"><dt>Telefono</dt><dd><a href="tel:<?= GP['tel_link'] ?>"><?= e(GP['tel']) ?></a></dd></div>
            <div class="info__riga"><dt>Email</dt><dd><a href="mailto:<?= e(GP['email']) ?>"><?= e(GP['email']) ?></a></dd></div>
          </dl>
          <a class="btn btn--primary dove__maps" href="<?= e(GP['maps']) ?>" target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#i-strada"/></svg> Apri in Google Maps</a>
        </div>
        <figure class="dove__disegno"><?= $disegno('ingresso') ?></figure>
      </div>
    </section>
  </main>
<?php gp_footer();

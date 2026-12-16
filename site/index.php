<?php
require __DIR__ . '/inc/layout.php';
gp_testa(
  'Games Palace Calcinaia · Sala VLT & Slot · Nuova gestione',
  'Games Palace, sala VLT e slot a Calcinaia (PI), Centro Torretta White, Via del Tiglio 149/F. Nuova gestione, bar e area relax, aperti ' . mb_strtolower($S['giorni']) . ' ' . $S['orario'] . '. Gioco riservato ai maggiorenni.'
);
gp_header();
$ac = trim($S['avviso']) === '' ? gp_apre_chiude() : null; // con un avviso attivo (chiusure, feste) lo stato automatico non si mostra
$giorni = mb_strtolower($S['giorni']);
$orario_testo = preg_replace('/\s*[–-]\s*/u', ' alle ', $S['orario']);
?>
  <main>
    <section class="apertura" aria-labelledby="apertura-titolo">
      <div class="apertura__foto">
        <img src="/foto/sera-soffitto.jpg" alt="La sala di sera: il soffitto stellato, il bancone dell'accoglienza e in fondo il bar con il medaglione luminoso" width="720" height="1100" fetchpriority="high">
        <canvas class="snow" aria-hidden="true"></canvas>
      </div>
      <div class="tabella">
        <div class="tabella__insegna">
          <h1 class="tabella__titolo" id="apertura-titolo"><span class="tabella__nome">Games Palace</span> Sala VLT &amp; Slot <span class="tabella__luogo">a Calcinaia</span></h1>
          <p class="riga riga--orario">
          <svg class="riga__icona" aria-hidden="true"><use href="#i-orario"/></svg>
          <span class="riga__et">Aperti <?= e($giorni) ?></span>
          <strong class="riga__val"><?= e($S['orario']) ?></strong>
          <?php if ($ac): ?><span class="stato" data-apre="<?= e($ac[0]) ?>" data-chiude="<?= e($ac[1]) ?>" hidden></span><?php endif ?>
          </p>
        </div>
        <a class="riga riga--tel" href="tel:<?= GP['tel_link'] ?>">
          <svg class="riga__icona" aria-hidden="true"><use href="#i-tel"/></svg>
          <span class="riga__et">Chiamate</span>
          <strong class="riga__val"><?= e(GP['tel']) ?></strong>
        </a>
        <a class="riga riga--strada" href="<?= e(GP['maps']) ?>" target="_blank" rel="noopener">
          <svg class="riga__icona" aria-hidden="true"><use href="#i-strada"/></svg>
          <span class="riga__et"><?= e(GP['via']) ?> · <?= e(GP['centro']) ?></span>
          <strong class="riga__val">Indicazioni</strong>
          <svg class="riga__freccia" aria-hidden="true"><use href="#i-freccia"/></svg>
        </a>
      </div>
    </section>

    <?php if ($S['natale']): ?>
    <section class="feste" id="feste" aria-labelledby="feste-title">
      <div class="lights" aria-hidden="true"></div>
      <div class="wrap feste__in">
        <h2 class="h2" id="feste-title">Buone Feste <span class="sub">da tutti noi</span></h2>
        <p class="feste__lead">Vi auguriamo un sereno Natale e un felice Anno Nuovo. Per tutte le feste vi aspettiamo in sala e al bar, per un caffè, un brindisi e un momento di relax.</p>
        <p class="feste__hours"><span>Aperti <?= e($giorni) ?></span> <strong><?= e($S['orario']) ?></strong></p>
      </div>
    </section>
    <?php endif ?>

    <section class="section gestione" id="gestione" aria-labelledby="gestione-title">
      <div class="wrap gestione__grid">
        <div class="gestione__text">
          <h2 class="h2" id="gestione-title">Nuova gestione, <span class="sub">la stessa eleganza</span></h2>
          <p class="lead">Games Palace riparte con una nuova gestione e con un obiettivo preciso: farvi sentire a vostro agio dal primo istante.</p>
          <p>Dall'accoglienza all'area relax trovate un ambiente curato, un servizio attento, un bar completo e spazi comodi per una pausa. Siamo al Centro Torretta White di Calcinaia, con il parcheggio del centro, <?= e($giorni) ?> dalle <?= e($orario_testo) ?>, in orario continuato.</p>
        </div>
        <figure class="gestione__photo">
          <img src="/foto/logo-bancone.jpg" alt="Il logo Games Palace illuminato sul bancone del bar" width="1572" height="1338" loading="lazy">
        </figure>
      </div>
    </section>

    <section class="section sala" id="sala" aria-labelledby="sala-title">
      <div class="wrap">
        <h2 class="h2 sala__titolo" id="sala-title">In sala</h2>
        <ul class="servizi">
          <li class="servizio">
            <img class="servizio__foto" src="/foto/sera-sala-vlt.jpg" alt="Una sala VLT, con le pareti bianche a pannelli e le luci blu della sera" width="720" height="1100" loading="lazy">
            <svg class="servizio__icona" aria-hidden="true"><use href="#i-vlt"/></svg>
            <h3>Videolottery</h3>
            <p>Postazioni VLT in un ambiente curato, con personale sempre a disposizione.</p>
          </li>
          <li class="servizio">
            <img class="servizio__foto" src="/foto/sera-postazioni.jpg" alt="Una fila di apparecchi con le sedute" width="720" height="1100" loading="lazy">
            <svg class="servizio__icona" aria-hidden="true"><use href="#i-slot"/></svg>
            <h3>Slot</h3>
            <p>Apparecchi da intrattenimento in sale ordinate e luminose.</p>
          </li>
          <li class="servizio">
            <img class="servizio__foto" src="/foto/sera-bar.jpg" alt="Il bar con il medaglione luminoso del logo sul bancone" width="720" height="1100" loading="lazy">
            <svg class="servizio__icona" aria-hidden="true"><use href="#i-bar"/></svg>
            <h3>Bar</h3>
            <p>Caffetteria, bibite e aperitivi serviti con cura.</p>
          </li>
          <li class="servizio">
            <img class="servizio__foto" src="/foto/sera-salotto.jpg" alt="Il salotto con i divani bianchi capitonné" width="720" height="1100" loading="lazy">
            <svg class="servizio__icona" aria-hidden="true"><use href="#i-relax"/></svg>
            <h3>Area relax</h3>
            <p>Poltrone e salotti per una pausa in tranquillità.</p>
          </li>
          <li class="servizio servizio--p">
            <svg class="servizio__icona" aria-hidden="true"><use href="#i-p"/></svg>
            <h3>Parcheggio</h3>
            <p>Potete lasciare l'auto nel parcheggio del Centro Torretta White.</p>
          </li>
        </ul>
      </div>
    </section>

    <section class="section galleria" id="galleria" aria-labelledby="galleria-title">
      <div class="wrap">
        <h2 class="h2" id="galleria-title">Le foto <span class="sub">della sala</span></h2>
        <div class="mosaic">
          <figure class="mosaic__a"><img src="/foto/sera-accoglienza.jpg" alt="Il bancone dell'accoglienza con il medaglione del logo" width="720" height="1100" loading="lazy"><figcaption>Accoglienza</figcaption></figure>
          <figure class="mosaic__b"><img src="/foto/sera-ingresso.jpg" alt="L'ingresso di sera, con il tappeto rosso davanti alla porta" width="530" height="1040" loading="lazy"><figcaption>Ingresso</figcaption></figure>
          <figure class="mosaic__c"><img src="/foto/sera-bar.jpg" alt="Il bar" width="720" height="1100" loading="lazy"><figcaption>Bar</figcaption></figure>
          <figure class="mosaic__d"><img src="/foto/sera-parete-logo.jpg" alt="La parete con il logo Games Palace e le cinque stelle" width="720" height="1100" loading="lazy"><figcaption>La parete del logo</figcaption></figure>
          <figure class="mosaic__e"><img src="/foto/sera-sala-vlt.jpg" alt="Una sala VLT di sera" width="720" height="1100" loading="lazy"><figcaption>Sala VLT</figcaption></figure>
        </div>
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
        <figure class="dove__photo">
          <img src="/foto/sera-ingresso.jpg" alt="L'ingresso del Games Palace di sera, con il tappeto rosso" width="530" height="1040" loading="lazy">
        </figure>
      </div>
    </section>
  </main>
<?php gp_footer();

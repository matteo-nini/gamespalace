<?php
require __DIR__ . '/inc/layout.php';
gp_testa(
  'Games Palace Calcinaia · Sala VLT & Slot · Nuova gestione',
  'Games Palace, sala VLT e slot a Calcinaia (PI), Centro Torretta White, Via del Tiglio 149/F. Nuova gestione, bar e area relax, aperti ' . mb_strtolower($S['giorni']) . ' ' . $S['orario'] . '. Gioco riservato ai maggiorenni.'
);
gp_header();
$fan = '<svg class="fan" viewBox="0 0 180 70" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.2"><path d="M10 68 A80 80 0 0 1 170 68"/><path d="M30 68 A60 60 0 0 1 150 68"/><path d="M50 68 A40 40 0 0 1 130 68"/><path d="M90 68 L90 8 M90 68 L40 22 M90 68 L140 22 M90 68 L17 48 M90 68 L163 48"/></g></svg>';
?>
  <main>
    <section class="hero">
      <div class="hero__media">
        <img class="hero__photo" src="/foto/accoglienza.jpg" alt="L'ingresso e l'area accoglienza del Games Palace" fetchpriority="high">
        <div class="hero__shade" aria-hidden="true"></div>
        <canvas class="snow" aria-hidden="true"></canvas>
      </div>
      <div class="hero__frame" aria-hidden="true"></div>
      <div class="hero__content">
        <?= $fan ?>
        <p class="badge"><span class="badge__dot"></span>Nuova gestione<span class="badge__xmas"> · Buone Feste</span></p>
        <p class="hero__logo"><img src="/assets/logo-light.svg" alt="Games Palace" width="560" height="298"></p>
        <p class="hero__eyebrow">Calcinaia · Centro Torretta White</p>
        <h1 class="hero__title">Sala VLT &amp; Slot <em>a Calcinaia</em></h1>
        <p class="hero__lead">Nuova gestione, la stessa eleganza. Un ambiente curato, un servizio attento e un bar completo: vi aspettiamo in orario continuato.</p>
        <p class="hero__hours"><small>Aperti <?= e(mb_strtolower($S['giorni'])) ?></small><strong><?= e($S['orario']) ?></strong></p>
        <dl class="hero__info">
          <div><dt>Orari</dt><dd><?= e($S['orario']) ?></dd></div>
          <div><dt>Telefono</dt><dd><a href="tel:<?= GP['tel_link'] ?>"><?= e(GP['tel']) ?></a></dd></div>
          <div><dt>Dove</dt><dd><?= e(GP['via']) ?></dd></div>
        </dl>
        <div class="hero__ctas">
          <a class="btn btn--primary" href="#dove">Come arrivare</a>
          <a class="btn btn--ghost" href="tel:<?= GP['tel_link'] ?>">Chiamateci</a>
        </div>
      </div>
    </section>

    <div class="ticker" aria-hidden="true">
      <div class="ticker__track">
        <?php $voci = array_merge($S['natale'] ? ['Buone Feste'] : [], ['Sala VLT & Slot', $S['giorni'] . ' ' . $S['orario'], 'Nuova gestione', 'Bar e area relax', 'Centro Torretta White']);
        for ($k = 0; $k < 2; $k++) foreach ($voci as $v) echo '<span>' . e($v) . '</span><i></i>'; ?>
      </div>
    </div>

    <?php if ($S['natale']): ?>
    <section class="feste" id="feste" aria-labelledby="feste-title">
      <div class="lights" aria-hidden="true"></div>
      <div class="feste__baubles" aria-hidden="true">
        <span class="bauble bauble--red" style="--x:6%;--l:70px;--s:58px"></span>
        <span class="bauble bauble--gold" style="--x:13%;--l:30px;--s:42px"></span>
        <span class="bauble bauble--green" style="--x:84%;--l:40px;--s:44px"></span>
        <span class="bauble bauble--gold" style="--x:92%;--l:84px;--s:60px"></span>
      </div>
      <div class="wrap feste__in">
        <p class="eyebrow eyebrow--gold">Natale al Games Palace</p>
        <h2 class="h2" id="feste-title">Buone Feste <em>da tutti noi.</em></h2>
        <p class="feste__lead">Vi auguriamo un sereno Natale e un felice Anno Nuovo. Per tutte le feste vi aspettiamo nella nostra sala e al bar, per un caffè, un brindisi e un momento di relax in un'atmosfera calda ed elegante.</p>
        <div class="feste__hours">
          <span>Aperti <?= e(mb_strtolower($S['giorni'])) ?></span>
          <strong><?= e($S['orario']) ?></strong>
          <span>Orario continuato</span>
        </div>
      </div>
    </section>
    <?php endif ?>

    <section class="section gestione" id="gestione">
      <div class="wrap gestione__grid">
        <div class="gestione__text">
          <p class="eyebrow">Benvenuti</p>
          <h2 class="h2">Nuova gestione,<br><em>la stessa eleganza.</em></h2>
          <p class="lead">Games Palace riparte con una nuova gestione e con un obiettivo preciso: farvi sentire a vostro agio dal primo istante.</p>
          <p>Sale curate, un servizio attento e cortese, un bar completo e spazi confortevoli per una pausa. Vi aspettiamo al Centro Torretta White di Calcinaia, <?= e(mb_strtolower($S['giorni'])) ?> dalle <?= e(preg_replace('/\s*[–-]\s*/u', ' alle ', $S['orario'])) ?>, in orario continuato.</p>
        </div>
        <figure class="gestione__photo">
          <img src="/foto/logo-bancone.jpg" alt="Il logo Games Palace sul bancone del bar" loading="lazy">
        </figure>
      </div>
    </section>

    <section class="section sala" id="sala">
      <div class="wrap">
        <div class="section__head">
          <p class="eyebrow">La sala</p>
          <h2 class="h2">VLT, slot <em>e momenti di relax</em></h2>
        </div>
        <div class="cards">
          <article class="card">
            <div class="card__img"><img src="/foto/vlt-dettaglio.jpg" alt="Postazioni VLT" loading="lazy"></div>
            <div class="card__body"><h3>Videolottery</h3><p>Postazioni VLT in un ambiente curato e confortevole, con personale sempre a disposizione.</p></div>
          </article>
          <article class="card">
            <div class="card__img"><img src="/foto/slot.jpg" alt="Area slot" loading="lazy"></div>
            <div class="card__body"><h3>Slot</h3><p>Apparecchi da intrattenimento in sale ordinate, luminose e confortevoli.</p></div>
          </article>
          <article class="card">
            <div class="card__img"><img src="/foto/bar.jpg" alt="Il bar del Games Palace" loading="lazy"></div>
            <div class="card__body"><h3>Bar</h3><p>Caffetteria, bibite e aperitivi serviti con cura, in un ambiente accogliente.</p></div>
          </article>
          <article class="card">
            <div class="card__img"><img src="/foto/sala-relax.jpg" alt="Area relax con poltrona" loading="lazy"></div>
            <div class="card__body"><h3>Area relax</h3><p>Poltrone e salotti per una pausa in tutta tranquillità, in un ambiente elegante.</p></div>
          </article>
        </div>
      </div>
    </section>

    <section class="section galleria" id="galleria">
      <div class="wrap">
        <div class="section__head">
          <p class="eyebrow">Foto</p>
          <h2 class="h2">Benvenuti <em>a palazzo</em></h2>
        </div>
        <div class="mosaic">
          <figure class="mosaic__wide"><img src="/foto/sala-vlt.jpg" alt="La sala VLT con il tappeto rosso" loading="lazy"></figure>
          <figure><img src="/foto/ingresso.jpg" alt="La porta d'ingresso con il logo Games Palace" loading="lazy"></figure>
          <figure><img src="/foto/bar.jpg" alt="Il bar" loading="lazy"></figure>
          <figure><img src="/foto/corridoio.jpg" alt="Il passaggio tra le sale" loading="lazy"></figure>
          <figure class="mosaic__long"><img src="/foto/accoglienza.jpg" alt="L'ingresso e l'area accoglienza" loading="lazy"></figure>
        </div>
      </div>
    </section>

    <section class="section dove" id="dove">
      <div class="wrap dove__grid">
        <div>
          <p class="eyebrow eyebrow--gold">Dove siamo</p>
          <h2 class="h2">Vi aspettiamo<br><em>a Calcinaia.</em></h2>
          <dl class="info">
            <div><dt>Indirizzo</dt><dd><?= e(GP['via']) ?><br><?= e(GP['centro']) ?><br><?= e(GP['cap'] . ' ' . GP['citta'] . ' (' . GP['prov'] . ')') ?></dd></div>
            <div><dt>Telefono</dt><dd><a href="tel:<?= GP['tel_link'] ?>"><?= e(GP['tel']) ?></a></dd></div>
            <div><dt>Email</dt><dd><a href="mailto:<?= e(GP['email']) ?>"><?= e(GP['email']) ?></a></dd></div>
            <div><dt>Orari</dt><dd><strong class="info__hours"><?= e($S['orario']) ?></strong><br><?= e($S['giorni']) ?>, orario continuato</dd></div>
          </dl>
          <a class="btn btn--primary" href="<?= e(GP['maps']) ?>" target="_blank" rel="noopener">Apri in Google Maps</a>
        </div>
        <figure class="dove__photo">
          <img src="/foto/ingresso.jpg" alt="" loading="lazy">
        </figure>
      </div>
    </section>
  </main>
<?php gp_footer();

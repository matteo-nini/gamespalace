<?php
require __DIR__ . '/inc/layout.php';
gp_testa('Cookie policy · Games Palace Calcinaia', 'Cookie policy del sito gamespalace.it: il sito usa solo strumenti tecnici, senza cookie di profilazione o di statistica.', '/cookie');
gp_header(false);
?>
  <main class="doc">
    <div class="wrap">
      <p class="eyebrow">Informativa</p>
      <h1>Cookie policy</h1>
      <p class="doc__agg">Ai sensi dell'art. 122 del D.Lgs. 196/2003 e delle Linee guida del Garante privacy del 10 giugno 2021 · Ultimo aggiornamento: 15 dicembre 2026</p>

      <div class="box"><p style="margin:0"><strong>In breve:</strong> il sito gamespalace.it usa soltanto strumenti tecnici, necessari al suo funzionamento. Non usa cookie di profilazione, di statistica o di terze parti. Per questo non vi chiediamo il consenso e non mostriamo un banner dei cookie.</p></div>

      <h2>Che cosa sono i cookie</h2>
      <p>I cookie sono piccoli file di testo che un sito salva nel browser di chi lo visita, per poi rileggerli alle visite successive. Strumenti simili, come il «localStorage» del browser, funzionano allo stesso modo e sono regolati dalle stesse norme.</p>
      <p>I cookie e gli strumenti <strong>tecnici</strong> servono a far funzionare il sito e non richiedono il consenso. Quelli di <strong>profilazione</strong> o di statistica non anonima servono invece a tracciare il comportamento degli utenti e possono essere usati solo con il loro consenso. Il nostro sito non usa questi ultimi.</p>

      <h2>Strumenti usati da questo sito</h2>
      <table>
        <thead><tr><th>Nome</th><th>Tipo</th><th>A cosa serve</th><th>Durata</th></tr></thead>
        <tbody>
          <tr><td><code>gp_age_ok</code></td><td>Tecnico, di prima parte (localStorage)</td><td>Ricorda che avete confermato di essere maggiorenni, per non chiedervelo a ogni pagina. Resta nel vostro browser e non viene inviato a noi.</td><td>30 giorni</td></tr>
          <tr><td><code>gp_admin</code></td><td>Cookie tecnico di sessione, di prima parte</td><td>Serve solo all'area riservata di gestione del sito (/admin) e viene impostato soltanto a chi apre quella pagina: chi naviga il sito non lo riceve.</td><td>Fino alla chiusura del browser</td></tr>
          <tr><td>Cookie tecnici di sicurezza dell'hosting</td><td>Tecnici</td><td>Il fornitore di hosting (SiteGround) può impostare cookie tecnici temporanei per proteggere il sito da traffico automatico e attacchi informatici.</td><td>Sessione o poche ore</td></tr>
        </tbody>
      </table>

      <h2>Cosa non usiamo</h2>
      <ul>
        <li>Nessuno strumento di statistica (come Google Analytics) e nessun pixel pubblicitario o dei social network.</li>
        <li>Nessun contenuto incorporato da siti esterni: i caratteri tipografici sono caricati dal nostro server, e la mappa è un semplice collegamento a Google Maps, che si apre solo se lo scegliete.</li>
      </ul>

      <h2>Come gestire o cancellare cookie e dati salvati</h2>
      <p>Potete cancellare in qualsiasi momento i cookie e i dati dei siti dalle impostazioni del browser (di solito nelle sezioni «Privacy» o «Cronologia»), e potete anche impostarlo perché li blocchi. Se cancellate i dati del sito, alla visita successiva vi verrà chiesta di nuovo la conferma della maggiore età.</p>

      <h2>Titolare e contatti</h2>
      <p>Il titolare del trattamento è <?= e(GP['societa']) ?>, <?= e(GP['soc_via']) ?>, <?= e(GP['soc_citta']) ?>, P.IVA <?= e(GP['piva']) ?>. Per domande scrivete a <a href="mailto:<?= e(GP['email']) ?>"><?= e(GP['email']) ?></a>. Per tutte le informazioni sul trattamento dei dati personali, inclusi i vostri diritti, leggete la <a href="/privacy">privacy policy</a>.</p>
    </div>
  </main>
<?php gp_footer();

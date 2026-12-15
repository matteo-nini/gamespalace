<?php
require __DIR__ . '/inc/layout.php';
gp_testa('Privacy policy · Games Palace Calcinaia', 'Informativa sul trattamento dei dati personali del sito gamespalace.it, ai sensi degli articoli 13 e 14 del Regolamento (UE) 2016/679.', '/privacy');
gp_header(false);
?>
  <main class="doc">
    <div class="wrap">
      <p class="eyebrow">Informativa</p>
      <h1>Privacy policy</h1>
      <p class="doc__agg">Informativa ai sensi degli artt. 13 e 14 del Regolamento (UE) 2016/679 («GDPR») · Ultimo aggiornamento: 15 dicembre 2026</p>

      <p>Questa informativa descrive come vengono trattati i dati personali di chi visita il sito <strong>gamespalace.it</strong> e di chi contatta la sala Games Palace di Calcinaia attraverso i recapiti indicati sul sito.</p>

      <h2>1. Titolare del trattamento</h2>
      <div class="box">
        <p style="margin:0"><strong><?= e(GP['societa']) ?></strong>, che gestisce la sala Games Palace<br>
        Sede legale: <?= e(GP['soc_via']) ?>, <?= e(GP['soc_citta']) ?><br>
        P.IVA <?= e(GP['piva']) ?><br>
        Email: <a href="mailto:<?= e(GP['email']) ?>"><?= e(GP['email']) ?></a> · PEC: <a href="mailto:<?= e(GP['pec']) ?>"><?= e(GP['pec']) ?></a></p>
      </div>
      <p>Il Titolare non ha designato un Responsabile della protezione dei dati (DPO), non essendo tenuto a farlo ai sensi dell'art. 37 GDPR. Per qualsiasi richiesta relativa ai dati personali potete scrivere agli indirizzi indicati sopra.</p>

      <h2>2. Quali dati trattiamo</h2>
      <h3>Dati di navigazione</h3>
      <p>I sistemi che fanno funzionare il sito registrano, come avviene per qualunque sito internet, alcuni dati tecnici trasmessi automaticamente dal browser: indirizzo IP, data e ora della richiesta, pagina richiesta, esito della richiesta, tipo di browser e sistema operativo, pagina di provenienza. Questi dati non sono raccolti per identificare chi visita il sito, ma potrebbero permetterlo se associati ad altre informazioni.</p>
      <h3>Dati che ci comunicate voi</h3>
      <p>Se ci scrivete via email o ci telefonate, trattiamo i dati che ci fornite (ad esempio nome, indirizzo email, numero di telefono e contenuto del messaggio) solo per rispondervi.</p>
      <h3>Conferma della maggiore età</h3>
      <p>All'ingresso nel sito vi chiediamo di confermare di avere almeno 18 anni. La conferma viene salvata soltanto nel vostro browser (per 30 giorni) e non ci viene trasmessa. Maggiori dettagli nella <a href="/cookie">cookie policy</a>.</p>
      <p>Il sito <strong>non</strong> contiene moduli di registrazione o di contatto, non utilizza strumenti di statistica o di profilazione, non mostra pubblicità e non contiene contenuti incorporati da social network o da altri siti.</p>

      <h2>3. Perché li trattiamo e su quale base giuridica</h2>
      <table>
        <thead><tr><th>Finalità</th><th>Base giuridica</th><th>Conservazione</th></tr></thead>
        <tbody>
          <tr><td>Far funzionare il sito, garantirne la sicurezza e prevenire abusi (dati di navigazione)</td><td>Legittimo interesse del Titolare al funzionamento sicuro del sito (art. 6.1.f GDPR)</td><td>Per il tempo strettamente necessario, secondo i tempi di rotazione dei registri del fornitore di hosting; più a lungo solo se servono per accertare reati o difendere un diritto</td></tr>
          <tr><td>Rispondere alle vostre richieste via email o telefono</td><td>Esecuzione di misure richieste dall'interessato (art. 6.1.b GDPR) o legittimo interesse a rispondere (art. 6.1.f GDPR)</td><td>Per il tempo necessario a gestire la richiesta e comunque non oltre 24 mesi dall'ultimo contatto</td></tr>
          <tr><td>Adempiere a obblighi di legge o a richieste delle autorità</td><td>Obbligo legale (art. 6.1.c GDPR)</td><td>Per il tempo previsto dalla norma</td></tr>
          <tr><td>Accertare, esercitare o difendere un diritto in sede giudiziaria</td><td>Legittimo interesse del Titolare (art. 6.1.f GDPR)</td><td>Per la durata del procedimento e dei relativi termini</td></tr>
        </tbody>
      </table>
      <p>I dati non vengono usati per finalità di marketing né per decisioni basate unicamente su trattamenti automatizzati, compresa la profilazione.</p>

      <h2>4. Obbligatorietà del conferimento</h2>
      <p>I dati di navigazione sono necessari per visualizzare il sito. Il conferimento degli altri dati è facoltativo: senza di essi però non potremo rispondere alle vostre richieste.</p>

      <h2>5. A chi possono essere comunicati</h2>
      <ul>
        <li><strong>SiteGround</strong>, fornitore del servizio di hosting del sito, con server situati nell'Unione Europea, che agisce come responsabile del trattamento ai sensi dell'art. 28 GDPR;</li>
        <li>il fornitore del servizio di posta elettronica e i tecnici che curano la manutenzione del sito, anch'essi come responsabili del trattamento;</li>
        <li>il personale del Titolare autorizzato al trattamento;</li>
        <li>autorità pubbliche e forze dell'ordine, quando la legge lo richiede.</li>
      </ul>
      <p>I dati non vengono diffusi né venduti a terzi.</p>

      <h2>6. Trasferimenti fuori dall'Unione Europea</h2>
      <p>Il sito è ospitato su server nell'Unione Europea e il Titolare non trasferisce i dati fuori dallo Spazio economico europeo. Il pulsante «Apri in Google Maps» è un semplice collegamento: soltanto se lo usate verrete portati sul sito di Google, che tratta i dati secondo la propria informativa.</p>

      <h2>7. I vostri diritti</h2>
      <p>In qualsiasi momento potete chiedere al Titolare:</p>
      <ul>
        <li>l'accesso ai vostri dati e una copia degli stessi (art. 15);</li>
        <li>la rettifica dei dati inesatti o l'integrazione di quelli incompleti (art. 16);</li>
        <li>la cancellazione dei dati (art. 17), nei casi previsti;</li>
        <li>la limitazione del trattamento (art. 18);</li>
        <li>la portabilità dei dati, quando applicabile (art. 20);</li>
        <li>di opporvi al trattamento basato sul legittimo interesse, per motivi legati alla vostra situazione particolare (art. 21).</li>
      </ul>
      <p>Per esercitare i diritti basta scrivere a <a href="mailto:<?= e(GP['email']) ?>"><?= e(GP['email']) ?></a> o alla PEC <a href="mailto:<?= e(GP['pec']) ?>"><?= e(GP['pec']) ?></a>. Risponderemo entro un mese dalla richiesta. Avete inoltre il diritto di proporre reclamo al Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener">garanteprivacy.it</a>).</p>

      <h2>8. Minori</h2>
      <p>Il sito presenta una sala con apparecchi da gioco con vincita in denaro ed è rivolto esclusivamente a persone maggiorenni. Il Titolare non raccoglie consapevolmente dati di minori di 18 anni.</p>

      <h2>9. Modifiche</h2>
      <p>Questa informativa può essere aggiornata, ad esempio per cambiamenti normativi o del sito. La versione in vigore è sempre pubblicata su questa pagina, con la data dell'ultimo aggiornamento.</p>
    </div>
  </main>
<?php gp_footer();

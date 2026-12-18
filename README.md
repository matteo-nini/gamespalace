# Games Palace · Calcinaia

Sito, video promo per i monitor in sala e firme email. Logo: **L1**, il logo originale ridisegnato. "Games" è in corsivo e la coda della G passa sopra la P, PALACE è tra due filetti e sotto c'è **VLT & SLOT**. I file sono in `site/assets/logo.svg` (sfondi chiari) e `logo-light.svg` (sfondi scuri). Le proposte sono in `brand/proposte-grafica/`.
Le firme email usano tre stili (Avorio & Oro, Notte Bordeaux, Contemporaneo) con Cormorant Garamond e Montserrat; i video usano la linea grafica del sito.
Il sito, ridisegnato a dicembre 2026, ha due stili selezionabili dal pannello (descritti in `DESIGN.md`), con la stessa struttura: in apertura il logo, l'orario con «aperto ora», i tasti Chiamate e Indicazioni e il video della sala in un pannello incorniciato. Colori della sala: bianco, rosso, oro e nero.
- **Luce delle postazioni** (`luce`): la sala di sera, fondo nero caldo con oro e rosso.
- **Sala bianca** (`bianca`): pulito e chiaro come la sala alla base, pareti bianche a pannelli, rosso e oro.
- **Automatico** (`auto`): chiaro di giorno e scuro dalla sera; cambia da solo all'alba e al tramonto di Calcinaia (`site/assets/tema.js`).
Font: Unbounded e Manrope.

Tutti i font sono inclusi in locale (`site/assets/fonts/`, licenze OFL accanto). Le foto della sala sono in `site/foto/`.

## Sito — `site/` (PHP, per SiteGround)
Pagine: `index.php` (home), `privacy.php` (`/privacy`), `cookie.php` (`/cookie`), `404.php`. La struttura comune è in `inc/layout.php`.
I dati fissi (indirizzo, telefono, società titolare) sono in `inc/config.php`.

### Pannello di gestione — `https://gamespalace.it/admin/`
Si entra con una password. Dal pannello si gestiscono:
- lo **stile del sito** (Luce delle postazioni, Automatico, Sala bianca), con anteprima visibile solo a chi è collegato;
- il **tocco natalizio** (neve, luci, sezione «Buone Feste»);
- **giorni e orario** di apertura, mostrati in tutto il sito;
- un **avviso in evidenza** in cima alle pagine (per esempio gli orari delle feste);
- i **dati legali** nel piè di pagina: concessionario e concessione ADM, licenza art. 88 TULPS, RIES, REA, capitale sociale;
- il **cambio password**.

Protezioni:
- il pannello blocca l'accesso per 15 minuti dopo 5 tentativi errati;
- i moduli sono protetti contro le richieste contraffatte (CSRF);
- la sessione scade dopo 2 ore;
- le cartelle `dati/` e `inc/` non sono raggiungibili dal web.

Le impostazioni sono salvate in `site/dati/impostazioni.json.php`. La password è salvata in forma cifrata (hash) in `site/dati/admin.json.php`. Questi file iniziano con una riga PHP che li rende illeggibili dal browser anche se il server ignorasse i file `.htaccess`.

### Pubblicazione su SiteGround
1. In Site Tools: Dominio → Collegare gamespalace.it e attivare **Let's Encrypt** (HTTPS). PHP 8.1 o superiore.
2. Caricare **il contenuto** della cartella `site/` dentro `public_html/` (File Manager o FTP). Includere anche il file nascosto `.htaccess`.
3. Verificare che la cartella `public_html/dati/` sia scrivibile da PHP (permessi 755 sulla cartella, 644 sui file: è lo standard su SiteGround).
4. Aprire `https://gamespalace.it/admin/`, entrare con la password iniziale e **cambiarla subito**.
5. Negli aggiornamenti successivi **non sovrascrivere** `public_html/dati/`: lì ci sono le impostazioni e la password scelte dal pannello.

Il file `.htaccess` fa questo:
- forza HTTPS e toglie il «www»;
- crea gli indirizzi puliti `/privacy` e `/cookie`;
- imposta le intestazioni di sicurezza (CSP, HSTS, nosniff) e la cache dei file statici.

Il sito non usa cookie di profilazione né statistiche, quindi non serve il banner dei cookie. Usa solo strumenti tecnici: la conferma della maggiore età salvata nel browser e il cookie di sessione del pannello. È tutto descritto nella cookie policy.

Per provarlo in locale: `cd site && php -S localhost:8000`. Gli indirizzi puliti `/privacy` e `/cookie` funzionano solo su Apache; in locale usare `privacy.php` e `cookie.php`.

## Firme email — `firma/`
Tre firme HTML per info@gamespalace.it, una per stile. Le istruzioni per Gmail, Outlook, Apple Mail e la webmail sono in `firma/LEGGIMI.md`.
Il logo è caricato dal sito (`/assets/firma/`), quindi compare solo dopo che il sito è online.

## Video — `video/`
I video usano i due stili del sito: **bianca** (chiaro: bianco, rosso e oro) in `video/out/bianca/` e **luce** (scuro: nero, oro e rosso) in `video/out/luce/`, con i caratteri Unbounded e Manrope.
Lo stile si sceglie con `?stile=` sulle scene. `node render.mjs` genera tutti gli stili elencati in `videos.json` → `stili`. Per uno solo: `STILE=bianca node render.mjs`.

### Canali — `video/out/<stile>/TV-1.mp4` … `TV-5.mp4` e `BAR.mp4`
Sei montaggi diversi da mettere **in loop**: cinque per i televisori della sala e uno per lo schermo del bar
(più centrato su bar, caffè e accoglienza). Le TV vicine non mostrano mai la stessa cosa nello stesso momento;
ogni canale contiene sempre orari, informazioni e il messaggio di gioco responsabile.

### Versioni lunghe (1 ora) — `video/out/<stile>/lunghi/`
Per le TV vecchie, dove a ogni cambio file il lettore si blocca e mostra il nome in sovrimpressione:
`TV-1-60min.mp4` … `TV-5-60min.mp4`, `BAR-60min.mp4`. Ogni file dura un'ora e a ogni giro le scene sono
rimescolate (mai la stessa scena due volte di fila). Impostare sul lettore la ripetizione del singolo file.
Usano una codifica più leggera (circa 350 MB l'ora, qualità visivamente uguale). Non sono su GitHub (limite 100 MB per file): si generano con `node render.mjs lunghi`
(la durata si cambia in `videos.json` → `lunghi.minuti`). Restano sotto i 4 GB, il limite delle chiavette FAT32.

Codifica compatibile con TV e lettori USB datati: H.264 High@4.0, 1920×1080, 25 fps, senza audio.

In ogni fotogramma restano sempre visibili:
- in alto: logo e **Sala VLT & Slot · Nuova gestione**;
- fascia rossa: **Tutti i giorni 10:00 – 03:00**, indirizzo, telefono;
- avvertenze 18+ / gioco responsabile / Telefono Verde.

Tutti i testi stanno nell'area sicura delle TV (5% dai bordi, così l'overscan non taglia nulla) e non
vanno mai a capo spezzando le parole: il renderer lo controlla su ogni scena e si ferma se trova un testo tagliato.

### Scene singole — `video/out/<stile>/scene/` (solo in locale, non su GitHub)
apertura · nuova-gestione · orari · sala-vlt-slot (rulli) · jackpot · jackpot-rete · galleria · vlt · slot · bar ·
promo-caffe · aperitivo · mattino · notte · dove-siamo (non usata nei canali) · accoglienza · gioco-responsabile ·
natale-auguri · natale-anno-nuovo · natale-feste · natale-brindisi

Ogni canale ha sempre le scene orari e jackpot (in due versioni) e, durante le feste, gli auguri di Natale.

### Muro delle vincite — `video/out/<stile>/VINCITE.mp4` e `VINCITE-classico.mp4` (+ versioni da 1 ora)
Canale per una TV dedicata: il muro delle vincite (ticket grande che cambia ogni ~4 s + elenco di tutte le vincite; delle vincite si mostrano solo mese e anno, mai il giorno né l'ora)
alternato a orari, jackpot e gioco responsabile. `VINCITE` è natalizio, `VINCITE-classico` è per dopo le feste.
- **Solo ticket reali** pagati in sala, con la **foto del ticket** (`video/ticket/`, integrale e non oscurata,
  ritagliata sul solo ticket) e sotto importo, mese e anno in grande. Usare solo ticket già incassati.
- Per aggiungere o sostituire un ticket: foto ritagliata in `video/ticket/`, una riga in
  `video/scenes/contenuti.js` → `VINCITE` (il muro mostra i primi 5), poi `node render.mjs muro-vincite` e `node render.mjs canali`.
- L'importo è quello del ticket incassato (credito residuo), non necessariamente la vincita netta: per questo
  la scritta è "Ticket pagato in sala".

### Tema di Natale
Neve, filo di luci sotto l'intestazione, palline appese ai lati e "Buone Feste" accanto a "Nuova gestione",
in tutte le scene. Si attiva con `tema: "natale"` in `video/scenes/contenuti.js`. Dopo le feste:
`tema: ""`, togliere le scene `natale-*` dai canali in `videos.json` e rilanciare `node render.mjs`.

### Immagini statiche — `video/out/<stile>/`
In 4K (3840×2160), senza indirizzo: `sfondo-monitor-natale.png` e `sfondo-monitor-natale-solo-logo.png` (con neve,
palline e "Buone Feste"), `sfondo-monitor.png` e `sfondo-monitor-solo-logo.png` (versione normale, per dopo le feste).

### Modificare testi, promo e canali
- **Testi e info** (orari, indirizzo, telefono, testi di ogni scheda): `video/scenes/contenuti.js`.
- **Nuova promo**: aggiungi una scheda in `contenuti.js` (layout `centro` o `foto`) e una riga in
  `video/videos.json` → `scene`, poi inseriscila in uno o più `canali`.
- **Ordine dei canali**: `video/videos.json` → `canali`.
- Rigenera con `cd video && node render.mjs` (Node.js, Playwright/Chromium e ffmpeg).
  `node render.mjs canali` rimonta canali e versioni lunghe senza rifare le scene.

## Da verificare prima della pubblicazione
- Dati da completare dal pannello: numero di concessione SNAITECH, licenza art. 88 TULPS, RIES, REA e capitale sociale di ALBA74 S.r.l. REA e capitale sono obbligatori sul sito di una S.r.l. (art. 2250 c.c.).
- Confermare che le VLT e le slot della sala siano in concessione SNAITECH S.p.A.
- Muro delle vincite: verificare con il concessionario che sia ammesso sui monitor interni (i limiti del Decreto Dignità riguardano anche la comunicazione delle vincite).
- Pubblicità del gioco con vincite in denaro: il Decreto Dignità (art. 9, DL 87/2018) e le linee guida AGCOM limitano fortemente i messaggi promozionali, soprattutto online. Far verificare testi del sito e dei video al concessionario/consulente prima dell'uso.

# Games Palace · Calcinaia

Sito vetrina e video promo per i monitor in sala. Logo: versione **A "Firma"** — "Games" in corsivo,
PALACE tra due filetti e **VLT & SLOT** sotto, senza le stelle (file in `brand/logo/`; le altre proposte
sono in `brand/proposte-logo/`). Colori dell'arredamento: avorio, rosso del tappeto, oro.
Font: Cormorant Garamond e Montserrat (inclusi in locale).
Le foto della sala sono in `site/foto/` e sono usate sia dal sito sia dai video.

## Sito — `site/`
Sito statico (HTML/CSS/JS, nessuna dipendenza, font inclusi in locale): si pubblica copiando la cartella `site/` su qualsiasi hosting (Netlify, Vercel, GitHub Pages, hosting tradizionale).

- Avviso maggiore età all'ingresso, fascia "gioco responsabile" e numero verde ISS nel footer.
- **Foto**: sono in `site/foto/` (ingrandite dalle foto Google originali). Per sostituirne una basta
  sovrascrivere il file con lo stesso nome; le nuove foto professionali miglioreranno molto la resa.
- Testi, telefono e orari sono in `site/index.html`. Gli orari sono sempre in vista: nella barra in alto,
  nell'intestazione e nella sezione "Dove siamo".
- **Natale**: neve leggera nell'intestazione, sezione "Buone Feste" con luci e palline, ticker con gli auguri.
  Dopo le feste basta togliere `class="natale"` dal tag `<html>` in `site/index.html`.

## Video — `video/`
### Canali — `video/out/TV-1.mp4` … `TV-5.mp4` e `BAR.mp4`
Sei montaggi diversi da mettere **in loop**: cinque per i televisori della sala e uno per lo schermo del bar
(più centrato su bar, caffè e accoglienza). Le TV vicine non mostrano mai la stessa cosa nello stesso momento;
ogni canale contiene sempre orari, informazioni e il messaggio di gioco responsabile.

### Versioni lunghe (1 ora) — `video/out/lunghi/`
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

### Scene singole — `video/out/scene/`
apertura · nuova-gestione · orari · sala-vlt-slot (rulli) · jackpot · jackpot-rete · galleria · vlt · slot · bar ·
promo-caffe · aperitivo · mattino · notte · dove-siamo (non usata nei canali) · accoglienza · gioco-responsabile ·
natale-auguri · natale-anno-nuovo · natale-feste · natale-brindisi

Ogni canale ha sempre le scene orari e jackpot (in due versioni) e, durante le feste, gli auguri di Natale.

### Muro delle vincite — `video/out/VINCITE.mp4` e `VINCITE-classico.mp4` (+ versioni da 1 ora)
Canale per una TV dedicata: il muro delle vincite (ticket grande che cambia ogni ~4 s + elenco di tutte le vincite)
alternato a orari, jackpot e gioco responsabile. `VINCITE` è natalizio, `VINCITE-classico` è per dopo le feste.
- **Solo ticket reali** pagati in sala, con la **foto del ticket** (`video/ticket/`) e sotto importo, data e ora in grande.
  Le foto sono ritagliate sul solo ticket (niente nomi scritti a mano) e codice a barre e codice di convalida sono
  sfocati: con quei codici un ticket non ancora scaduto si potrebbe incassare.
- Per aggiungere o sostituire un ticket: foto ritagliata e oscurata in `video/ticket/`, una riga in
  `video/scenes/contenuti.js` → `VINCITE` (il muro mostra i primi 5), poi `node render.mjs muro-vincite` e `node render.mjs canali`.
- L'importo è quello del ticket incassato (credito residuo), non necessariamente la vincita netta: per questo
  la scritta è "Ticket pagato in sala".

### Tema di Natale
Neve, filo di luci sotto l'intestazione, palline appese ai lati e "Buone Feste" accanto a "Nuova gestione",
in tutte le scene. Si attiva con `tema: "natale"` in `video/scenes/contenuti.js`. Dopo le feste:
`tema: ""`, togliere le scene `natale-*` dai canali in `videos.json` e rilanciare `node render.mjs`.

### Immagini statiche — `video/out/`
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
- Telefono `0587 291514` e indirizzo vengono dal vecchio sito: confermare che siano ancora validi con la nuova gestione.
- Muro delle vincite: verificare con il concessionario che sia ammesso sui monitor interni (i limiti del Decreto Dignità riguardano anche la comunicazione delle vincite).
- Pubblicità del gioco con vincite in denaro: il Decreto Dignità (art. 9, DL 87/2018) e le linee guida AGCOM limitano fortemente i messaggi promozionali, soprattutto online. Far verificare testi del sito e dei video al concessionario/consulente prima dell'uso.

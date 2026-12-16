---
name: Games Palace
description: "Sito informativo della sala VLT & Slot di Calcinaia: una postazione della sala accesa, in due stili selezionabili, «Luce delle postazioni» (sera) e «Sala bianca» (giorno)."
colors:
  laccato: "#0a0a12"
  notte: "#12122a"
  pannello: "#17172e"
  fondo-piede: "#07070d"
  testo: "#f5f5fa"
  attenuato: "#c3c3dc"
  linea: "rgba(244,242,238,.14)"
  blu-led: "#3d6bff"
  viola-led: "#8a5cff"
  viola-coda: "#c06bff"
  ciano-spigolo: "#5fe6ff"
  boiserie: "#f4f2ee"
  inchiostro: "#15152a"
  grigio-targa: "#4a4a66"
  luce-calda: "#ffe9c2"
  luce-calda-chiara: "#fff3dc"
  testo-su-calda: "#1a1206"
  rosso-logo: "#c8102e"
  verde-aperto: "#0d7a45"
  fondo-disegni: "#0f0f22"
  tratto-disegni: "#a9bbff"
  bianca-muro: "#f7f6f3"
  bianca-muro-ombra: "#eceae4"
  bianca-legno: "#d9cfc2"
  bianca-superficie: "#ffffff"
  bianca-attenuato: "#50506a"
  bianca-linea: "rgba(21,21,42,.12)"
  bianca-indaco: "#3a2fb8"
  bianca-indaco-scuro: "#2a2190"
  bianca-tratto-disegni: "#3a3a5a"
typography:
  display-orario:
    fontFamily: "Unbounded, system-ui, sans-serif"
    fontSize: "clamp(2.1rem, 10vw, 2.9rem)"
    fontWeight: 600
    lineHeight: 1.05
    letterSpacing: "-0.02em"
    fontFeature: "tnum, lnum"
  headline:
    fontFamily: "Unbounded, system-ui, sans-serif"
    fontSize: "clamp(1.8rem, 6vw, 3rem)"
    fontWeight: 600
    lineHeight: 1.12
    letterSpacing: "-0.01em"
  tasto-valore:
    fontFamily: "Unbounded, system-ui, sans-serif"
    fontSize: "1.3rem"
    fontWeight: 600
    lineHeight: 1.15
    letterSpacing: "-0.01em"
  title:
    fontFamily: "Unbounded, system-ui, sans-serif"
    fontSize: "1.05rem"
    fontWeight: 600
    lineHeight: 1.3
  lead:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.5
  body:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.65
  tasto-etichetta:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "0.9rem"
    fontWeight: 600
    lineHeight: 1.25
  label-incisa:
    fontFamily: "Unbounded, system-ui, sans-serif"
    fontSize: "0.85rem"
    fontWeight: 600
    lineHeight: 1.6
    letterSpacing: "0.04em"
rounded:
  postazione: "130px 130px 28px 28px / 86px 86px 28px 28px"
  cappello: "118px 118px 14px 14px / 78px 78px 14px 14px"
  targa: "14px"
  tasto: "16px"
  schermo: "18px"
  pannello: "20px"
  riquadro: "24px"
  pillola: "999px"
spacing:
  gutter: "16px"
  max: "1160px"
  tasti: "10px"
  tasti-servizio: "14px"
  schermi: "16px"
  fila: "34px"
  sezione: "clamp(60px, 9vw, 112px)"
components:
  tasto-chiamate:
    backgroundColor: "{colors.luce-calda}"
    textColor: "{colors.testo-su-calda}"
    typography: "{typography.tasto-valore}"
    rounded: "{rounded.tasto}"
    padding: "10px 18px"
    height: "66px"
  tasto-indicazioni:
    backgroundColor: "{colors.blu-led}"
    textColor: "{colors.testo}"
    typography: "{typography.tasto-valore}"
    rounded: "{rounded.tasto}"
    padding: "10px 18px"
    height: "66px"
  targa:
    backgroundColor: "{colors.boiserie}"
    textColor: "{colors.inchiostro}"
    typography: "{typography.display-orario}"
    rounded: "{rounded.targa}"
    padding: "14px 16px 12px"
  tasto-servizio:
    backgroundColor: "{colors.pannello}"
    textColor: "{colors.testo}"
    typography: "{typography.title}"
    rounded: "{rounded.pannello}"
    padding: "20px 20px 22px"
  button-primary:
    backgroundColor: "{colors.luce-calda}"
    textColor: "{colors.testo-su-calda}"
    rounded: "{rounded.targa}"
    padding: "0.85em 1.6em"
    height: "52px"
  button-primary-hover:
    backgroundColor: "{colors.luce-calda-chiara}"
  button-primary-bianca:
    backgroundColor: "{colors.bianca-indaco}"
    textColor: "{colors.bianca-superficie}"
    rounded: "{rounded.targa}"
    padding: "0.85em 1.6em"
    height: "52px"
  button-primary-bianca-hover:
    backgroundColor: "{colors.bianca-indaco-scuro}"
  nav-telefono:
    backgroundColor: "{colors.luce-calda}"
    textColor: "{colors.testo-su-calda}"
    rounded: "{rounded.pillola}"
    padding: "0 16px"
    height: "48px"
  pannello-info:
    backgroundColor: "{colors.pannello}"
    textColor: "{colors.testo}"
    rounded: "{rounded.pannello}"
    padding: "8px 24px"
  tasto-servizio-bianca:
    backgroundColor: "{colors.bianca-superficie}"
    textColor: "{colors.inchiostro}"
    typography: "{typography.title}"
    rounded: "{rounded.pannello}"
    padding: "20px 20px 22px"
  didascalia-schermo:
    backgroundColor: "{colors.laccato}"
    textColor: "{colors.testo}"
    rounded: "{rounded.pillola}"
    padding: "6px 14px"
---

# Design System: Games Palace

## Overview

**Creative North Star: "La postazione accesa di sera"**

Il sito è una postazione della sala, accesa di sera. Chi lo apre riconosce subito una sala slot dalla sagoma: il cappello ad arco che si illumina con il logo, lo schermo arrotondato, la pulsantiera, i profili di luce blu e viola che corrono sugli spigoli. Ma sullo schermo non c'è un gioco: c'è la sala stessa che si muove (il video in loop), sotto la targhetta bianca con l'orario e se la sala è aperta adesso, e sui tasti illuminati «Chiamate» e «Indicazioni». Il resto della pagina continua la stessa sala: il servizio come una fila di tasti accesi, le foto dentro schermi con il profilo di luce, la sala ridisegnata come un neon, il pannello «Dove siamo».

La materia è poca e precisa: laccato nero profondo e notte come fondo, la luce LED che va dal ciano al blu al viola solo sui bordi, il bianco boiserie delle pareti della sala per la targhetta dell'orario, la luce calda del bar per tutto ciò che è servizio e contatto. Il mondo rifiuta il nero-oro da casinò con monete e rulli e il crema-serif da hotel: niente oro, niente simboli da gioco, niente vincite sugli schermi.

La stessa postazione vive in due luci, scelte dal pannello: **«Luce delle postazioni»** (chiave `luce`) è la sala di sera, tutta laccato nero e luce LED; **«Sala bianca»** (chiave `bianca`) è la sala di giorno, com'è davvero alla base, con pareti bianche a pannelli, una fascia di pavimento in legno chiaro e sezioni bianche. In entrambe le postazioni restano nere laccate con il profilo di luce: cambia la stanza intorno, non la macchina.

Il sito è informativo per legge e per scelta: la postazione mostra la sala, l'orario e la strada, mai un invito a giocare. Il pubblico è adulto, anche anziano, quasi sempre da telefono e di sera: testo grande, contrasti netti, i due tasti di contatto sopra la piega a 390px.

**Key Characteristics:**
- Un solo HTML e due stili: la stanza cambia (notte o parete bianca), la postazione no.
- Una sola postazione accesa al centro; a desktop due postazioni in penombra ai lati con foto della sala negli schermi.
- In «Luce delle postazioni» fondo scuro (laccato, notte, pannello) lavato dal basso da luce blu e viola; in «Sala bianca» muro bianco a pannelli, fascia di legno chiaro, sezioni bianche con ombre morbide.
- Profili di luce a gradiente disegnati come bordo di 2px, solo sulle superfici che nella sala sono illuminate.
- Luce calda (sempre con testo scuro) per il servizio e il contatto, blu e viola per la macchina e la strada, ciano solo sugli spigoli; in «Sala bianca» l'indaco prende link, etichette e pulsanti comuni.
- Unbounded per titoli e cifre, Manrope per il testo; l'orario è la cifra più grande della prima schermata.
- Foto e video veri della sala, sempre dentro uno schermo; disegni della sala tracciati come neon.

### Stili selezionabili

Il sito pubblico ha due stili con la stessa struttura HTML, elencati in `GP_STILI` in `site/inc/config.php`: «Luce delle postazioni» (chiave `luce`, stile predefinito in `GP_DEFAULT`) e «Sala bianca» (chiave `bianca`). I fogli si caricano in quest'ordine:
- `site/assets/style.css`: la struttura comune (accessibilità, impaginazione, avviso età, Natale, pagine di testo, colori neutri di ripiego).
- `site/assets/temi/luce.css`: il mondo intero (caratteri Unbounded e Manrope, colori, sagome, profili di luce, postazione).
- `site/assets/temi/bianca.css`: importa `luce.css` e ridefinisce solo la stanza: variabili di fondo, testo, accento, pavimento, parete, disegni, e le superfici di sezione, intestazione, piè, avviso età. Non tocca la postazione.

Il foglio `site/assets/brand.css` (Cormorant Garamond e Montserrat) resta per il pannello `/admin`, per i video in `video/` e per le firme in `firma/`; non fa parte del mondo del sito. L'anteprima di uno stile si apre dal pannello con `/?anteprima=bianca` (solo per l'amministratore collegato).

Per aggiungere un altro stile selezionabile:
1. Aggiungere una voce a `GP_STILI` in `site/inc/config.php`, con nome e descrizione; la chiave è anche il nome del foglio del tema.
2. Creare il foglio nella cartella `site/assets/temi/`, con il nome della chiave e l'estensione `.css`. Per una variante della stessa sala, partire da `site/assets/temi/bianca.css`: importare `luce.css` e ridefinire solo le variabili e le superfici della stanza. Per un mondo nuovo, partire da `site/assets/temi/luce.css` (stesse classi, stesse variabili `--illu-*` per i disegni). `site/inc/layout.php` lo carica già da `$S['stile']`.
3. In `site/inc/layout.php` aggiungere la chiave alla mappa `$colore` (il colore di `theme-color`: oggi `#0a0a12` per `luce`, `#f7f6f3` per `bianca`). La variabile `$font` (carattere precaricato, oggi `unbounded-latin-600-normal`) è fissa: va resa dipendente dallo stile solo se il nuovo stile cambia carattere. I caratteri si ospitano in `site/assets/fonts/` con la licenza OFL accanto.
4. Aggiungere l'immagine di anteprima 480×300 nella cartella `site/admin/anteprime/`, con il nome della chiave, come `site/admin/anteprime/luce.jpg` e `site/admin/anteprime/bianca.jpg`.
5. Aumentare il numero `?v=` su tutti i fogli e su `main.js` in `site/inc/layout.php`, su `brand.css` e `admin.css` in `site/admin/index.php`, e sull'`@import` di `luce.css` dentro `site/assets/temi/bianca.css` (e in ogni altro tema che lo importa).

## Colors

Una sala in cui la luce ha tre temperature: LED blu e viola per la macchina, bianco boiserie per la targhetta, luce calda del bar per il servizio. I token senza prefisso sono di «Luce delle postazioni» e valgono anche per la postazione in «Sala bianca»; i token con prefisso `bianca-` sono solo della stanza di «Sala bianca».

### Primary
- **Luce calda del bar** (#ffe9c2): il colore del servizio e del contatto. In entrambi gli stili: tasto «Chiamate», tasto telefono dell'intestazione, icone dei servizi alla persona (bar alla postazione, personale), riquadro dell'orario delle feste. Solo in «Luce delle postazioni» anche pulsante primario, seconda riga dei titoli di sezione, etichette del pannello «Dove siamo», link nelle pagine di testo e avviso in evidenza (in «Sala bianca» li prende l'indaco). Il testo sopra è sempre **testo su luce calda** (#1a1206); l'hover schiarisce a **luce calda chiara** (#fff3dc).

### Secondary
- **Blu LED** (#3d6bff) e **viola LED** (#8a5cff): la luce della macchina. Insieme formano il tasto «Indicazioni» (gradiente a 135°), il lavaggio di luce sul pavimento dell'apertura e di «Dove siamo», il bagliore sotto la postazione, il fondo del cappello. Il viola è anche il colore della selezione del testo.
- **Viola di coda** (#c06bff): solo l'ultimo punto del gradiente del profilo.

### Tertiary
- **Ciano dello spigolo** (#5fe6ff): un filo di luce. Primo punto del profilo, linea sotto l'intestazione e sopra il piè di pagina, anello delle icone dei servizi, anello di messa a fuoco (3px, distanza 3px).
- **Rosso del logo** (#c8102e): il bordo del simbolo 18+ nel piè di pagina e «a Calcinaia» nella targhetta.
- **Verde aperto** (#0d7a45, pallino #16a35f): solo lo stato «Aperto ora» sulla targhetta.

### Neutral
- **Laccato** (#0a0a12): fondo della pagina, dell'apertura in basso, delle feste; anche `theme-color` di «Luce delle postazioni».
- **Notte** (#12122a): fondo della sala e della parte alta dell'apertura.
- **Pannello** (#17172e): tasti di servizio, pannello info, riquadro delle feste, avviso età.
- **Fondo del piè** (#07070d): solo il piè di pagina.
- **Testo** (#f5f5fa) e **attenuato** (#c3c3dc): testo principale e secondario sul fondo scuro.
- **Linea** (rgba(244,242,238,.14)): divisori tra le righe del pannello info e delle tabelle.
- **Boiserie** (#f4f2ee): la targhetta dell'orario, sfumata da #fbfaf7; e, quasi trasparente (7%), la parete a pannelli dietro la fila. Sopra: **inchiostro** (#15152a) e **grigio della targa** (#4a4a66).
- **Fondo dei disegni** (#0f0f22) e **tratto dei disegni** (#a9bbff): le tavole della sala, con la luce calda per le lampade.

### Sala bianca (solo la stanza)
- **Muro** (#f7f6f3): fondo della pagina, della sala e delle feste; anche `theme-color`. Nell'apertura sfuma dal bianco e incontra a metà altezza la parete a pannelli (righe al 7% e una cornice al 6% di inchiostro).
- **Legno chiaro** (#d9cfc2 → #e6ded3): la fascia di pavimento sotto la fila di postazioni, dal 62% dell'apertura in giù.
- **Ombra del muro** (#eceae4): il piè di pagina.
- **Bianco** (#ffffff): sezioni servizio e «Dove siamo», tasti di servizio, pannello info, riquadri feste e avviso età, fondo dei disegni.
- **Inchiostro** (#15152a) e **attenuato** (#50506a): testo; **linea** rgba(21,21,42,.12) per i divisori.
- **Indaco** (#3a2fb8, hover #2a2190): seconda riga dei titoli, etichette incise, link, pulsanti primari («Apri in Google Maps», «Sì, sono maggiorenne»), avviso in evidenza, con testo bianco. Le icone dei servizi della sala in blu #2c3fb0 su blu al 10%.
- **Tratto dei disegni** (#3a3a5a) su bianco, senza bagliore neon; messa a fuoco in blu LED (#3d6bff) invece che in ciano.

### Named Rules
**The Luce Calda Rule.** La luce calda (#ffe9c2) appartiene a ciò che è servizio o contatto: telefono, strada verso la sala, bar, personale, orari. Un elemento decorativo o di navigazione non la usa mai, e in ogni stile porta sempre il testo scuro #1a1206.

**The Filo Ciano Rule.** Il ciano (#5fe6ff) è un filo sugli spigoli: bordi, linee di 1px, anelli, messa a fuoco. Non è mai un fondo pieno né un colore di testo.

**The Postazione Nera Rule.** In ogni stile la postazione resta laccata nera con cappello acceso, schermo, targhetta boiserie e tasti illuminati: uno stile cambia la stanza (fondi, sezioni, accento, disegni), mai la macchina.

**The Rosso del Logo Rule.** Il rosso (#c8102e) compare solo nel simbolo 18+ e in un dettaglio della targhetta; non è un colore d'azione.

## Typography

**Display Font:** Unbounded (ripiego system-ui, sans-serif), pesi 400 e 600, ospitato in `site/assets/fonts/`. Largo e geometrico come le scritte illuminate delle postazioni; porta titoli, cifre, valori dei tasti ed etichette incise.
**Body Font:** Manrope (ripiego system-ui, sans-serif), pesi 400, 600 e 700, ospitato in `site/assets/fonts/`. Chiaro e grande per un pubblico anche anziano, al telefono. Caratteri e gerarchia sono gli stessi nei due stili.

### Hierarchy
- **Display orario** (Unbounded 600, clamp(2.1rem, 10vw, 2.9rem), interlinea 1.05, -0.02em, cifre tabellari e allineate, mai a capo): l'orario sulla targhetta. È la cifra più grande della prima schermata.
- **Headline** (Unbounded 600, clamp(1.8rem, 6vw, 3rem), 1.12, -0.01em, `text-wrap: balance`): titoli di sezione. La seconda parte del titolo (`.sub`) va a capo in peso 400, in luce calda («Luce delle postazioni») o indaco («Sala bianca»).
- **Valore del tasto** (Unbounded 600, 1.3rem, 1.15, -0.01em): il numero di telefono e «Indicazioni» sui tasti della pulsantiera.
- **Title** (Unbounded 600, 1.05rem, 1.3): nomi dei servizi, titoli delle tavole disegnate.
- **Lead** (Manrope 600, 1.25rem, 1.5, massimo 40ch): la frase d'apertura di una sezione.
- **Body** (Manrope 400, 1.125rem, 1.65): tutto il testo; misura 56–70ch.
- **Etichetta del tasto** (Manrope 600, 0.9rem, 1.25, opacità .85): la riga sopra il valore («Chiamate», l'indirizzo).
- **Etichetta incisa** (Unbounded 600, 0.85rem, 1.6, +0.04em, maiuscolo): le voci del pannello «Dove siamo» in luce calda (indaco in «Sala bianca»). Il titolo della targhetta (0.82rem, +0.06em, maiuscolo, grigio della targa) è la stessa incisione.

### Named Rules
**The Cifre Rule.** Orari, telefono e numeri sono sempre in Unbounded con cifre tabellari e allineate (`tabular-nums lining-nums`) e non vanno mai a capo.

**The Incisione Rule.** Il maiuscolo spaziato esiste solo come incisione su una superficie: la targhetta dell'orario e le etichette del pannello info. Non diventa mai un occhiello sopra un titolo di sezione.

## Layout

Contenitore `.wrap` largo fino a 1160px con margine laterale di 16px. Le sezioni respirano con clamp(60px, 9vw, 112px) in verticale; il riquadro delle feste con clamp(56px, 8vw, 96px).

**Apertura.** Sotto i 980px una sola postazione accesa a tutta larghezza (massimo 460px), centrata; le due in penombra sono nascoste. Dai 980px una fila a tre colonne (1fr, minmax(0, 460px), 1fr) allineate in basso, distanza 34px; le laterali (massimo 300px, opacità .5, saturazione .7, schermo 3:4, base di 90px) si appoggiano alla postazione centrale. Dai 1200px la centrale arriva a 500px e le laterali a 320px. Lo sfondo dell'apertura sovrappone il pavimento di luce, la parete a tre pannelli e il passaggio dalla notte al laccato.

**Postazione.** Dall'alto: cappello (96px, 72px nelle laterali), schermo 16:11 con il video, targhetta, pulsantiera a una colonna con distanza di 10px. Margini interni 10–12px tra le parti.

**Servizio.** Sei tasti in griglia 3 colonne, 2 sotto i 900px, 1 sotto i 560px; distanza 14px (10px su telefono).

**Sala.** Griglia di schermi a 3 colonne, distanza 16px; il primo schermo occupa 2×2. Sotto i 760px 2 colonne, distanza 10px, primo e ultimo a tutta riga. Poi tre tavole disegnate in fila (una colonna sotto i 760px).

**Dove siamo.** Due colonne (pannello info e disegno dell'ingresso), una sotto gli 860px; le righe del pannello passano da etichetta di 120px a etichetta sopra il valore.

**Intestazione.** Fissa in alto; i link di sezione spariscono sotto i 980px, il tasto telefono diventa un cerchio di 48px sotto i 520px, l'orario sparisce sotto i 340px.

In «Sala bianca» la griglia è identica; cambia solo lo sfondo dell'apertura (muro, parete a pannelli, fascia di legno dal 62%, lavaggio blu al 16% sul pavimento) e le postazioni in penombra salgono a opacità .7.

Punti di passaggio osservati: 340, 520, 560, 760, 860, 900, 980, 1200px.

## Elevation & Depth

La profondità è luce, non carta: superfici scure che si staccano per bagliore colorato e per il profilo luminoso. Le ombre nere servono solo a far sparire la base delle postazioni nel buio.

### Shadow Vocabulary
- **Bagliore della postazione** (`inset 0 1px 0 rgba(255,255,255,.12), 0 40px 60px -30px rgba(61,107,255,.55), 0 20px 40px -20px rgba(0,0,0,.9)`): il corpo della postazione, luce blu che cade sul pavimento.
- **Cappello acceso** (`inset 0 0 0 1px rgba(95,230,255,.35), inset 0 -2px 0 rgba(95,230,255,.6)`): il filo ciano dentro il cappello; il logo ha `drop-shadow(0 2px 10px rgba(138,92,255,.6))`.
- **Vetro dello schermo** (`inset 0 0 0 2px #000, 0 0 0 1px rgba(255,255,255,.1)`) con un riflesso diagonale bianco al 13% e un velo di laccato in basso.
- **Spessore del tasto** (Chiamate `0 3px 0 #b8935a, 0 12px 24px -10px rgba(255,214,150,.75)`; Indicazioni `0 3px 0 #3b2fa8, 0 12px 24px -10px rgba(110,90,255,.85)`; targhetta `0 2px 0 #c9c6d6, 0 10px 24px -8px rgba(244,242,238,.3)`): il bordo fisico del tasto, nel tono scuro del tasto stesso, più il bagliore del suo colore.
- **Linea di luce dell'intestazione** (`0 1px 0 rgba(95,230,255,.25), 0 2px 0 rgba(138,92,255,.25)`; dopo 24px di scorrimento `0 1px 0 rgba(95,230,255,.35), 0 12px 30px -14px rgba(0,0,0,.9)`).
- **Tasto telefono** (`0 0 0 3px rgba(255,233,194,.18), 0 6px 18px -6px rgba(255,214,150,.6)`).
- **Ombra morbida della sala bianca** (`0 12px 26px -18px rgba(21,21,42,.35)`; sui tasti di servizio preceduta da `0 1px 0 rgba(21,21,42,.04)`): solo in «Sala bianca», per tasti di servizio, pannello info e tavole disegnate su fondo bianco. Postazione in «Sala bianca»: `inset 0 1px 0 rgba(255,255,255,.12), 0 30px 50px -28px rgba(61,107,255,.5), 0 22px 40px -22px rgba(21,21,42,.55)`; intestazione `0 1px 0 rgba(61,107,255,.35), 0 2px 0 rgba(138,92,255,.2)`.
- **Disegni al neon** (`drop-shadow(0 0 2px rgba(110,140,255,.7))` sul tratto, `drop-shadow(0 0 1px rgba(169,187,255,.6))` sulla tavola).

### Named Rules
**The Profilo Rule.** Il profilo luminoso è un bordo di 2px con il gradiente a 170° ciano → blu → viola → viola di coda, disegnato con la maschera su `::before` e con lo stesso raggio della superficie. Si accende solo sulle superfici che nella sala sono illuminate: postazione accesa, schermi delle foto, tasti di servizio, pannello info, riquadro delle feste, avviso età. Mai su testo, pulsanti o immagini senza schermo. In «Sala bianca» il profilo dei tasti di servizio scende a opacità .75.

**The Spessore del Tasto Rule.** Il bordo pieno sotto (2–3px, verso il basso, nel tono scuro del tasto) appartiene solo ai tasti della pulsantiera e alla targhetta, ed è accompagnato dalla corsa del tasto (`translateY(2px)` alla pressione). Pannelli, schermi e pulsanti comuni non lo usano.

## Shapes

Due famiglie di forma. La **sagoma** della macchina: la postazione ha un arco ellittico in alto (130px/86px) e angoli di 28px in basso; il cappello ripete l'arco (118px/78px) e chiude a 14px. Le **superfici** della sala sono rettangoli morbidi: targhetta e pulsanti 14px, tasti e schermo della postazione 16px, schermi delle foto e tavole 18px, pannelli e tasti di servizio 20px, riquadri feste e avviso età 24px. Pillole (999px) per il tasto telefono e le didascalie degli schermi; cerchi per le icone dei servizi (52px) e il simbolo 18+ (46px, bordo rosso di 5px). I divisori sono linee di 1px nel colore linea; non ci sono bordi visibili se non il profilo di luce.

**The Sagoma Rule.** L'arco ellittico in alto appartiene solo alla postazione e al suo cappello; nessun'altra superficie lo imita.

## Components

### Postazione (componente firma)
*La macchina della sala, accesa, che mostra la sala invece del gioco.* Corpo in gradiente verticale #1a1a34 → #101022 → #0b0b16, raggio della sagoma, interno 12px 12px 16px, bagliore della postazione, profilo luminoso. Il cappello (#0d0d20 con alba viola-blu dal basso) porta il logo chiaro alto 68px e, se il movimento è consentito, si accende all'apertura con l'animazione `accensione` (1.6s, cubic-bezier(.2,.7,.2,1): sfarfallio poi luce piena). Lo schermo 16:11 contiene il video della sala (webm e mp4, immagine di attesa) con riflesso e velo; con «riduci movimento» o risparmio dati il video resta fermo sull'immagine. A Natale la neve cade dentro lo schermo. Le postazioni in penombra sono decorative (`aria-hidden`), con foto vere.

### Targhetta dell'orario
*Una placca di boiserie avvitata sotto lo schermo.* Fondo #fbfaf7 → boiserie, raggio 14px, interno 14px 16px 12px, testo centrato. È uguale in entrambi gli stili. Contiene il titolo della pagina (H1, incisione maiuscola), i giorni, l'orario in display e lo stato calcolato sull'ora di Roma: «Aperto ora · chiude alle …» in verde con pallino, oppure «Chiuso ora · apre alle …» in grigio della targa. Lo stato si nasconde quando c'è un avviso attivo o quando i giorni non sono «Tutti i giorni».

### Tasti della pulsantiera
*Tasti fisici illuminati.* Griglia icona (28px) + etichetta + valore, altezza minima 66px, interno 10px 18px, raggio 16px. **Chiamate**: gradiente luce calda chiara → luce calda, testo su luce calda. **Indicazioni**: gradiente 135° blu → viola, testo bianco, apre Google Maps. Hover: `brightness(1.08)`; pressione: corsa di 2px; transizione .15s.

### Tasti di servizio
*Una fila di tasti accesi, uno per servizio.* Fondo pannello (bianco con ombra morbida in «Sala bianca»), raggio 20px, interno 20px 20px 22px, profilo luminoso. Icona in un cerchio di 52px: blu al 16% con anello ciano per i servizi della sala, luce calda piena per quelli alla persona (`ts--caldo`). Titolo in title, testo attenuato 1.02rem.

### Schermi delle foto
*Ogni foto della sala sta dentro uno schermo.* Fondo nero, raggio 18px, 3:2, profilo luminoso sopra la foto. Didascalia in pillola in basso a sinistra, Manrope 600 0.95rem: laccato all'82% con testo bianco in «Luce delle postazioni», bianco al 92% con inchiostro in «Sala bianca».

### Tavole disegnate
*La sala tracciata con la luce.* SVG in linea da `site/assets/illustrazioni/` (bar, salotto, sala VLT, ingresso) con le classi `t` (tratto 1.6), `tf` (tratto fine 1, opacità .6), `luce`, `oro`, `rosso`, `bianco`, `foglia`, `punto`; i colori arrivano dal tema tramite `--illu-fondo`, `--illu-tratto`, `--illu-luce`, `--illu-rosso`, `--illu-blu`, `--illu-oro`, `--illu-bianco`. In «Luce delle postazioni»: fondo #0f0f22, tratto #a9bbff, lampade in luce calda, bagliore neon sul tratto. In «Sala bianca»: fondo bianco, tratto #3a3a5a, lampade in luce calda, oro #b8935a, nessun bagliore, ombra morbida. Raggio 18px (20px per l'ingresso).

### Pulsanti
*Interruttori puliti.* Altezza minima 52px, interno .85em 1.6em, Manrope 700 1rem, raggio 14px, icona 22px. **Primario**: il colore `--accent` dello stile; luce calda con testo #1a1206 e hover luce calda chiara in «Luce delle postazioni», indaco con testo bianco e hover #2a2190 in «Sala bianca». **Contorno**: bordo 2px del colore del testo, trasparente (nell'avviso età in bianco). Messa a fuoco: anello di 3px a 3px di distanza, ciano o blu LED secondo lo stile.

### Intestazione
*La cornice della sala.* Laccato al 94% con logo chiaro in «Luce delle postazioni», bianco al 96% con logo scuro in «Sala bianca»; fissa, logo alto 48px (40px su telefono), link Manrope 600 che in hover passano alla luce calda, orario in Unbounded 600 1rem con i giorni sopra (luce calda o indaco), tasto telefono a pillola in luce calda alto 48px.

### Pannello «Dove siamo»
*Una scheda della sala.* Fondo pannello (bianco con ombra morbida in «Sala bianca»), raggio 20px, interno 8px 24px, profilo luminoso. Righe separate dalla linea; etichette incise in luce calda (indaco in «Sala bianca»); orario in Unbounded 600 1.7rem. Sotto, il pulsante primario «Apri in Google Maps».

### Feste
*Attivo dal pannello.* Riquadro pannello, raggio 24px, profilo luminoso, filo di luci con lampadine che scintillano (2s) appoggiato sul bordo alto, orario delle feste in un riquadro luce calda con cifre Unbounded 2.2rem. Luci e neve si fermano con «riduci movimento».

### Avviso età
*La prima cosa che il sito chiede.* Velo rgba(5,5,12,.9) (inchiostro al 75% in «Sala bianca»), riquadro pannello (bianco in «Sala bianca») largo 460px, raggio 24px, profilo luminoso, logo chiaro o scuro secondo il fondo, titolo Unbounded 600 1.6rem, pulsante primario «Sì, sono maggiorenne» e contorno «No, esco». La risposta è ricordata 30 giorni.

### Piè di pagina
*I dati legali in chiaro.* Fondo del piè con filo ciano in alto, testo #c9c9dd e link bianchi in «Luce delle postazioni»; ombra del muro con filo blu, testo attenuato e link in inchiostro in «Sala bianca». Blocco obbligatorio sempre presente: simbolo 18+ con il divieto ai minori e il messaggio sul gioco responsabile, Telefono Verde ISS 800 558 822, rimando ad ADM, dati del concessionario, della licenza e RIES quando presenti, dati societari, privacy e cookie.

## Do's and Don'ts

### Do:
- **Do** mettere nella prima schermata a 390px la postazione accesa con orario, stato e i due tasti «Chiamate» e «Indicazioni» sopra la piega.
- **Do** mostrare dentro gli schermi solo la sala vera: il video in loop, le foto, i disegni ricavati dal video.
- **Do** usare la luce calda (#ffe9c2) con il testo #1a1206 per ogni azione di contatto o servizio, in entrambi gli stili.
- **Do** lasciare la postazione laccata nera con il profilo di luce anche in uno stile chiaro; uno stile nuovo ridefinisce la stanza, non la macchina.
- **Do** disegnare il profilo luminoso con il gradiente a 170° e la maschera su `::before`, 2px, raggio ereditato.
- **Do** scrivere orari e numeri in Unbounded con cifre tabellari, senza andare a capo.
- **Do** fermare video, accensione, neve e luci quando il visitatore chiede meno movimento o risparmio dati.
- **Do** tenere il blocco legale completo nel piè di pagina di ogni pagina.
- **Do** colorare i disegni solo tramite le variabili `--illu-*` del tema.

### Don't:
- **Don't** usare il nero-oro da casinò, monete, rulli, fiches, simboli da gioco, importi o vincite, né sugli schermi né altrove.
- **Don't** usare il crema-serif da hotel: Cormorant Garamond e Montserrat di `site/assets/brand.css` restano al pannello, ai video e alle firme.
- **Don't** usare il ciano come fondo o come colore di testo.
- **Don't** mettere testo bianco sulla luce calda, nemmeno in «Sala bianca».
- **Don't** mettere il profilo luminoso su testo, pulsanti o foto fuori da uno schermo, né doppio sulla stessa superficie.
- **Don't** usare il rosso del logo (#c8102e) per azioni o titoli; in «Sala bianca» l'accento delle azioni comuni è l'indaco (#3a2fb8).
- **Don't** mettere un occhiello in maiuscolo spaziato sopra i titoli di sezione.
- **Don't** dare l'arco della sagoma a superfici che non sono la postazione.
- **Don't** caricare caratteri, script o immagini da server esterni.

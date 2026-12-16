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
  luce-calda-fondo: "#efcb8a"
  testo-su-calda: "#1a1206"
  tasto-strada: "#2c4fe0"
  tasto-notte: "#1b1d48"
  tasto-notte-testo: "#eef0ff"
  rosso-logo: "#c8102e"
  verde-aperto: "#0d7a45"
  fondo-disegni: "#0f0f22"
  tratto-disegni: "#a9bbff"
  bianca-muro: "#f7f6f3"
  bianca-muro-ombra: "#eceae4"
  bianca-pavimento: "#e4e3e0"
  bianca-superficie: "#ffffff"
  bianca-attenuato: "#50506a"
  bianca-linea: "rgba(21,21,42,.12)"
  bianca-indaco: "#3a2fb8"
  bianca-indaco-scuro: "#2a2190"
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
    fontSize: "1.1rem"
    fontWeight: 600
    lineHeight: 1.3
  lead:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.5
  titolo-targa:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "1.05rem"
    fontWeight: 700
    lineHeight: 1.35
  body:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.65
  tasto-etichetta:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "0.95rem"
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
  pulsantiera: "26px"
  pillola: "999px"
spacing:
  gutter: "16px"
  max: "1160px"
  tasti: "10px"
  tasti-grandi: "14px"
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
    backgroundColor: "{colors.tasto-strada}"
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
  pulsantiera:
    backgroundColor: "{colors.pannello}"
    rounded: "{rounded.pulsantiera}"
    padding: "18px"
  tasto-servizio:
    backgroundColor: "{colors.luce-calda}"
    textColor: "{colors.testo-su-calda}"
    typography: "{typography.title}"
    rounded: "{rounded.schermo}"
    padding: "20px 22px 22px"
  tasto-piccolo:
    backgroundColor: "{colors.tasto-notte}"
    textColor: "{colors.tasto-notte-testo}"
    rounded: "{rounded.targa}"
    padding: "10px 16px"
    height: "60px"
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
  pannello-info-bianca:
    backgroundColor: "{colors.bianca-superficie}"
    textColor: "{colors.inchiostro}"
    rounded: "{rounded.pannello}"
    padding: "8px 24px"
  didascalia-schermo:
    backgroundColor: "{colors.laccato}"
    textColor: "{colors.testo}"
    rounded: "{rounded.pillola}"
    padding: "6px 14px"
---

# Design System: Games Palace

## Overview

**Creative North Star: "La postazione accesa"**

Il sito è una postazione della sala, accesa. Chi lo apre riconosce subito una sala slot dalla sagoma: il cappello ad arco che si illumina con il logo, lo schermo arrotondato, la targhetta, i tasti illuminati, il profilo di luce blu e viola che corre sullo spigolo. Ma sullo schermo non c'è un gioco: c'è la sala stessa che si muove (il video in loop), sotto la targhetta bianca con l'orario e se la sala è aperta adesso, e sui tasti «Chiamate» e «Indicazioni». Il resto della pagina continua la stessa sala: il servizio come una seconda pulsantiera, le foto dentro schermi incorniciati di nero, la sala ridisegnata con la luce, il pannello «Dove siamo».

La stessa postazione vive in due luci, scelte dal pannello. **«Luce delle postazioni»** (chiave `luce`) è la sala di sera: laccato nero e notte come fondo, la luce LED dal ciano al blu al viola, la parete a pannelli appena visibile nel buio. **«Sala bianca»** (chiave `bianca`) è la sala di giorno, com'è davvero alla base: parete bianca con le modanature dei pannelli, pavimento chiaro e freddo, sezioni bianche, indaco per collegamenti ed etichette. In entrambe la macchina non cambia: postazione, targhetta, tasti e pulsantiera restano laccati e accesi; la luce calda del bar resta per il servizio. Il mondo rifiuta il nero-oro da casinò con monete e rulli e il crema-serif da hotel: niente oro, niente simboli da gioco, niente vincite sugli schermi.

Il sito è informativo per legge e per scelta: la postazione mostra la sala, l'orario e la strada, mai un invito a giocare. Il pubblico è adulto, anche anziano, quasi sempre da telefono e spesso di sera: testo grande, contrasti netti, i due tasti di contatto sopra la piega a 390px.

**Key Characteristics:**
- Un solo HTML e due stili: la stanza cambia (notte o parete bianca), la macchina no.
- Una sola postazione accesa al centro; a desktop due postazioni laterali con il logo spento e la foto della sala negli schermi.
- Profilo di luce a gradiente, 2px, solo sulla postazione accesa e sulla pulsantiera del servizio.
- Luce calda (sempre con testo scuro) per il servizio e il contatto, blu e viola per la macchina e la strada, ciano solo sugli spigoli; in «Sala bianca» l'indaco prende link, etichette e pulsanti comuni.
- Unbounded per titoli e cifre, Manrope per il testo; l'orario è la cifra più grande della prima schermata.
- Foto e video veri della sala, sempre dentro uno schermo; disegni della sala tracciati con la luce.

### Stili selezionabili

Il sito pubblico ha due stili con la stessa struttura HTML, elencati in `GP_STILI` in `site/inc/config.php`: «Luce delle postazioni» (chiave `luce`, stile predefinito in `GP_DEFAULT`) e «Sala bianca» (chiave `bianca`). I fogli si caricano in quest'ordine:
- `site/assets/style.css`: la struttura comune (accessibilità, impaginazione, avviso età, Natale, pagine di testo, colori neutri di ripiego).
- `site/assets/temi/luce.css`: il mondo intero (caratteri Unbounded e Manrope, colori, sagome, profilo di luce, postazione, pulsantiera, parete `site/assets/parete-scura.svg`).
- `site/assets/temi/bianca.css`: importa `luce.css` e ridefinisce solo la stanza: variabili di fondo, testo, accento, pavimento, parete (`site/assets/parete-chiara.svg`), disegni, e le superfici di sezioni, intestazione, piè, pannelli e avviso età. Non tocca postazione, targhetta, tasti e pulsantiera.

Il foglio `site/assets/brand.css` (Cormorant Garamond e Montserrat) resta per il pannello `/admin`, per i video in `video/` e per le firme in `firma/`; non fa parte del mondo del sito. L'anteprima di uno stile si apre dal pannello con `/?anteprima=bianca` (solo per l'amministratore collegato).

Per aggiungere un altro stile selezionabile:
1. Aggiungere una voce a `GP_STILI` in `site/inc/config.php`, con nome e descrizione; la chiave è anche il nome del foglio del tema.
2. Creare il foglio nella cartella `site/assets/temi/`, con il nome della chiave e l'estensione `.css`. Per un'altra luce della stessa sala, partire da `site/assets/temi/bianca.css`: importare `luce.css` e ridefinire solo le variabili e le superfici della stanza. Per un mondo nuovo, partire da `site/assets/temi/luce.css` (stesse classi, stesse variabili `--illu-*` per i disegni, `--parete-img` e `--parete-opacita` per la parete). `site/inc/layout.php` lo carica già da `$S['stile']`.
3. In `site/inc/layout.php` aggiungere la chiave alla mappa `$colore` (il colore di `theme-color`: oggi `#0a0a12` per `luce`, `#f7f6f3` per `bianca`). La variabile `$font` (carattere precaricato, oggi `unbounded-latin-600-normal`) è unica: va resa dipendente dallo stile solo se il nuovo stile cambia carattere. I caratteri si ospitano in `site/assets/fonts/` con la licenza OFL accanto.
4. Aggiungere l'immagine di anteprima 480×300 nella cartella `site/admin/anteprime/`, con il nome della chiave, come `site/admin/anteprime/luce.jpg` e `site/admin/anteprime/bianca.jpg`.
5. Aumentare il numero `?v=` su tutti i fogli e su `main.js` in `site/inc/layout.php`, su `brand.css` e `admin.css` in `site/admin/index.php`, e sull'`@import` di `luce.css` dentro `site/assets/temi/bianca.css` (e in ogni altro tema che lo importa).

## Colors

Una sala in cui la luce ha tre temperature: LED blu e viola per la macchina, bianco boiserie per la targhetta, luce calda del bar per il servizio. I token senza prefisso sono di «Luce delle postazioni» e valgono per la macchina in entrambi gli stili; i token con prefisso `bianca-` sono solo della stanza di «Sala bianca».

### Primary
- **Luce calda del bar** (#ffe9c2): il colore del servizio e del contatto. In entrambi gli stili: tasto «Chiamate», tasto telefono dell'intestazione, i due tasti grandi del servizio (bar alla postazione, personale). Sui tasti è una cupola: da #fffaf0 in alto alla luce calda fino a **luce calda di fondo** (#efcb8a). Solo in «Luce delle postazioni» anche pulsante primario, seconda riga dei titoli di sezione, etichette del pannello «Dove siamo», link nelle pagine di testo e avviso in evidenza (in «Sala bianca» li prende l'indaco). Il testo sopra è sempre **testo su luce calda** (#1a1206; #3d2e14 per il testo secondario dei tasti di servizio); l'hover schiarisce a **luce calda chiara** (#fff3dc).

### Secondary
- **Blu LED** (#3d6bff) e **viola LED** (#8a5cff): la luce della macchina. Il lavaggio di luce sul pavimento dell'apertura e di «Dove siamo», il bagliore sotto postazione e pulsantiera, il fondo del cappello. Il viola è la selezione del testo di sera; il blu è la selezione, la messa a fuoco e il tratto dei disegni di giorno.
- **Blu del tasto strada** (cupola #3f5ff0 → #2c4fe0 → #5a33d6): solo il tasto «Indicazioni», con testo bianco.
- **Viola di coda** (#c06bff): solo l'ultimo punto del gradiente del profilo.
- **Tasto notte** (cupola #2a2f6e → #1b1d48 → #151535) con **testo del tasto notte** (#eef0ff) e icone in tratto dei disegni (#a9bbff): i quattro tasti piccoli del servizio.

### Tertiary
- **Ciano dello spigolo** (#5fe6ff): un filo di luce. Primo punto del profilo, linea sotto l'intestazione e sopra il piè, anello interno di 1px su pannello info, riquadro feste e avviso età (20–30%), anello dei tasti piccoli (18%), messa a fuoco di sera (3px, distanza 3px).
- **Rosso del logo** (#c8102e): solo il bordo del simbolo 18+ nel piè di pagina.
- **Verde aperto** (#0d7a45, pallino #16a35f): solo lo stato «Aperto ora» sulla targhetta.

### Neutral
- **Laccato** (#0a0a12): fondo della pagina, della parte bassa dell'apertura, di «Dove siamo» e delle feste; `theme-color` di «Luce delle postazioni».
- **Notte** (#12122a): fondo della sala e della parte alta dell'apertura.
- **Pannello** (#17172e): pannello info, riquadro feste, avviso età; la pulsantiera e il corpo della postazione sono gradienti dello stesso tono (#191934 → #10101f, #1a1a34 → #0b0b16).
- **Fondo del piè** (#07070d): solo il piè di pagina.
- **Testo** (#f5f5fa) e **attenuato** (#c3c3dc): testo principale e secondario sul fondo scuro.
- **Linea** (rgba(244,242,238,.14)): divisori del pannello info e delle tabelle.
- **Boiserie** (#f4f2ee): la targhetta, in una cupola da #fff a boiserie a #e6e3ea. Sopra: **inchiostro** (#15152a) e **grigio della targa** (#4a4a66).
- **Fondo dei disegni** (#0f0f22) e **tratto dei disegni** (#a9bbff): le tavole della sala di sera, con la luce calda per le lampade.

### Sala bianca (solo la stanza)
- **Muro** (#f7f6f3): fondo della pagina, della sala e delle feste; `theme-color` di «Sala bianca». Nell'apertura sfuma dal bianco e incontra al 62% la fascia del pavimento.
- **Pavimento chiaro** (#e4e3e0 → #d9d8d5): la fascia sotto la fila di postazioni, fredda e chiara.
- **Ombra del muro** (#eceae4): il piè di pagina.
- **Bianco** (#ffffff): sezioni servizio e «Dove siamo», pannello info, riquadri feste e avviso età, fondo dei disegni.
- **Inchiostro** (#15152a) e **attenuato chiaro** (#50506a): testo; **linea chiara** rgba(21,21,42,.12) per i divisori.
- **Indaco** (#3a2fb8, hover **indaco scuro** #2a2190): seconda riga dei titoli, etichette incise, link, sottotitolo dei disegni, pulsanti primari («Apri in Google Maps», «Sì, sono maggiorenne») e avviso in evidenza, con testo bianco.
- I disegni sono tracciati in blu LED su bianco, con un bagliore leggero.

### Named Rules
**The Luce Calda Rule.** La luce calda (#ffe9c2) appartiene a ciò che è servizio o contatto: telefono, strada verso la sala, bar, personale, orari. Un elemento decorativo o di navigazione non la usa mai, e in ogni stile porta sempre il testo scuro #1a1206.

**The Filo Ciano Rule.** Il ciano (#5fe6ff) è un filo sugli spigoli: profilo, linee e anelli di 1px, messa a fuoco. Non è mai un fondo pieno né un colore di testo.

**The Macchina Accesa Rule.** In ogni stile postazione, targhetta, tasti e pulsantiera restano laccati e accesi come di sera: uno stile cambia la stanza (fondi, sezioni, pannelli, accento, parete, disegni), mai la macchina.

**The Rosso del Logo Rule.** Il rosso (#c8102e) compare solo nel simbolo 18+; non è un colore d'azione né di testo.

## Typography

**Display Font:** Unbounded (ripiego system-ui, sans-serif), pesi 400 e 600, ospitato in `site/assets/fonts/`. Largo e geometrico come le scritte illuminate delle postazioni; porta titoli, cifre, valori dei tasti ed etichette incise.
**Body Font:** Manrope (ripiego system-ui, sans-serif), pesi 400, 600 e 700, ospitato in `site/assets/fonts/`. Chiaro e grande per un pubblico anche anziano, al telefono. Caratteri e gerarchia sono gli stessi nei due stili.

### Hierarchy
- **Display orario** (Unbounded 600, clamp(2.1rem, 10vw, 2.9rem), interlinea 1.05, -0.02em, cifre tabellari e allineate, mai a capo): l'orario sulla targhetta. È la cifra più grande della prima schermata.
- **Headline** (Unbounded 600, clamp(1.8rem, 6vw, 3rem), 1.12, -0.01em, `text-wrap: balance`): titoli di sezione. La seconda parte (`.sub`) va a capo in peso 400, in luce calda di sera o indaco di giorno.
- **Valore del tasto** (Unbounded 600, 1.3rem, 1.15, -0.01em): il numero di telefono e «Indicazioni».
- **Title** (Unbounded 600, 1.1rem, 1.3; 1.05rem per i titoli delle tavole): nomi dei servizi sui tasti grandi.
- **Lead** (Manrope 600, 1.25rem, 1.5, massimo 40ch): la frase d'apertura di una sezione.
- **Titolo della targhetta** (Manrope 700, 1.05rem, 1.35, inchiostro; la parte «aperti tutti i giorni» in 600 grigio della targa): l'H1 della pagina, sopra l'orario.
- **Body** (Manrope 400, 1.125rem, 1.65): tutto il testo; misura 56–70ch.
- **Etichetta del tasto** (Manrope 600, 0.95rem, 1.25): la riga sopra il valore («Chiamate», l'indirizzo). I tasti piccoli del servizio usano Manrope 700 1rem.
- **Etichetta incisa** (Unbounded 600, 0.85rem, 1.6, +0.04em, maiuscolo): le voci del pannello «Dove siamo».

### Named Rules
**The Cifre Rule.** Orari, telefono e numeri sono sempre in Unbounded con cifre tabellari e allineate (`tabular-nums lining-nums`) e non vanno mai a capo.

**The Incisione Rule.** Il maiuscolo spaziato esiste solo come etichetta incisa nel pannello «Dove siamo». Non diventa mai un occhiello sopra un titolo.

## Layout

Contenitore `.wrap` largo fino a 1160px con margine laterale di 16px. Le sezioni respirano con clamp(60px, 9vw, 112px) in verticale; il riquadro delle feste con clamp(56px, 8vw, 96px).

**Apertura.** Sotto i 980px una sola postazione accesa a tutta larghezza (massimo 460px), centrata; le due laterali sono nascoste, e sulla pagina iniziale l'orario dell'intestazione si nasconde perché è già sulla targhetta. Dai 980px una fila a tre colonne (1fr, minmax(0, 460px), 1fr) allineate in basso, distanza 34px; le laterali (massimo 300px, schermo 3:4, cappello di 72px con il logo spento al 35%, due tasti spenti di 46px) si appoggiano alla centrale. Di sera sono in penombra (opacità .5, saturazione .7); di giorno restano piene e solo la foto nello schermo si spegne (luminosità .55, saturazione .6). Dai 1200px la centrale arriva a 500px e le laterali a 320px. Dietro la fila, solo da 980px, la parete a pannelli è un disegno in ripetizione orizzontale largo 600px (opacità .06 di sera, .09 di giorno) che sfuma verso il basso; sotto, il pavimento di luce.

**Postazione.** Dall'alto: cappello (96px), schermo 16:11 con il video, targhetta, tasti a una colonna con distanza di 10px. Margini interni 10–12px tra le parti.

**Servizio.** Una pulsantiera (interno 18px, 12px sotto i 640px): due tasti grandi in luce calda affiancati con distanza 14px (uno per riga sotto i 640px), poi quattro tasti piccoli in fila con distanza 10px (due colonne sotto i 900px, una sotto i 420px).

**Sala.** Griglia di schermi a 3 colonne, distanza 16px; il primo occupa 2×2. Sotto i 760px 2 colonne, distanza 10px, primo e ultimo a tutta riga. Poi tre tavole disegnate in fila (una colonna sotto i 760px).

**Dove siamo.** Due colonne (pannello info e disegno dell'ingresso), una sotto gli 860px; le righe del pannello passano da etichetta di 120px a etichetta sopra il valore.

**Intestazione.** Fissa in alto; i link di sezione spariscono sotto i 980px, il tasto telefono diventa un cerchio di 48px sotto i 520px.

Punti di passaggio osservati: 340, 420, 520, 640, 760, 860, 900, 980, 1200px.

## Elevation & Depth

La profondità è luce: superfici che si staccano per bagliore colorato, cupole di luce dentro i tasti e il profilo luminoso. Le ombre nere servono a far sparire la base delle macchine nel buio; in «Sala bianca» un'ombra morbida di inchiostro stacca i pannelli bianchi dal muro.

### Shadow Vocabulary
- **Bagliore della postazione** (`inset 0 1px 0 rgba(255,255,255,.12), 0 40px 60px -30px rgba(61,107,255,.55), 0 20px 40px -20px rgba(0,0,0,.9)`; di giorno `inset 0 1px 0 rgba(255,255,255,.12), 0 30px 50px -28px rgba(61,107,255,.5), 0 22px 40px -22px rgba(21,21,42,.55)`): il corpo della postazione.
- **Bagliore della pulsantiera** (`inset 0 1px 0 rgba(255,255,255,.1), 0 30px 50px -30px rgba(61,107,255,.5)`).
- **Cappello acceso** (`inset 0 0 0 1px rgba(95,230,255,.35), inset 0 -2px 0 rgba(95,230,255,.6)`): il filo ciano dentro il cappello; il logo ha `drop-shadow(0 2px 10px rgba(138,92,255,.6))`.
- **Vetro dello schermo** (`inset 0 0 0 2px #000, 0 0 0 1px rgba(255,255,255,.1)`) con un riflesso diagonale bianco al 7%.
- **Cupola del tasto**: luce dall'alto (`inset 0 1px 0`, bianco all'80% sui tasti caldi, 45% su Indicazioni, 14% sui tasti piccoli), ombra interna in basso (`inset 0 -10px 18px -10px`, bruno rgba(150,100,30,.4) o indaco rgba(10,0,60,.55)) e bagliore del colore del tasto (`0 12px 24px -10px rgba(255,214,150,.75)` per Chiamate, `0 12px 24px -10px rgba(90,70,240,.85)` per Indicazioni, `0 14px 26px -14px rgba(255,214,150,.6)` per i tasti di servizio).
- **Targhetta** (`inset 0 1px 0 #fff, 0 10px 26px -10px rgba(244,242,238,.4)`).
- **Cornice dello schermo foto** (bordo pieno di 6px #08080f, #15152a di giorno, più `0 0 0 1px rgba(255,255,255,.12), 0 16px 30px -18px rgba(0,0,0,.8)`).
- **Filo dei pannelli** (`inset 0 0 0 1px rgba(95,230,255,.2)`, .3 sull'avviso età; di giorno `inset 0 0 0 1px rgba(61,107,255,.3), 0 12px 26px -18px rgba(21,21,42,.35)`): pannello info, riquadro feste, avviso età.
- **Ombra morbida della sala bianca** (`0 12px 26px -18px rgba(21,21,42,.35)`): tavole disegnate e disegno dell'ingresso su fondo bianco.
- **Linea di luce dell'intestazione** (`0 1px 0 rgba(95,230,255,.25), 0 2px 0 rgba(138,92,255,.25)`, dopo 24px di scorrimento `0 1px 0 rgba(95,230,255,.35), 0 12px 30px -14px rgba(0,0,0,.9)`; di giorno `0 1px 0 rgba(61,107,255,.35), 0 2px 0 rgba(138,92,255,.2)` e `0 1px 0 rgba(61,107,255,.35), 0 12px 28px -16px rgba(21,21,42,.35)`).
- **Tasto telefono** (`0 0 0 3px rgba(255,233,194,.18), 0 6px 18px -6px rgba(255,214,150,.6)`; di giorno `0 0 0 1px #e8cf9f, 0 6px 16px -8px rgba(160,110,40,.6)`).
- **Disegni con la luce** (`drop-shadow(0 0 3px rgba(110,140,255,.85))` sul tratto di sera, `drop-shadow(0 0 2px rgba(61,107,255,.45))` di giorno).

### Named Rules
**The Profilo Rule.** Il profilo luminoso è un bordo di 2px con il gradiente a 170° ciano → blu → viola → viola di coda, disegnato con la maschera su `::before` e con lo stesso raggio della superficie. Si accende solo su due macchine: la postazione accesa e la pulsantiera del servizio. Pannelli e schermi hanno al massimo un filo di 1px; testo, pulsanti e foto mai.

**The Cupola Rule.** Un tasto è luce che viene da dentro: gradiente radiale chiaro in alto, filo bianco interno in cima, ombra interna in basso, bagliore del suo colore sotto. Nessun tasto ha un'ombra piena spostata; alla pressione si abbassa la luminosità (`brightness(.88)`), all'hover sale (`brightness(1.08)`).

## Shapes

Due famiglie di forma. La **sagoma** della macchina: la postazione ha un arco ellittico in alto (130px/86px) e angoli di 28px in basso; il cappello ripete l'arco (118px/78px) e chiude a 14px. Le **superfici** sono rettangoli morbidi: targhetta, pulsanti e tasti piccoli 14px, tasti della postazione e schermo del video 16px, schermi delle foto, tasti grandi del servizio e tavole 18px, pannello info e disegno dell'ingresso 20px, riquadri feste e avviso età 24px, pulsantiera 26px. Pillole (999px) per il tasto telefono e le didascalie; cerchi per le icone dei tasti grandi (52px) e il simbolo 18+ (46px, bordo rosso di 5px). La parete a pannelli ripete gli stessi rettangoli con angoli di 14px e 10px.

**The Sagoma Rule.** L'arco ellittico in alto appartiene solo alla postazione e al suo cappello; nessun'altra superficie lo imita.

## Components

### Postazione (componente firma)
*La macchina della sala, accesa, che mostra la sala invece del gioco.* Corpo in gradiente verticale #1a1a34 → #101022 → #0b0b16, raggio della sagoma, interno 12px 12px 16px, bagliore della postazione, profilo luminoso. Il cappello (#0d0d20 con alba viola-blu dal basso) porta il logo chiaro alto 68px e, se il movimento è consentito, si accende all'apertura con l'animazione `accensione` (1.6s, cubic-bezier(.2,.7,.2,1): sfarfallio poi luce piena). Lo schermo 16:11 contiene il video della sala (webm e mp4, immagine di attesa, inquadratura alta al 18%); con «riduci movimento» o risparmio dati il video resta fermo sull'immagine. A Natale la neve cade dentro lo schermo. Le postazioni laterali sono decorative (`aria-hidden`): logo spento, foto vera, due tasti spenti (#1c1c34 → #121224).

### Targhetta dell'orario
*Una placca di boiserie sotto lo schermo.* Uguale nei due stili. Cupola #fff → boiserie → #e6e3ea, raggio 14px, interno 14px 16px 12px, testo centrato. Contiene il titolo della pagina (H1 «Sala VLT & Slot a Calcinaia, aperti tutti i giorni»), l'orario in display e lo stato calcolato sull'ora di Roma: «Aperto ora · chiude alle …» in verde con pallino, oppure «Chiuso ora · apre alle …» in grigio della targa (Manrope 700 1rem). Lo stato si nasconde quando c'è un avviso attivo o quando i giorni non sono «Tutti i giorni».

### Tasti della postazione
*Tasti fisici illuminati da dentro.* Griglia icona (28px) + etichetta + valore, altezza minima 66px, interno 10px 18px, raggio 16px, cupola del tasto. **Chiamate**: luce calda, testo su luce calda. **Indicazioni**: blu del tasto strada, testo bianco, apre Google Maps. Transizione .15s su `filter` e `transform`.

### Pulsantiera del servizio
*Una seconda pulsantiera, con i servizi al posto dei giochi.* Fondo #191934 → #10101f in entrambi gli stili, raggio 26px, interno 18px, profilo luminoso, bagliore della pulsantiera. **Tasti grandi** (servizi alla persona: bar alla postazione, personale sempre presente): cupola di luce calda, raggio 18px, interno 20px 22px 22px, icona in un cerchio di 52px con anello bruno al 25%, titolo in title, testo #3d2e14 1.05rem. **Tasti piccoli** (aria condizionata, non fumatori, parcheggio, orario continuato): cupola notte, raggio 14px, altezza minima 60px, interno 10px 16px, icona 26px in tratto dei disegni, Manrope 700 1rem #eef0ff, anello ciano al 18%. I tasti del servizio non sono link.

### Schermi delle foto
*Ogni foto della sala sta dentro uno schermo.* Fondo nero, raggio 18px, 3:2, cornice dello schermo foto. Didascalia in pillola in basso a sinistra, Manrope 600 0.95rem: laccato all'82% con testo bianco di sera, bianco al 92% con inchiostro di giorno.

### Tavole disegnate
*La sala tracciata con la luce.* SVG in linea da `site/assets/illustrazioni/` (bar, salotto, sala VLT, ingresso) con le classi `t` (tratto 1.6), `tf` (tratto fine 1, opacità .6), `luce`, `oro`, `rosso`, `bianco`, `foglia`, `punto`; i colori arrivano dal tema tramite `--illu-fondo`, `--illu-tratto`, `--illu-luce`, `--illu-rosso`, `--illu-blu`, `--illu-oro`, `--illu-bianco`. Di sera: fondo #0f0f22, tratto #a9bbff con bagliore, lampade in luce calda. Di giorno: fondo bianco, tratto blu LED con bagliore leggero, lampade in luce calda, oro #b8935a, ombra morbida. Raggio 18px (20px per l'ingresso).

### Pulsanti
*Interruttori puliti.* Altezza minima 52px (60px per «Apri in Google Maps»), interno .85em 1.6em, Manrope 700 1rem, raggio 14px, icona 22px. **Primario**: il colore `--accent` dello stile; luce calda con testo #1a1206 e hover luce calda chiara di sera, indaco con testo bianco e hover indaco scuro di giorno. **Contorno**: bordo 2px del colore del testo, trasparente. Messa a fuoco: anello di 3px a 3px di distanza, ciano di sera, blu LED di giorno.

### Intestazione
*La cornice della sala.* Laccato al 94% con logo chiaro di sera, bianco al 96% con logo scuro di giorno; fissa, logo alto 48px (40px su telefono), link Manrope 600 che in hover passano alla luce calda o all'indaco, orario in Unbounded 600 1rem con i giorni sopra (luce calda o indaco), tasto telefono a pillola in luce calda alto 48px.

### Pannello «Dove siamo»
*Una scheda della sala.* Pannello di sera, bianco di giorno; raggio 20px, interno 8px 24px, filo dei pannelli. Righe separate dalla linea; etichette incise in luce calda (indaco di giorno); orario in Unbounded 600 1.7rem. Sotto, il pulsante primario «Apri in Google Maps».

### Feste
*Attivo dal pannello.* Riquadro pannello (bianco di giorno), raggio 24px, filo dei pannelli, titolo e auguri; un filo di luci con lampadine che scintillano (2s) appoggiato sul bordo alto. Luci e neve si fermano con «riduci movimento».

### Avviso età
*La prima cosa che il sito chiede.* Velo rgba(5,5,12,.9) di sera, inchiostro al 75% di giorno; riquadro pannello o bianco largo 460px, raggio 24px, filo dei pannelli, logo chiaro o scuro secondo il fondo, titolo Unbounded 600 1.6rem, pulsante primario «Sì, sono maggiorenne» e contorno «No, esco». La risposta è ricordata 30 giorni.

### Piè di pagina
*I dati legali in chiaro.* Di sera fondo del piè con filo ciano in alto, testo #c9c9dd e link bianchi; di giorno ombra del muro con filo blu, testo attenuato chiaro e link in inchiostro. Blocco obbligatorio sempre presente: simbolo 18+ con il divieto ai minori e il messaggio sul gioco responsabile, Telefono Verde ISS 800 558 822, rimando ad ADM, dati del concessionario, della licenza e RIES quando presenti, dati societari, privacy e cookie.

## Do's and Don'ts

### Do:
- **Do** mettere nella prima schermata a 390px la postazione accesa con orario, stato e i due tasti «Chiamate» e «Indicazioni» sopra la piega.
- **Do** mostrare dentro gli schermi solo la sala vera: il video in loop, le foto, i disegni ricavati dal video.
- **Do** usare la luce calda (#ffe9c2) con il testo #1a1206 per ogni azione di contatto o servizio, in entrambi gli stili.
- **Do** lasciare postazione, targhetta, tasti e pulsantiera laccati e accesi anche in uno stile chiaro; uno stile nuovo ridefinisce la stanza, non la macchina.
- **Do** disegnare il profilo luminoso con il gradiente a 170° e la maschera su `::before`, 2px, raggio ereditato.
- **Do** scrivere orari e numeri in Unbounded con cifre tabellari, senza andare a capo.
- **Do** fermare video, accensione, neve e luci quando il visitatore chiede meno movimento o risparmio dati.
- **Do** tenere il blocco legale completo nel piè di pagina di ogni pagina.
- **Do** colorare i disegni e la parete solo tramite le variabili del tema (`--illu-*`, `--parete-img`, `--parete-opacita`).

### Don't:
- **Don't** usare il nero-oro da casinò, monete, rulli, fiches, simboli da gioco, importi o vincite, né sugli schermi né altrove.
- **Don't** usare il crema-serif da hotel: Cormorant Garamond e Montserrat di `site/assets/brand.css` restano al pannello, ai video e alle firme.
- **Don't** usare il ciano come fondo o come colore di testo.
- **Don't** accendere il profilo luminoso su superfici che non sono la postazione accesa o la pulsantiera.
- **Don't** dare ai tasti un'ombra piena spostata: la profondità del tasto è la cupola di luce.
- **Don't** mettere testo bianco sulla luce calda, nemmeno in «Sala bianca».
- **Don't** usare il rosso del logo (#c8102e) per azioni, titoli o testo; in «Sala bianca» l'accento delle azioni comuni è l'indaco (#3a2fb8).
- **Don't** mettere un occhiello in maiuscolo spaziato sopra i titoli.
- **Don't** dare l'arco della sagoma a superfici che non sono la postazione.
- **Don't** caricare caratteri, script o immagini da server esterni.

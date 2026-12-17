---
name: Games Palace
description: "Sito informativo della sala VLT & Slot di Calcinaia: una postazione della sala accesa, in due stili selezionabili, «Luce delle postazioni» (sera) e «Sala bianca» (giorno), nei colori della sala: bianco, rosso, oro e nero."
colors:
  nero: "#0b0a0a"
  nero-caldo: "#141111"
  pannello: "#1b1817"
  corpo-macchina: "#1d1a19"
  nero-piede: "#070606"
  bianco: "#f8f6f2"
  bianco-puro: "#ffffff"
  attenuato: "#cfc7bb"
  linea: "rgba(248,246,242,.14)"
  oro: "#c9a24a"
  oro-chiaro: "#ecd593"
  oro-hover: "#f6e6b4"
  oro-cupola: "#fbf1cf"
  oro-fondo-cupola: "#d4b05a"
  oro-scuro: "#94702a"
  testo-su-oro: "#1a1206"
  testo-servizio: "#3d2e14"
  rosso: "#b3122e"
  rosso-scuro: "#7d0a1f"
  rosso-logo: "#c8102e"
  inchiostro: "#1a1614"
  grigio-targa: "#5a524b"
  tratto-disegni: "#e3c77e"
  bianca-muro: "#f8f6f2"
  bianca-muro-ombra: "#eeeae3"
  bianca-pavimento: "#e7e3dc"
  bianca-pavimento-fondo: "#ddd8cf"
  bianca-linea: "rgba(26,22,20,.12)"
  bianca-tratto: "#2a2420"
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
    backgroundColor: "{colors.oro-chiaro}"
    textColor: "{colors.testo-su-oro}"
    typography: "{typography.tasto-valore}"
    rounded: "{rounded.tasto}"
    padding: "10px 18px"
    height: "66px"
  tasto-indicazioni:
    backgroundColor: "{colors.rosso}"
    textColor: "{colors.bianco-puro}"
    typography: "{typography.tasto-valore}"
    rounded: "{rounded.tasto}"
    padding: "10px 18px"
    height: "66px"
  targa:
    backgroundColor: "{colors.bianco}"
    textColor: "{colors.inchiostro}"
    typography: "{typography.display-orario}"
    rounded: "{rounded.targa}"
    padding: "14px 16px 12px"
  pulsantiera:
    backgroundColor: "{colors.corpo-macchina}"
    rounded: "{rounded.pulsantiera}"
    padding: "18px"
  tasto-servizio:
    backgroundColor: "{colors.oro-chiaro}"
    textColor: "{colors.testo-su-oro}"
    typography: "{typography.title}"
    rounded: "{rounded.schermo}"
    padding: "20px 22px 22px"
  tasto-piccolo:
    backgroundColor: "{colors.pannello}"
    textColor: "{colors.bianco}"
    rounded: "{rounded.targa}"
    padding: "10px 16px"
    height: "60px"
  button-primary:
    backgroundColor: "{colors.oro-chiaro}"
    textColor: "{colors.testo-su-oro}"
    rounded: "{rounded.targa}"
    padding: "0.85em 1.6em"
    height: "52px"
  button-primary-hover:
    backgroundColor: "{colors.oro-hover}"
  button-primary-bianca:
    backgroundColor: "{colors.rosso}"
    textColor: "{colors.bianco-puro}"
    rounded: "{rounded.targa}"
    padding: "0.85em 1.6em"
    height: "52px"
  button-primary-bianca-hover:
    backgroundColor: "{colors.rosso-scuro}"
  nav-telefono:
    backgroundColor: "{colors.oro-chiaro}"
    textColor: "{colors.testo-su-oro}"
    rounded: "{rounded.pillola}"
    padding: "0 16px"
    height: "48px"
  pannello-info:
    backgroundColor: "{colors.pannello}"
    textColor: "{colors.bianco}"
    rounded: "{rounded.pannello}"
    padding: "8px 24px"
  pannello-info-bianca:
    backgroundColor: "{colors.bianco-puro}"
    textColor: "{colors.inchiostro}"
    rounded: "{rounded.pannello}"
    padding: "8px 24px"
  didascalia-schermo:
    backgroundColor: "{colors.nero}"
    textColor: "{colors.bianco-puro}"
    rounded: "{rounded.pillola}"
    padding: "6px 14px"
---

# Design System: Games Palace

## Overview

**Creative North Star: "La postazione accesa"**

Il sito è una postazione della sala, accesa. Chi lo apre riconosce subito una sala slot dalla sagoma: il cappello ad arco che si accende di rosso dietro il logo, lo schermo arrotondato, la targhetta bianca, i tasti illuminati, il profilo dorato che corre sullo spigolo. Ma sullo schermo non c'è un gioco: c'è la sala stessa che si muove (il video in loop), sotto la targhetta con l'orario e se la sala è aperta adesso, e sui tasti «Chiamate» e «Indicazioni». Il resto della pagina continua la stessa sala: il servizio come una seconda pulsantiera, le foto dentro schermi incorniciati di nero, la sala ridisegnata in oro, il pannello «Dove siamo».

I colori sono quelli della sala, confermati dal titolare: bianco, rosso, oro e nero. La stessa postazione vive in due luci, scelte dal pannello. **«Luce delle postazioni»** (chiave `luce`) è la sala di sera: nero caldo come fondo, profili e fili d'oro, il rosso del tappeto che sale dal pavimento ai lati della fila e accende il cappello, la parete a pannelli appena visibile nel buio. **«Sala bianca»** (chiave `bianca`) è la sala di giorno, com'è davvero alla base: parete bianca con le modanature dei pannelli, pavimento chiaro e caldo, sezioni bianche, rosso per collegamenti ed etichette, filetti d'oro sui bordi. In entrambe la macchina non cambia: postazione, targhetta, tasti e pulsantiera restano neri e accesi; l'oro chiaro resta per il contatto e il servizio, il rosso per la strada. Il mondo rifiuta l'immaginario da casinò (monete, rulli, fiches, lustrini, vincite) e il crema-serif da hotel: l'oro è un filo e una luce, mai un tesoro.

Il sito è informativo per legge e per scelta: la postazione mostra la sala, l'orario e la strada, mai un invito a giocare. Il pubblico è adulto, anche anziano, quasi sempre da telefono e spesso di sera: testo grande, contrasti netti, i due tasti di contatto sopra la piega a 390px.

**Key Characteristics:**
- Un solo HTML e due stili: la stanza cambia (nero caldo o parete bianca), la macchina no.
- Quattro colori e nessun altro: bianco, rosso, oro, nero. Niente blu, viola, ciano o indaco.
- Una sola postazione accesa al centro; a desktop due postazioni laterali con il logo spento e la foto della sala negli schermi.
- Profilo d'oro a gradiente, 2px, solo sulla postazione accesa e sulla pulsantiera del servizio.
- Oro chiaro (sempre con testo scuro) per il contatto e il servizio, rosso con testo bianco per la strada; in «Sala bianca» il rosso prende link, etichette e pulsanti comuni.
- Unbounded per titoli e cifre, Manrope per il testo; l'orario è la cifra più grande della prima schermata.
- Foto e video veri della sala, sempre dentro uno schermo; disegni della sala tracciati in oro di sera, in inchiostro con oro e rosso di giorno.

### Stili selezionabili

Il sito pubblico ha due stili con la stessa struttura HTML, elencati in `GP_STILI` in `site/inc/config.php`: «Luce delle postazioni» (chiave `luce`, stile predefinito in `GP_DEFAULT`) e «Sala bianca» (chiave `bianca`). I fogli si caricano in quest'ordine:
- `site/assets/style.css`: la struttura comune (accessibilità, impaginazione, avviso età, Natale, pagine di testo, colori neutri di ripiego).
- `site/assets/temi/luce.css`: il mondo intero (caratteri Unbounded e Manrope, colori, sagome, profilo d'oro, postazione, pulsantiera, parete `site/assets/parete-scura.svg`).
- `site/assets/temi/bianca.css`: importa `luce.css?v=8` e ridefinisce solo la stanza: variabili di fondo, testo, accento, pavimento, parete (`site/assets/parete-chiara.svg`), disegni, e le superfici di sezioni, intestazione, piè, pannelli e avviso età. Non tocca postazione, targhetta, tasti e pulsantiera.

Il foglio `site/assets/brand.css` (Cormorant Garamond e Montserrat) non è caricato dalle pagine pubbliche: resta solo per il pannello `/admin` (con `site/admin/admin.css`), per i video in `video/` e per le firme in `firma/`. L'anteprima di uno stile si apre dal pannello con `/?anteprima=bianca` (solo per l'amministratore collegato).

Per aggiungere un altro stile selezionabile:
1. Aggiungere una voce a `GP_STILI` in `site/inc/config.php`, con nome e descrizione; la chiave è anche il nome del foglio del tema.
2. Creare il foglio nella cartella `site/assets/temi/`, con il nome della chiave e l'estensione `.css`. Per un'altra luce della stessa sala, partire da `site/assets/temi/bianca.css`: importare `luce.css` con lo stesso `?v=` e ridefinire solo le variabili e le superfici della stanza. Per un mondo nuovo, partire da `site/assets/temi/luce.css` (stesse classi, stesse variabili `--illu-*` per i disegni, `--parete-img` e `--parete-opacita` per la parete). In ogni caso restano i quattro colori della sala. `site/inc/layout.php` lo carica già da `$S['stile']`.
3. In `site/inc/layout.php` aggiungere la chiave alla mappa `$colore`, il colore di `theme-color`: va dato il fondo della pagina dello stile (`--bg`: nero #0b0a0a per `luce`, muro #f8f6f2 per `bianca`). La variabile `$font` (carattere precaricato, oggi `unbounded-latin-600-normal`) è unica: va resa dipendente dallo stile solo se il nuovo stile cambia carattere. I caratteri si ospitano in `site/assets/fonts/` con la licenza OFL accanto.
4. Aggiungere l'immagine di anteprima 480×300 nella cartella `site/admin/anteprime/`, con il nome della chiave, come `site/admin/anteprime/luce.jpg` e `site/admin/anteprime/bianca.jpg`.
5. Aumentare il numero `?v=` (oggi 8) ovunque compare: su `style.css`, sul foglio del tema e su `main.js` in `site/inc/layout.php`; su `brand.css` e `admin.css` in `site/admin/index.php`; sull'`@import` di `luce.css` dentro `site/assets/temi/bianca.css` (e in ogni altro tema che lo importa).

## Colors

I colori della sala e nessun altro: nero laccato per la macchina e la notte, oro per i profili e la luce del contatto, rosso del tappeto per la strada e il pavimento, bianco boiserie per la targhetta e per la sala di giorno. I token senza prefisso sono di «Luce delle postazioni» e valgono per la macchina in entrambi gli stili; i token con prefisso `bianca-` sono solo della stanza di «Sala bianca».

### Primary
- **Oro chiaro** (#ecd593): la luce del contatto e del servizio. In entrambi gli stili: tasto «Chiamate», tasto telefono dell'intestazione, i due tasti grandi del servizio (bar alla postazione, personale). Sui tasti è una cupola da **oro di cupola** (#fbf1cf) in alto all'oro chiaro fino a **oro di fondo cupola** (#d4b05a; il tasto telefono chiude sull'oro pieno). Solo in «Luce delle postazioni» è anche l'accento (`--accent`, `--caldo`): pulsante primario (hover **oro hover** #f6e6b4), seconda riga dei titoli di sezione, link dell'intestazione in hover, giorni sopra l'orario, etichette del pannello «Dove siamo», sottotitolo dei disegni, link nelle pagine di testo, avviso in evidenza, icone dei tasti piccoli, messa a fuoco. Come riempimento porta sempre **testo su oro** (#1a1206; #3d2e14 **testo di servizio** per il testo secondario dei tasti grandi).
- **Oro** (#c9a24a) e **oro scuro** (#94702a): l'oro dei fili. Il profilo, le linee sotto l'intestazione e sopra il piè, gli anelli di 1px su cappello, targhetta, tasti piccoli, pannelli, tavole e avviso età, il bagliore sotto postazione e pulsantiera, il lavaggio di luce al centro del pavimento, l'anello dello stato «Aperto ora».

### Secondary
- **Rosso** (#b3122e) e **rosso scuro** (#7d0a1f): il rosso del tappeto. Di sera: tasto «Indicazioni» (cupola #c8142f → rosso → rosso scuro, testo bianco, anello interno d'oro chiaro), l'alba rossa dentro il cappello, le due macchie di pavimento ai lati della fila, il pallino dello stato aperto (testo in rosso scuro sulla targhetta), la selezione del testo e il pulsante «Sì, sono maggiorenne». In «Sala bianca» è l'accento: seconda riga dei titoli, etichette incise, link, sottotitolo dei disegni, giorni sopra l'orario, hover dei link dell'intestazione, pulsanti primari («Apri in Google Maps», «Sì, sono maggiorenne»), avviso in evidenza, messa a fuoco; hover in rosso scuro.
- **Rosso del logo** (#c8102e): il bordo del simbolo 18+ nel piè e le macchie rosse delle tavole di sera.

### Neutral
- **Nero** (#0b0a0a): fondo della pagina, della parte bassa dell'apertura, di «Dove siamo» e delle feste; base del corpo della postazione.
- **Nero caldo** (#141111): parte alta dell'apertura, fondo della sala, coda del servizio, fondo delle tavole di sera.
- **Pannello** (#1b1817): pannello info, riquadro feste, avviso età, cuore dei tasti piccoli.
- **Corpo della macchina** (#1d1a19): cima del gradiente di postazione (#1d1a19 → #121010 → #0b0a0a) e pulsantiera (#1d1a19 → #121010).
- **Nero del piè** (#070606): il piè di pagina e la cornice degli schermi foto di sera.
- **Bianco** (#f8f6f2) e **attenuato** (#cfc7bb): testo principale e secondario sul nero; **linea** (rgba(248,246,242,.14)) per i divisori. Il bianco è anche la targhetta, in una cupola da #fff a bianco a #ebe6dc, con sopra **inchiostro** (#1a1614) e **grigio della targa** (#5a524b).
- **Tratto dei disegni** (#e3c77e): le tavole della sala di sera, con lampade #fff6dc.

### Sala bianca (solo la stanza)
- **Muro** (#f8f6f2): fondo della pagina, della sala e delle feste. Nell'apertura sfuma dal bianco puro e incontra al 62% la fascia del pavimento.
- **Pavimento chiaro** (#e7e3dc → **fondo del pavimento** #ddd8cf): la fascia sotto la fila di postazioni, con un lavaggio d'oro al centro (14%).
- **Ombra del muro** (#eeeae3): il piè di pagina.
- **Bianco puro** (#ffffff): sezioni servizio e «Dove siamo», pannello info, riquadri feste e avviso età, intestazione al 96%, fondo dei disegni.
- **Inchiostro** (#1a1614) e **grigio della targa** (#5a524b) come testo e testo attenuato; **linea chiara** rgba(26,22,20,.12) per i divisori; l'inchiostro è anche la cornice degli schermi foto.
- I disegni sono tracciati in **tratto chiaro** (#2a2420) senza bagliore, con oro pieno, rosso #b3122e e lampade #fbf1cf.

### Named Rules
**The Quattro Colori Rule.** Il sito usa solo i colori della sala: bianco, rosso, oro e nero, con i loro toni caldi. Nessun blu, viola, ciano o indaco, né come colore né come bagliore o ombra; i neri e i grigi tendono al caldo, mai al freddo.

**The Oro Chiaro Rule.** L'oro chiaro (#ecd593) pieno appartiene a ciò che è contatto o servizio: telefono, bar, personale, il pulsante comune di sera. Come riempimento porta sempre il testo scuro #1a1206, in ogni stile.

**The Filo d'Oro Rule.** L'oro (#c9a24a) è un filo sugli spigoli: profilo, linee e anelli di 1px, bagliore sotto le macchine. Non è mai un fondo pieno di una superficie né un colore di testo.

**The Rosso del Tappeto Rule.** Il rosso (#b3122e) è riempimento con testo bianco, oppure testo su fondo chiaro; sul nero non è mai colore di testo. Di sera tiene la strada (Indicazioni), il cappello e il pavimento; di giorno è l'accento.

**The Macchina Accesa Rule.** In ogni stile postazione, targhetta, tasti e pulsantiera restano neri e accesi come di sera: uno stile cambia la stanza (fondi, sezioni, pannelli, accento, parete, disegni), mai la macchina.

## Typography

**Display Font:** Unbounded (ripiego system-ui, sans-serif), pesi 400 e 600, ospitato in `site/assets/fonts/`. Largo e geometrico come le scritte illuminate delle postazioni; porta titoli, cifre, valori dei tasti ed etichette incise.
**Body Font:** Manrope (ripiego system-ui, sans-serif), pesi 400, 600 e 700, ospitato in `site/assets/fonts/`. Chiaro e grande per un pubblico anche anziano, al telefono. Caratteri e gerarchia sono gli stessi nei due stili.

### Hierarchy
- **Display orario** (Unbounded 600, clamp(2.1rem, 10vw, 2.9rem), interlinea 1.05, -0.02em, cifre tabellari e allineate, mai a capo): l'orario sulla targhetta. È la cifra più grande della prima schermata.
- **Headline** (Unbounded 600, clamp(1.8rem, 6vw, 3rem), 1.12, -0.01em, `text-wrap: balance`): titoli di sezione. La seconda parte (`.sub`) va a capo in peso 400, in oro chiaro di sera o in rosso di giorno.
- **Valore del tasto** (Unbounded 600, 1.3rem, 1.15, -0.01em): il numero di telefono e «Indicazioni».
- **Title** (Unbounded 600, 1.1rem, 1.3; 1.05rem per i titoli delle tavole; 1.3rem per il sottotitolo dei disegni): nomi dei servizi sui tasti grandi.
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

**Apertura.** Sotto i 980px una sola postazione accesa a tutta larghezza (massimo 460px), centrata; le due laterali sono nascoste, e sulla pagina iniziale l'orario dell'intestazione si nasconde perché è già sulla targhetta. Dai 980px una fila a tre colonne (1fr, minmax(0, 460px), 1fr) allineate in basso, distanza 34px; le laterali (massimo 300px, schermo 3:4, cappello di 72px con il logo spento al 35%, due tasti spenti di 46px) si appoggiano alla centrale. Di sera sono in penombra (opacità .5, saturazione .7); di giorno restano piene e solo la foto nello schermo si spegne (luminosità .55, saturazione .6). Dai 1200px la centrale arriva a 500px e le laterali a 320px. Dietro la fila, solo da 980px, la parete a pannelli è un disegno in ripetizione orizzontale largo 600px (opacità .06 di sera, .09 di giorno) che sfuma verso il basso; sotto, il pavimento.

**Postazione.** Dall'alto: cappello (96px), schermo 16:11 con il video, targhetta, tasti a una colonna con distanza di 10px. Margini interni 10–12px tra le parti.

**Servizio.** Una pulsantiera (interno 18px, 12px sotto i 640px): due tasti grandi in oro chiaro affiancati con distanza 14px (uno per riga sotto i 640px), poi quattro tasti piccoli in fila con distanza 10px (due colonne sotto i 900px, una sotto i 420px).

**Sala.** Griglia di schermi a 3 colonne, distanza 16px; il primo occupa 2×2. Sotto i 760px 2 colonne, distanza 10px, primo e ultimo a tutta riga. Poi tre tavole disegnate in fila (una colonna sotto i 760px).

**Dove siamo.** Due colonne (pannello info e disegno dell'ingresso), una sotto gli 860px; le righe del pannello passano da etichetta di 120px a etichetta sopra il valore.

**Intestazione.** Fissa in alto; i link di sezione spariscono sotto i 980px, il tasto telefono diventa un cerchio di 48px sotto i 520px.

Punti di passaggio osservati: 340, 420, 520, 640, 760, 860, 900, 980, 1200px.

## Elevation & Depth

La profondità è luce: superfici che si staccano per un bagliore d'oro, cupole di luce dentro i tasti e il profilo dorato. Le ombre nere fanno sparire la base delle macchine nel buio; in «Sala bianca» un'ombra morbida d'inchiostro caldo stacca i pannelli bianchi dal muro.

### Shadow Vocabulary
- **Bagliore della postazione** (`inset 0 1px 0 rgba(255,255,255,.12), 0 40px 60px -30px rgba(201,162,74,.4), 0 20px 40px -20px rgba(0,0,0,.9)`; di giorno `inset 0 1px 0 rgba(255,255,255,.12), 0 30px 50px -28px rgba(201,162,74,.5), 0 22px 40px -22px rgba(26,22,20,.5)`): il corpo della postazione.
- **Bagliore della pulsantiera** (`inset 0 1px 0 rgba(255,255,255,.1), 0 30px 50px -30px rgba(201,162,74,.35)`).
- **Cappello acceso** (`inset 0 0 0 1px rgba(201,162,74,.45), inset 0 -2px 0 rgba(236,213,147,.7)`) sopra un'alba rossa dal basso (`radial-gradient(ellipse 80% 90% at 50% 110%, rgba(179,18,46,.8), rgba(125,10,31,.35) 55%, transparent 78%)` su #120d0d); il logo ha `drop-shadow(0 2px 10px rgba(0,0,0,.6))`.
- **Vetro dello schermo** (`inset 0 0 0 2px #000, 0 0 0 1px rgba(255,255,255,.1)`) con un riflesso diagonale bianco al 7%.
- **Cupola del tasto**: luce dall'alto (`inset 0 1px 0`, bianco all'80% sui tasti d'oro, 35% su Indicazioni, 12% sui tasti piccoli), ombra interna in basso (`inset 0 -10px 18px -10px`, bruno rgba(120,85,20,.5) sui tasti d'oro, rgba(40,0,8,.6) su Indicazioni) e bagliore del colore del tasto (`0 12px 24px -10px rgba(201,162,74,.7)` per Chiamate, `0 12px 24px -10px rgba(179,18,46,.75)` per Indicazioni con anello `inset 0 0 0 1px rgba(236,213,147,.35)`, `0 14px 26px -14px rgba(201,162,74,.55)` con `inset 0 -12px 20px -12px` per i tasti di servizio, anello `inset 0 0 0 1px rgba(201,162,74,.4)` per i tasti piccoli).
- **Targhetta** (`inset 0 1px 0 #fff, inset 0 0 0 1px rgba(201,162,74,.5), 0 10px 26px -10px rgba(248,246,242,.35)`).
- **Cornice dello schermo foto** (bordo pieno di 6px #070606, inchiostro #1a1614 di giorno, più `0 0 0 1px rgba(255,255,255,.12), 0 16px 30px -18px rgba(0,0,0,.8)`).
- **Filo dei pannelli** (`inset 0 0 0 1px rgba(201,162,74,.35)`, .5 sull'avviso età, .3 sulle tavole; di giorno `inset 0 0 0 1px rgba(201,162,74,.55), 0 12px 26px -18px rgba(26,22,20,.3)`, .45 su tavole e disegno dell'ingresso): pannello info, riquadro feste, avviso età, tavole.
- **Linea d'oro dell'intestazione** (`0 1px 0 rgba(201,162,74,.45)`, dopo 24px di scorrimento `0 1px 0 rgba(201,162,74,.55), 0 12px 30px -14px rgba(0,0,0,.9)`; di giorno `0 1px 0 rgba(201,162,74,.6)` e `0 1px 0 rgba(201,162,74,.6), 0 12px 28px -16px rgba(26,22,20,.3)`). Il piè la ripete in alto (`0 -1px 0 rgba(201,162,74,.4)`, .6 di giorno).
- **Tasto telefono** (`0 0 0 3px rgba(236,213,147,.16), 0 6px 18px -6px rgba(201,162,74,.6)`), uguale nei due stili.
- **Disegni d'oro** (`drop-shadow(0 0 2px rgba(201,162,74,.55))` sul tratto di sera; di giorno nessun bagliore).

### Named Rules
**The Profilo Rule.** Il profilo luminoso è un bordo di 2px con il gradiente d'oro a 170° (#f6e6b4 → oro → oro scuro → oro chiaro), disegnato con la maschera su `::before` e con lo stesso raggio della superficie. Si accende solo su due macchine: la postazione accesa e la pulsantiera del servizio. Pannelli e schermi hanno al massimo un filo di 1px; testo, pulsanti e foto mai.

**The Cupola Rule.** Un tasto è luce che viene da dentro: gradiente radiale chiaro in alto, filo bianco interno in cima, ombra interna in basso, bagliore del suo colore sotto. Nessun tasto ha un'ombra piena spostata; alla pressione si abbassa la luminosità (`brightness(.88)`), all'hover sale (`brightness(1.08)`).

## Shapes

Due famiglie di forma. La **sagoma** della macchina: la postazione ha un arco ellittico in alto (130px/86px) e angoli di 28px in basso; il cappello ripete l'arco (118px/78px) e chiude a 14px. Le **superfici** sono rettangoli morbidi: targhetta, pulsanti e tasti piccoli 14px, tasti della postazione e schermo del video 16px, schermi delle foto, tasti grandi del servizio e tavole 18px, pannello info e disegno dell'ingresso 20px, riquadri feste e avviso età 24px, pulsantiera 26px. Pillole (999px) per il tasto telefono e le didascalie; cerchi per le icone dei tasti grandi (52px) e il simbolo 18+ (46px, bordo rosso del logo di 5px). La parete a pannelli ripete gli stessi rettangoli con angoli di 14px e 10px.

**The Sagoma Rule.** L'arco ellittico in alto appartiene solo alla postazione e al suo cappello; nessun'altra superficie lo imita.

## Components

### Postazione (componente firma)
*La macchina della sala, accesa, che mostra la sala invece del gioco.* Corpo in gradiente verticale #1d1a19 → #121010 → #0b0a0a, raggio della sagoma, interno 12px 12px 16px, bagliore della postazione, profilo d'oro. Il cappello (#120d0d con alba rossa dal basso e filo d'oro) porta il logo chiaro alto 68px e, se il movimento è consentito, si accende all'apertura con l'animazione `accensione` (1.6s, cubic-bezier(.2,.7,.2,1): sfarfallio poi luce piena). Lo schermo 16:11 contiene il video della sala (webm e mp4, immagine di attesa, inquadratura alta al 18%); con «riduci movimento» o risparmio dati il video resta fermo sull'immagine. A Natale la neve cade dentro lo schermo. Le postazioni laterali sono decorative (`aria-hidden`): logo spento, foto vera, due tasti spenti (#221e1c → #151212).

### Targhetta dell'orario
*Una placca bianca sotto lo schermo.* Uguale nei due stili. Cupola #fff → bianco → #ebe6dc con filo d'oro, raggio 14px, interno 14px 16px 12px, testo centrato in inchiostro. Contiene il titolo della pagina (H1 «Sala VLT & Slot a Calcinaia, aperti tutti i giorni»), l'orario in display e lo stato calcolato sull'ora di Roma: «Aperto ora · chiude alle …» in rosso scuro con pallino rosso e anello d'oro (`0 0 0 3px rgba(201,162,74,.45)`), oppure «Chiuso ora · apre alle …» in grigio della targa (Manrope 700 1rem). Lo stato si nasconde quando c'è un avviso attivo o quando i giorni non sono «Tutti i giorni».

### Tasti della postazione
*Tasti fisici illuminati da dentro.* Griglia icona (28px) + etichetta + valore, altezza minima 66px, interno 10px 18px, raggio 16px, cupola del tasto. **Chiamate**: oro chiaro, testo su oro. **Indicazioni**: rosso, testo bianco, apre Google Maps. Transizione .15s su `filter` e `transform`.

### Pulsantiera del servizio
*Una seconda pulsantiera, con i servizi al posto dei giochi.* Fondo #1d1a19 → #121010 in entrambi gli stili, raggio 26px, interno 18px, profilo d'oro, bagliore della pulsantiera. **Tasti grandi** (servizi alla persona: bar alla postazione, personale sempre presente): cupola d'oro chiaro (#fbf1cf → oro chiaro → #d4b05a), raggio 18px, interno 20px 22px 22px, icona in un cerchio di 52px con anello bruno al 25%, titolo in title, testo #3d2e14 1.05rem. **Tasti piccoli** (aria condizionata, non fumatori, parcheggio, orario continuato): cupola nera (#2a2523 → pannello → #131010), raggio 14px, altezza minima 60px, interno 10px 16px, icona 26px in oro chiaro, Manrope 700 1rem in bianco, anello d'oro al 40%. I tasti del servizio non sono link.

### Schermi delle foto
*Ogni foto della sala sta dentro uno schermo.* Fondo nero, raggio 18px, 3:2, cornice dello schermo foto. Didascalia in pillola in basso a sinistra, Manrope 600 0.95rem: nero all'82% con testo bianco di sera, bianco al 94% con inchiostro di giorno.

### Tavole disegnate
*La sala tracciata in oro.* SVG in linea da `site/assets/illustrazioni/` (bar, salotto, sala VLT, ingresso) con le classi `t` (tratto 1.6), `tf` (tratto fine 1, opacità .6), `luce`, `oro`, `rosso`, `bianco`, `foglia`, `punto`; i colori arrivano dal tema tramite `--illu-fondo`, `--illu-tratto`, `--illu-luce`, `--illu-rosso`, `--illu-blu`, `--illu-oro`, `--illu-bianco` (`--illu-blu` è un nome storico: in entrambi gli stili vale oro, ed è il lavaggio di luce della sala VLT). Di sera: fondo #141111, tratto #e3c77e con bagliore d'oro, lampade #fff6dc, rosso del logo, oro chiaro. Di giorno: fondo bianco, tratto #2a2420 senza bagliore, lampade #fbf1cf, rosso #b3122e, oro, filo d'oro e ombra morbida. Raggio 18px (20px per l'ingresso).

### Pulsanti
*Interruttori puliti.* Altezza minima 52px (60px per «Apri in Google Maps»), interno .85em 1.6em, Manrope 700 1rem, raggio 14px, icona 22px. **Primario**: il colore `--accent` dello stile; oro chiaro con testo #1a1206 e hover #f6e6b4 di sera, rosso con testo bianco e hover rosso scuro di giorno. «Sì, sono maggiorenne» è rosso con testo bianco in entrambi gli stili. **Contorno**: bordo 2px del colore del testo, trasparente. Messa a fuoco: anello di 3px a 3px di distanza, oro chiaro di sera, rosso di giorno.

### Intestazione
*La cornice della sala.* Nero al 95% con logo chiaro di sera, bianco al 96% con logo scuro di giorno, linea d'oro sotto; fissa, logo alto 48px (40px su telefono), link Manrope 600 che in hover passano all'oro chiaro o al rosso, orario in Unbounded 600 1rem con i giorni sopra (oro chiaro o rosso), tasto telefono a pillola in cupola d'oro (#fbf1cf → oro chiaro → oro) alto 48px, testo #1a1206 in entrambi gli stili.

### Pannello «Dove siamo»
*Una scheda della sala.* Pannello di sera, bianco di giorno; raggio 20px, interno 8px 24px, filo dei pannelli. Righe separate dalla linea; etichette incise in oro chiaro (rosso di giorno); orario in Unbounded 600 1.7rem. Sotto, il pulsante primario «Apri in Google Maps».

### Feste
*Attivo dal pannello.* Riquadro pannello (bianco di giorno), raggio 24px, filo dei pannelli, titolo e auguri; un filo di luci con lampadine che scintillano (2s) appoggiato sul bordo alto. Luci e neve si fermano con «riduci movimento».

### Avviso età
*La prima cosa che il sito chiede.* Velo rgba(5,4,4,.9) di sera, inchiostro al 75% (rgba(26,22,20,.75)) di giorno; riquadro pannello o bianco largo 460px, raggio 24px, filo dei pannelli, logo chiaro o scuro secondo il fondo, titolo Unbounded 600 1.6rem, pulsante rosso «Sì, sono maggiorenne» e contorno «No, esco». La risposta è ricordata 30 giorni.

### Piè di pagina
*I dati legali in chiaro.* Di sera nero del piè con filo d'oro in alto, testo attenuato e link bianchi; di giorno ombra del muro con filo d'oro, testo grigio della targa e link in inchiostro. Blocco obbligatorio sempre presente: simbolo 18+ con il divieto ai minori e il messaggio sul gioco responsabile, Telefono Verde ISS 800 558 822, rimando ad ADM, dati del concessionario, della licenza e RIES quando presenti, dati societari, privacy e cookie.

## Do's and Don'ts

### Do:
- **Do** usare solo bianco, rosso, oro e nero, con neri e grigi caldi (#0b0a0a, #141111, #1b1817, #5a524b).
- **Do** mettere nella prima schermata a 390px la postazione accesa con orario, stato e i due tasti «Chiamate» e «Indicazioni» sopra la piega.
- **Do** mostrare dentro gli schermi solo la sala vera: il video in loop, le foto, i disegni ricavati dal video.
- **Do** usare l'oro chiaro (#ecd593) con il testo #1a1206 per ogni azione di contatto o servizio, in entrambi gli stili.
- **Do** dare al tasto «Indicazioni» il rosso (#b3122e) con testo bianco, in entrambi gli stili.
- **Do** lasciare postazione, targhetta, tasti e pulsantiera neri e accesi anche in uno stile chiaro; uno stile nuovo ridefinisce la stanza, non la macchina.
- **Do** disegnare il profilo d'oro con il gradiente a 170° e la maschera su `::before`, 2px, raggio ereditato.
- **Do** scrivere orari e numeri in Unbounded con cifre tabellari, senza andare a capo.
- **Do** fermare video, accensione, neve e luci quando il visitatore chiede meno movimento o risparmio dati.
- **Do** tenere il blocco legale completo nel piè di pagina di ogni pagina.
- **Do** colorare i disegni e la parete solo tramite le variabili del tema (`--illu-*`, `--parete-img`, `--parete-opacita`).

### Don't:
- **Don't** usare blu, viola, ciano o indaco, nemmeno in un bagliore, un'ombra, una selezione o una messa a fuoco.
- **Don't** usare l'immaginario da casinò: monete, rulli, fiches, lustrini, simboli da gioco, importi o vincite, né sugli schermi né altrove; l'oro resta filo e luce, mai tesoro.
- **Don't** usare il crema-serif da hotel: Cormorant Garamond e Montserrat di `site/assets/brand.css` restano al pannello `/admin`, ai video e alle firme, e il foglio non si carica nelle pagine pubbliche.
- **Don't** usare l'oro dei fili (#c9a24a) come fondo pieno di una superficie o come colore di testo.
- **Don't** usare il rosso (#b3122e) come colore di testo sul nero.
- **Don't** accendere il profilo d'oro su superfici che non sono la postazione accesa o la pulsantiera.
- **Don't** dare ai tasti un'ombra piena spostata: la profondità del tasto è la cupola di luce.
- **Don't** mettere testo bianco sull'oro chiaro, nemmeno in «Sala bianca».
- **Don't** mettere un occhiello in maiuscolo spaziato sopra i titoli.
- **Don't** dare l'arco della sagoma a superfici che non sono la postazione.
- **Don't** caricare caratteri, script o immagini da server esterni.

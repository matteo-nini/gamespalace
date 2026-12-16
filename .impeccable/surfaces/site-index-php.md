---
version: 1
slug: "site-index-php"
primary_target: "site/index.php"
related_targets: ["site/privacy.php","site/cookie.php","site/404.php"]
---

# Surface brief: sito Games Palace (home + pagine di testo)

- Scope: secondo redesign totale di `site/` (home, privacy, cookie, 404, avviso età, tema natalizio). Due stili con la stessa struttura: «Luce delle postazioni» (chiave `luce`) e «Sala bianca» (chiave `bianca`, chiesto dal titolare: «anche uno stile pulito mi piaceva averlo. La sala di base è tendente al bianco»); i quattro stili precedenti escono dal pannello. Pannello `/admin`: solo `?v=`, elenco stili e anteprima.
- Mode: Persuade (informativo: il visitatore decide se e quando venire; mai invito a giocare).
- Audience: adulti anche anziani, quasi sempre da telefono, spesso di sera prima di uscire.
- Job: in pochi secondi un misto di tre impressioni (decisione del titolare): «che bel posto, pulito ed elegante», «lì mi trattano bene», «è una vera sala slot»; e subito orario, stato aperto/chiuso, telefono e strada.
- Proof: video in loop e foto vere della sala; disegni ricavati dal video. Servizi veri confermati dal titolare: servizio bar alla postazione, personale sempre presente, aria condizionata, ambienti per non fumatori; più parcheggio del centro e orario continuato. Nessuna vincita, importo, rullo, moneta o simbolo da gioco.
- Constraints: logo L1 intoccabile; testi legali e dati societari invariati; CSP: niente esterno; tema natalizio on/off; pubblicazione automatica da main.
- Open decisions: nessuna.

## Direction contract

THESIS: Il sito è una postazione della sala, accesa di sera: chi lo apre riconosce subito una sala slot (sagoma curva, cappello luminoso, profili di luce blu e viola) ma sullo schermo non c'è un gioco: c'è la sala stessa, l'orario e il servizio. Rifiuta il nero-oro da casinò con monete e rulli e il crema-serif da hotel.

OWN-WORLD: Laccato nero profondo (#0a0a12) e notte (#12122a) come fondo; profili luminosi a gradiente blu LED (#3d6bff) → viola (#8a5cff), con un filo ciano (#5fe6ff) solo sugli spigoli; bianco boiserie (#f4f2ee) per i pannelli di servizio e le linee delle pareti; luce calda del bar (#ffe9c2) per tutto ciò che è servizio; rosso del logo (#c8102e) solo per 18+ e dettagli. Componenti: la postazione (cappello ad arco col logo, schermo arrotondato, targhetta orario, pulsantiera con tasti illuminati), tasti luminosi come pulsanti, schermi con profilo di luce per le foto, disegni della sala come neon. Caratteri: Unbounded (titoli, cifre) + Manrope (testo). Sala bianca: stessa sala di giorno, parete bianca #f7f6f3 con le modanature dei pannelli, pavimento chiaro freddo #e4e3e0→#d9d8d5, sezioni bianche, indaco #3a2fb8 per collegamenti ed etichette; postazioni, targhetta, tasti e pulsantiera restano laccati e accesi come di sera; la luce calda resta solo per il servizio; disegni tracciati in blu LED.

STORY: Chi apre vede una postazione accesa: nel cappello il logo, nello schermo la sala vera che si muove, sotto l'orario e se è aperto ora, sulla pulsantiera «Chiamate» e «Indicazioni». Scorrendo trova il servizio (bar alla postazione, personale sempre presente, aria condizionata, non fumatori, parcheggio, orario continuato) come una fila di tasti accesi, la nuova gestione, le foto della sala dentro schermi, la sala disegnata con la luce, dove siamo, e chiude con gioco responsabile e dati legali in chiaro.

FIRST VIEWPORT: A 390px: intestazione nera compatta (logo, orario, tasto telefono), poi la postazione a tutta larghezza: cappello col logo, schermo con il video della sala, targhetta con orario gigante e stato, due tasti illuminati pieni di larghezza (Chiamate, Indicazioni) sopra la piega. A desktop: fila di tre postazioni, quella centrale accesa con le informazioni, le due laterali in penombra con foto della sala negli schermi; parete a pannelli bianchi appena visibile dietro, pavimento lavato di luce blu.

FORM: candidato 1 della lista ordinata (Luce delle postazioni, carta «scelta di Impeccable») scelto dal titolare al posto dell'assegnato n. 4 (Il servizio al tavolo); seed:6f530ddf241031e4 (sorteggio ridotto, senza sfidanti).

FINISH: "unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"

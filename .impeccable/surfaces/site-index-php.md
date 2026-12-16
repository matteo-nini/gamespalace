---
version: 1
slug: "site-index-php"
primary_target: "site/index.php"
related_targets: ["site/privacy.php","site/cookie.php","site/404.php"]
---

# Surface brief: sito Games Palace (home + pagine di testo)

- Scope: redesign totale di `site/` (home, privacy, cookie, 404, avviso età, tema natalizio). Pannello `/admin`: solo `?v=`, nomi/descrizioni stili e anteprime.
- Mode: Persuade (informativo: il visitatore decide se e quando venire; mai invito a giocare).
- Audience: adulti anche anziani, quasi sempre da telefono, spesso di sera prima di uscire.
- Job: orario, stato aperto/chiuso, telefono e strada in un colpo d'occhio; poi capire che ambiente è.
- Proof: solo le foto vere in `site/foto/`; fatti di PRODUCT.md. Nessuna vincita, nessun importo, nessun muro delle vincite (deciso dal titolare).
- Constraints: logo L1 intoccabile; testi legali e dati societari invariati; CSP: niente esterno; quattro stili selezionabili dal pannello + Natale on/off; stessa struttura HTML per i quattro stili, il mondo lo fa il CSS del tema.
- Decisione utente: look molto diversi, uno per stile. avorio = Boiserie; notte = Bacheca del bar; moderno = Cartelli stradali; sera = Sala di sera (aggiunto dopo il video del titolare: «create un sito coerente con la sala allo stato attuale», foto tratte dal video).
- Open decisions: nessuna.

## Direction contract

THESIS: Il sito è un cartello informativo della sala, non una pubblicità: in apertura c'è la cosa che si consulta (orario, aperto ora, telefono, strada) dentro un oggetto che il pubblico conosce già. Rifiuta il nero-oro da casinò e il crema-serif «elegante». Quattro stili, quattro oggetti: la parete della sala (boiserie bianca, medaglione luminoso, tappeto rosso dell'ingresso), il listino a lettere del bar (feltro nero rigato, lettere bianche e rosse, cornice d'alluminio), la segnaletica stradale (pannelli bianchi bordati, freccia rossa Games Palace, quadrati blu dei servizi), la sala com'è oggi di sera (pareti a pannelli nella luce blu e viola, soffitto di stelle, medaglione bianco caldo).

OWN-WORLD: Boiserie: intonaco bianco freddo, cornici in rilievo con angoli concavi come il bancone, medaglione retroilluminato, passatoia rossa con targa del logo; Marcellus maiuscolo + Mulish. Bacheca: feltro nero a scanalature, lettere in plastica bianca leggermente storte, lettere rosse per lo stato, cornice in alluminio spazzolato, listino con puntini; Archivo Narrow + Archivo. Cartelli: fondo cemento chiaro, cartelli bianchi con filetto nero e angoli tondi, freccia rossa del marchio, palo grigio, quadrati blu con pittogrammi dei servizi; Barlow + Barlow Condensed. Sala di sera: fondo notte #17132f, pareti #231d4d, luce del medaglione #fff6e6 per l'orario e i pulsanti, lavanda #d9d4ff, verde solo per «aperto»; soffitto di stelle in fascia alta; tappeto rosso solo all'ingresso (foto); Jost. Fonte: video del titolare.

STORY: Chi apre vede subito se la sala è aperta adesso, fino a che ora, e tocca il telefono o le indicazioni con un dito; scorrendo capisce nuova gestione, cosa c'è in sala (VLT, slot, bar, area relax, parcheggio), vede le foto vere, trova la strada; il gioco responsabile e i dati legali chiudono la pagina in chiaro.

FIRST VIEWPORT: A 390px: intestazione compatta (logo, «Chiamate»), poi l'oggetto del mondo a tutta larghezza: medaglione con orario e stato sopra la passatoia con due targhe-pulsante (Boiserie); bacheca incorniciata con OGGI APERTO, orario gigante, stato in lettere rosse, telefono e strada come tasselli (Bacheca); palo con quattro cartelli a freccia, ognuno un link (Cartelli). A desktop l'oggetto sta a sinistra/centro e la foto vera dell'accoglienza occupa l'altra metà. Azione primaria: telefono e indicazioni dentro l'oggetto, sempre sopra la piega.

FORM: candidato 7 della lista ordinata (Bacheca del bar) assegnato dal sorteggio, affiancato dalle due scelte dell'utente per gli altri stili; seed:5cd64d41eb467507 (sorteggio ridotto, senza sfidanti).

FINISH: "unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"

// Stile «Automatico»: chiaro di giorno, scuro dalla sera.
// Il giorno va dall'alba al tramonto di Calcinaia, calcolati per la data di oggi (formula NOAA semplificata).
// Lo script è caricato nel <head> senza «defer», così lo stile giusto è già attivo prima che la pagina compaia.
(function () {
  var LAT = 43.684, LON = 10.692; // Calcinaia (PI)
  var chiaro = document.getElementById("tema-chiaro");
  var meta = document.querySelector('meta[name="theme-color"]');
  if (!chiaro) return;
  var rad = Math.PI / 180;
  // minuti UTC di alba e tramonto per la data indicata
  var albaTramonto = function (d) {
    var inizio = Date.UTC(d.getUTCFullYear(), 0, 1);
    var g = Math.floor((d - inizio) / 864e5) + 1;
    var y = 2 * Math.PI / 365 * (g - 1);
    var eqt = 229.18 * (0.000075 + 0.001868 * Math.cos(y) - 0.032077 * Math.sin(y) - 0.014615 * Math.cos(2 * y) - 0.040849 * Math.sin(2 * y));
    var dec = 0.006918 - 0.399912 * Math.cos(y) + 0.070257 * Math.sin(y) - 0.006758 * Math.cos(2 * y) + 0.000907 * Math.sin(2 * y) - 0.002697 * Math.cos(3 * y) + 0.00148 * Math.sin(3 * y);
    var ha = Math.acos(Math.cos(90.833 * rad) / (Math.cos(LAT * rad) * Math.cos(dec)) - Math.tan(LAT * rad) * Math.tan(dec)) / rad;
    return [720 - 4 * (LON + ha) - eqt, 720 - 4 * (LON - ha) - eqt];
  };
  var aggiorna = function () {
    var ora = new Date();
    var at = albaTramonto(ora);
    var min = ora.getUTCHours() * 60 + ora.getUTCMinutes();
    var giorno = min >= at[0] && min < at[1];
    chiaro.media = giorno ? "all" : "not all";
    document.documentElement.setAttribute("data-stile", giorno ? "bianca" : "luce");
    if (meta) meta.setAttribute("content", giorno ? "#f8f6f2" : "#0b0a0a");
  };
  aggiorna();
  setInterval(aggiorna, 5 * 60000);
})();

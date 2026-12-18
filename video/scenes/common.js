// Elementi comuni a tutte le scene: cornice fissa con info, dissolvenze, adattamento testi, controllo area sicura.
// Tutto il movimento è in CSS/Web Animations così il renderer può "fermare il tempo" e catturare ogni fotogramma.
(function () {
  var stage = document.querySelector(".stage");
  var dur = Number(document.body.dataset.duration || 10);
  document.documentElement.style.setProperty("--dur", dur + "s");
  var I = window.INFO || {};

  // Pseudo-casuale deterministico: ogni render è identico
  var seed = 7;
  window.rnd = function () { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };

  var q = new URLSearchParams(location.search);
  var TEMA = q.has("tema") ? q.get("tema") : (I.tema || "");
  if (TEMA) document.body.classList.add("tema-" + TEMA);
  // Stile grafico: luce (come il sito: nero, oro, rosso, bianco); restano avorio, notte, moderno per i video precedenti
  var STILE = q.get("stile") || I.stile || "luce";
  document.documentElement.classList.add("stile-" + STILE);
  window.GP_STILE = STILE;

  var LOGO = '<img class="logo" src="../../site/assets/' + (STILE === "avorio" ? "logo.svg" : "logo-light.svg") + '" alt="">';
  document.querySelectorAll("[data-logo]").forEach(function (el) { el.innerHTML = LOGO; });

  // Cornice: logo + "Sala VLT & Slot" in alto, fascia rossa con orari/indirizzo/telefono, avvertenze legali.
  // data-chrome="legal" sul body → solo avvertenze (sfondo statico)
  var chrome = document.body.dataset.chrome || "full";
  var html = "";
  if (chrome === "full") {
    html += '<div class="topshade"></div><div class="topbar">' + LOGO + '<div class="topbar__title"><b>' + I.sala + "</b><small>" + I.sottotitolo + (TEMA === "natale" ? " · Buone Feste" : "") + "</small></div></div>" +
      '<div class="infobar"><div class="infobar__in">' +
      '<div class="infobar__hours"><small>Aperti ' + I.orariEtichetta.toLowerCase() + "</small><b>" + I.orari + "</b></div>" +
      '<div class="infobar__sep"></div>' +
      '<div class="infobar__addr"><small>Dove siamo</small><b>' + I.indirizzo + "</b></div>" +
      '<div class="infobar__sep"></div>' +
      '<div class="infobar__tel"><small>Telefono</small><b>' + I.telefono + "</b></div>" +
      "</div></div>";
  }
  html += '<div class="legal"><b>18+</b>Gioco vietato ai minori · Il gioco può causare dipendenza patologica · Gioca responsabilmente · Telefono Verde 800 558 822</div>';
  if (chrome === "full") html += '<div class="fadebox"></div>';
  stage.insertAdjacentHTML("beforeend", html);

  // ---------- Tema di Natale: neve, filo di luci sotto l'intestazione, palline appese ai lati ----------
  // Tutto in CSS/Web Animations e pseudo-casuale deterministico, quindi ogni render è identico.
  var BAUBLE = function (c1, c2, id) {
    return '<svg viewBox="0 0 60 74" aria-hidden="true"><defs><radialGradient id="' + id + '" cx=".35" cy=".38" r=".75">' +
      '<stop offset="0" stop-color="' + c1 + '"/><stop offset="1" stop-color="' + c2 + '"/></radialGradient></defs>' +
      '<rect x="23" y="0" width="14" height="12" rx="2" fill="#c9a24a"/><rect x="23" y="9" width="14" height="3" fill="#94702a"/>' +
      '<circle cx="30" cy="42" r="29" fill="url(#' + id + ')"/>' +
      '<path d="M5 38 Q30 48 55 38" stroke="#ecd593" stroke-width="2.4" fill="none" opacity=".85"/>' +
      '<path d="M7 50 Q30 60 53 50" stroke="#ecd593" stroke-width="1.4" fill="none" opacity=".6"/>' +
      '<ellipse cx="20" cy="30" rx="7" ry="4.5" fill="#fff" opacity=".55" transform="rotate(-35 20 30)"/></svg>';
  };
  window.GP_BAUBLE = BAUBLE;
  window.hangBauble = function (parent, x, len, size, kind, delay) {
    var col = kind === "oro" ? ["#fff3c4", "#a77c22"] : kind === "verde" ? ["#5fb07a", "#0f3d24"] : ["#ff6b81", "#7d0a1f"];
    var b = document.createElement("div");
    b.className = "bauble";
    b.style.cssText = "left:" + x + "px;width:" + size + "px;--len:" + len + "px";
    b.innerHTML = '<i class="bauble__str"></i>' + BAUBLE(col[0], col[1], "bg" + Math.round(rnd() * 1e9));
    b.style.animationDelay = (delay || 0) + "s";
    parent.appendChild(b);
    return b;
  };
  function natale() {
    var snow = document.createElement("div");
    snow.className = "snow"; snow.setAttribute("aria-hidden", "true");
    for (var i = 0; i < 110; i++) {
      var f = document.createElement("i"), z = rnd();
      var size = 3 + z * 9;
      f.style.cssText = "left:" + (rnd() * 104 - 2) + "%;width:" + size + "px;height:" + size + "px;opacity:" + (0.35 + z * 0.55).toFixed(2) +
        ";animation-duration:" + (16 - z * 8).toFixed(2) + "s," + (2.5 + rnd() * 3).toFixed(2) + "s;animation-delay:" + (-rnd() * 16).toFixed(2) + "s," + (-rnd() * 5).toFixed(2) + "s" +
        (z < 0.3 ? ";filter:blur(1.5px)" : "");
      snow.appendChild(f);
    }
    stage.appendChild(snow);
    if (chrome !== "full") return;
    // Filo di luci a festoni, appeso sotto l'intestazione
    var W = 1920, Y = 172, SAG = 26, N = 8, seg = W / N, path = "", bulbs = "";
    var COLS = ["#fff3c4", "#f3c35a", "#e0284f", "#fff3c4", "#7fd39a"];
    for (var k = 0; k < N; k++) {
      var x0 = k * seg, x1 = x0 + seg;
      path += (k ? " " : "M0 " + Y) + " Q" + (x0 + seg / 2) + " " + (Y + SAG * 2) + " " + x1 + " " + Y;
      for (var j = 1; j <= 5; j++) {
        var t = j / 6, bx = x0 + seg * t, by = Y + 2 * SAG * 2 * t * (1 - t) / 1;
        var c = COLS[(k * 5 + j) % COLS.length];
        bulbs += '<i style="left:' + bx.toFixed(1) + "px;top:" + by.toFixed(1) + "px;--c:" + c + ";animation-delay:" + (-rnd() * 2).toFixed(2) + "s;animation-duration:" + (1.4 + rnd() * 1.4).toFixed(2) + 's"></i>';
      }
    }
    stage.insertAdjacentHTML("beforeend", '<div class="lights" aria-hidden="true"><svg width="1920" height="240"><path d="' + path +
      '" stroke="#1d3a26" stroke-width="3" fill="none"/></svg>' + bulbs + "</div>");
    // Palline appese ai margini (fuori dall'area dei testi)
    var side = document.createElement("div");
    side.className = "baubles-side"; side.setAttribute("aria-hidden", "true");
    stage.appendChild(side);
    hangBauble(side, 22, 70, 52, "rosso", 0);
    hangBauble(side, 1846, 110, 52, "oro", -1.2);
  }
  if (TEMA === "natale") natale();

  // Adatta il corpo dei testi [data-fit="altezza max in px"]: niente parole che escono dal riquadro
  window.fitText = function () {
    document.querySelectorAll("[data-fit]").forEach(function (el) {
      var maxH = Number(el.dataset.fit), size = parseFloat(getComputedStyle(el).fontSize);
      while (size > 20 && (el.scrollWidth > el.clientWidth + 1 || el.offsetHeight > maxH)) {
        size *= 0.95; el.style.fontSize = size + "px";
      }
      // Se rimpicciolendo al massimo del 20% il testo sta su una riga in meno, meglio così (niente parole isolate)
      var lines = function () { return Math.round(el.offsetHeight / parseFloat(getComputedStyle(el).lineHeight)); };
      var n0 = lines(), s0 = size, best = size;
      for (var k = s0; k >= s0 * 0.8; k *= 0.97) { el.style.fontSize = k + "px"; if (lines() < n0) { best = k; break; } }
      el.style.fontSize = best + "px";
    });
  };

  // data-in="inUp 1.2" (animazione, secondo d'ingresso) · uscita automatica 1 s prima della fine (data-out per anticiparla)
  var EASE = { inUp: ".9s cubic-bezier(.2,.8,.2,1)", inZoom: ".8s cubic-bezier(.2,.8,.2,1)", inFade: ".8s ease",
    inLeft: ".9s cubic-bezier(.2,.8,.2,1)", inRight: ".9s cubic-bezier(.2,.8,.2,1)" };
  window.applyAnims = function () {
    document.querySelectorAll("[data-in]").forEach(function (el) {
      var p = el.dataset.in.split(" ");
      var anims = [p[0] + " " + EASE[p[0]] + " " + p[1] + "s both"];
      var out = el.dataset.out || (el.closest("[data-keep]") ? "" : dur - 1.1);
      if (out !== "") anims.push("out .5s ease-in " + out + "s forwards");
      el.style.animation = anims.join(", ");
    });
  };

  window.addSparkles = function () {
    var sp = document.querySelector(".sparkles");
    if (!sp) return;
    for (var i = 0; i < 40; i++) {
      var s = document.createElement("i");
      s.style.left = rnd() * 100 + "%";
      s.style.top = rnd() * 92 + "%";
      s.style.animationDelay = -rnd() * 2.4 + "s";
      s.style.animationDuration = 1.6 + rnd() * 2 + "s";
      s.style.width = s.style.height = 6 * (0.4 + rnd()) + "px";
      sp.appendChild(s);
    }
  };

  // Controllo per il renderer: testi visibili fuori dall'area sicura o che escono dal proprio riquadro
  window.checkText = function () {
    var SAFE = { l: 96, t: 54, r: 1824, b: 1026 }, bad = [];
    var walker = document.createTreeWalker(stage, NodeFilter.SHOW_TEXT);
    var n;
    while ((n = walker.nextNode())) {
      if (!n.nodeValue.trim()) continue;
      var el = n.parentElement;
      if (el.closest("[data-nocheck]")) continue;
      var op = 1;
      for (var a = el; a && a !== document.body; a = a.parentElement) op *= Number(getComputedStyle(a).opacity);
      if (op < 0.98) continue;
      var range = document.createRange(); range.selectNodeContents(n);
      var r = range.getBoundingClientRect();
      var name = n.nodeValue.trim().slice(0, 40);
      if (r.left < SAFE.l - 1 || r.right > SAFE.r + 1 || r.top < SAFE.t - 1 || r.bottom > SAFE.b + 1)
        bad.push("fuori area sicura: «" + name + "» [" + Math.round(r.left) + "," + Math.round(r.top) + "," + Math.round(r.right) + "," + Math.round(r.bottom) + "]");
      var box = el.closest("[data-fit], .t-title, .t-sub, .t-points li, .t-note, .t-tag, .card");
      if (box && box.clientWidth && box.scrollWidth > box.clientWidth + 1) bad.push("testo che esce dal riquadro: «" + name + "»");
    }
    return bad;
  };

  // Le scene costruite via script chiamano GP.ready() dopo aver creato il contenuto
  // (prima si caricano i font, altrimenti le misure dei testi sarebbero sbagliate)
  var FONTS = ['600 100px "Cormorant Garamond"', 'italic 500 50px "Cormorant Garamond"', '500 50px "Cormorant Garamond"',
    '400 20px Montserrat', '600 20px Montserrat', '800 20px Montserrat'];
  window.GP = { ready: function () {
    Promise.all(FONTS.map(function (f) { return document.fonts.load(f); })).then(function () {
      fitText(); applyAnims(); addSparkles(); document.body.dataset.ready = "1";
    });
  } };
  if (!document.body.hasAttribute("data-manual")) GP.ready();
})();

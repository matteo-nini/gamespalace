(function () {
  // Avviso maggiore età (ricordato per 30 giorni)
  var KEY = "gp_age_ok";
  var gate = document.getElementById("agegate");
  var ok = false;
  try { ok = Number(localStorage.getItem(KEY)) > Date.now(); } catch (e) {}
  if (gate && !ok) {
    gate.hidden = false;
    var yes = document.getElementById("agegate-yes");
    yes.addEventListener("click", function () {
      try { localStorage.setItem(KEY, String(Date.now() + 30 * 864e5)); } catch (e) {}
      gate.hidden = true;
    });
    setTimeout(function () { try { yes.focus({ preventScroll: true }); } catch (e) {} }, 50);
  }

  // Stile «Bacheca»: le lettere in plastica non sono mai perfettamente allineate
  if (document.documentElement.dataset.stile === "notte") {
    var seme = 7, caso = function () { seme = (seme * 9301 + 49297) % 233280; return seme / 233280; };
    document.querySelectorAll(".tabella__titolo, .riga--orario .riga__val, .feste .h2, .h2").forEach(function (el) {
      var w = document.createTreeWalker(el, NodeFilter.SHOW_TEXT), nodi = [];
      while (w.nextNode()) if (!w.currentNode.parentElement.closest(".tabella__nome")) nodi.push(w.currentNode);
      nodi.forEach(function (t) {
        var f = document.createDocumentFragment();
        t.nodeValue.split(/(\s+)/).forEach(function (parola) {
          if (!parola) return;
          if (/^\s+$/.test(parola)) { f.appendChild(document.createTextNode(parola)); return; }
          var p = document.createElement("span"); p.className = "parola";
          for (var i = 0; i < parola.length; i++) {
            var s = document.createElement("span"); s.className = "l"; s.textContent = parola[i];
            s.style.setProperty("--j", ((caso() - 0.5) * 3.2).toFixed(1) + "px");
            s.style.setProperty("--r", ((caso() - 0.5) * 2.6).toFixed(1) + "deg");
            p.appendChild(s);
          }
          f.appendChild(p);
        });
        t.parentNode.replaceChild(f, t);
      });
    });
  }

  // Video dell'apertura: fermo se il visitatore chiede meno movimento o risparmio dati (resta l'immagine)
  var video = document.querySelector(".apertura__video");
  if (video) {
    var fermo = (window.matchMedia && matchMedia("(prefers-reduced-motion: reduce)").matches) || (navigator.connection && navigator.connection.saveData);
    if (fermo) { video.removeAttribute("autoplay"); video.pause(); }
  }

  // Ombra sotto l'intestazione allo scroll
  var nav = document.querySelector(".nav");
  if (nav) {
    var onScroll = function () { nav.classList.toggle("is-scrolled", window.scrollY > 24); };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  // «Aperto ora / Chiuso ora»: calcolato sull'ora italiana dall'orario impostato nel pannello
  var stato = document.querySelector(".stato[data-apre]");
  if (stato) {
    var min = function (hhmm) { var p = hhmm.split(":"); return Number(p[0]) * 60 + Number(p[1]); };
    var A = min(stato.dataset.apre), C = min(stato.dataset.chiude);
    var oraRoma = function () {
      try {
        var t = new Intl.DateTimeFormat("it-IT", { timeZone: "Europe/Rome", hour: "2-digit", minute: "2-digit", hourCycle: "h23" }).format(new Date());
        return min(t);
      } catch (e) { var d = new Date(); return d.getHours() * 60 + d.getMinutes(); }
    };
    var aggiorna = function () {
      var n = oraRoma();
      var aperto = C > A ? (n >= A && n < C) : (n >= A || n < C);
      stato.textContent = aperto ? "Aperto ora · chiude alle " + stato.dataset.chiude : "Chiuso ora · apre alle " + stato.dataset.apre;
      stato.classList.toggle("stato--aperto", aperto);
      stato.classList.toggle("stato--chiuso", !aperto);
      stato.hidden = false;
    };
    aggiorna();
    setInterval(aggiorna, 60000);
  }

  // Natale: filo di luci e neve leggera nell'apertura (disattivati se "riduci movimento" è attivo)
  if (document.documentElement.classList.contains("natale")) {
    var still = window.matchMedia && matchMedia("(prefers-reduced-motion: reduce)").matches;
    document.querySelectorAll(".lights").forEach(function (box) {
      var N = 6, html = '<svg viewBox="0 0 600 60" preserveAspectRatio="none" aria-hidden="true"><path d="', COLS = ["#fff3c4", "#f3c35a", "#e0284f", "#fff3c4", "#7fd39a"], bulbs = "";
      for (var k = 0; k < N; k++) {
        var x0 = k * 100;
        html += (k ? " " : "M0 8") + " Q" + (x0 + 50) + " 48 " + (x0 + 100) + " 8";
        for (var j = 1; j <= 4; j++) {
          var t = j / 5, y = 8 + 2 * 40 * t * (1 - t);
          bulbs += '<i style="left:' + ((x0 + 100 * t) / 6).toFixed(2) + "%;top:" + y.toFixed(1) + "px;--c:" + COLS[(k * 4 + j) % 5] + ";animation-delay:-" + ((k * 4 + j) * 0.37 % 2).toFixed(2) + 's"></i>';
        }
      }
      box.innerHTML = html + '" stroke="#1d3a26" stroke-width="2" fill="none" vector-effect="non-scaling-stroke"/></svg>' + bulbs;
    });
    var cv = document.querySelector(".apertura .snow");
    if (cv && cv.getContext && !still) {
      var ctx = cv.getContext("2d"), flakes = [], W, H, dpr = Math.min(window.devicePixelRatio || 1, 2);
      var colore = getComputedStyle(cv).color || "#fff";
      var size = function () { W = cv.clientWidth; H = cv.clientHeight; cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); };
      size(); window.addEventListener("resize", size);
      var n = Math.round(Math.min(90, W / 12));
      for (var i = 0; i < n; i++) flakes.push({ x: Math.random() * W, y: Math.random() * H, r: 1 + Math.random() * 2.4, v: 0.3 + Math.random() * 0.7, p: Math.random() * 6.28 });
      var run = true;
      document.addEventListener("visibilitychange", function () { run = !document.hidden; if (run) requestAnimationFrame(draw); });
      var draw = function () {
        if (!run) return;
        ctx.clearRect(0, 0, W, H);
        ctx.fillStyle = colore;
        for (var i = 0; i < flakes.length; i++) {
          var f = flakes[i];
          f.y += f.v; f.p += 0.01; f.x += Math.sin(f.p) * 0.3;
          if (f.y > H + 5) { f.y = -5; f.x = Math.random() * W; }
          ctx.globalAlpha = 0.35 + f.r / 5;
          ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, 6.283); ctx.fill();
        }
        requestAnimationFrame(draw);
      };
      requestAnimationFrame(draw);
    }
  }
})();

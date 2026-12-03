(function () {
  // Avviso maggiore età (ricordato per 30 giorni)
  var KEY = "gp_age_ok";
  var gate = document.getElementById("agegate");
  var ok = false;
  try { ok = Number(localStorage.getItem(KEY)) > Date.now(); } catch (e) {}
  if (!ok) {
    gate.hidden = false;
    document.getElementById("agegate-yes").addEventListener("click", function () {
      try { localStorage.setItem(KEY, String(Date.now() + 30 * 864e5)); } catch (e) {}
      gate.hidden = true;
    });
  }

  // Header trasparente → pieno allo scroll
  var nav = document.querySelector(".nav");
  var onScroll = function () { nav.classList.toggle("is-scrolled", window.scrollY > 40); };
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  // Comparsa morbida delle sezioni
  var items = document.querySelectorAll(".section__head, .gestione__grid > *, .card, .mosaic figure, .dove__grid > *");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("is-in"); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    items.forEach(function (el, i) {
      el.classList.add("reveal");
      if (el.matches(".card, .mosaic figure")) el.style.transitionDelay = (i % 4) * 90 + "ms";
      io.observe(el);
    });
  }

  // Natale: filo di luci e neve leggera nell'intestazione (disattivati se "riduci movimento" è attivo)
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
    var cv = document.querySelector(".hero .snow");
    if (cv && cv.getContext && !still) {
      var ctx = cv.getContext("2d"), flakes = [], W, H, dpr = Math.min(window.devicePixelRatio || 1, 2);
      var size = function () { W = cv.clientWidth; H = cv.clientHeight; cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); };
      size(); window.addEventListener("resize", size);
      var n = Math.round(Math.min(120, W / 12));
      for (var i = 0; i < n; i++) flakes.push({ x: Math.random() * W, y: Math.random() * H, r: 1 + Math.random() * 2.6, v: 0.3 + Math.random() * 0.8, p: Math.random() * 6.28 });
      var run = true;
      document.addEventListener("visibilitychange", function () { run = !document.hidden; if (run) requestAnimationFrame(draw); });
      var draw = function () {
        if (!run) return;
        ctx.clearRect(0, 0, W, H);
        for (var i = 0; i < flakes.length; i++) {
          var f = flakes[i];
          f.y += f.v; f.p += 0.01; f.x += Math.sin(f.p) * 0.3;
          if (f.y > H + 5) { f.y = -5; f.x = Math.random() * W; }
          ctx.globalAlpha = 0.35 + f.r / 5;
          ctx.fillStyle = "#fff";
          ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, 6.283); ctx.fill();
        }
        requestAnimationFrame(draw);
      };
      requestAnimationFrame(draw);
    }
  }

  document.getElementById("year").textContent = new Date().getFullYear();
})();

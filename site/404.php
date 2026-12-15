<?php
http_response_code(404);
require __DIR__ . '/inc/layout.php';
gp_testa('Pagina non trovata · Games Palace', 'La pagina richiesta non esiste.', '/', false);
gp_header(false);
?>
  <main class="doc">
    <div class="wrap" style="text-align:center">
      <p class="eyebrow">Errore 404</p>
      <h1>Pagina non trovata</h1>
      <p>La pagina che cercate non esiste o è stata spostata.</p>
      <p><a class="btn btn--primary" href="/">Torna alla pagina iniziale</a></p>
    </div>
  </main>
<?php gp_footer();

<?php
$https = (($_SERVER['HTTPS'] ?? '') && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$base = htmlspecialchars(($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'), ENT_QUOTES);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Aniversário do Gael, 4 anos</title>
<meta name="description" content="Confirme a presença na festa do Gael.">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#3f83cc">
<meta property="og:type" content="website">
<meta property="og:title" content="Aniversário do Gael, 4 anos">
<meta property="og:description" content="Toque para confirmar a presença na festa.">
<meta property="og:image" content="<?= $base ?>/assets/compartilhar.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<link rel="icon" href="assets/icone.png">
<link rel="apple-touch-icon" href="assets/icone.png">
<link rel="preload" href="assets/titan.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/estilo.css">
</head>
<body class="convite">
<section id="abertura" aria-label="Vídeo do convite">
  <div class="tela">
    <video id="video" src="assets/convite.mp4" poster="assets/capa.jpg" playsinline preload="auto" disablepictureinpicture></video>
    <img id="fim" src="assets/fim.jpg" width="1080" height="1920" alt="Festa do Gael, 4 anos. Dia 29/12, das 18h às 20h, no Lets Play, Shopping Cidade Verde." hidden>
    <button type="button" id="tocar" class="brinquedo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15a1 1 0 0 0 1.5.86l12-7.5a1 1 0 0 0 0-1.72l-12-7.5A1 1 0 0 0 7 4.5z"/></svg>Abrir convite</button>
    <button type="button" id="pular" hidden>Pular vídeo</button>
    <button type="button" id="irConfirmar" aria-label="Confirmar presença" hidden></button>
  </div>
</section>
<main data-etapa="1" hidden>
  <h1><img src="assets/logo-3d.webp" width="1680" height="1801" alt="Toy Story do Gael, 4 anos"></h1>

  <div class="placa">
    <div class="titulo pilha">
      <h2 data-e="1">Você vem brincar com o Gael?</h2>
      <h2 data-e="2">Quem vem para a festa?</h2>
      <h2 data-e="3" tabindex="-1">Obrigado!</h2>
    </div>
    <div class="miolo pilha">
      <section data-e="1">
        <button type="button" class="botao" id="abrir"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.4 19.6 2.6 12.8a1.8 1.8 0 0 1 2.6-2.5l4.2 4.2 9.5-9.7a1.8 1.8 0 0 1 2.6 2.5z"/></svg><span>Confirmar convite</span></button>
      </section>
      <section data-e="2">
        <form id="form" novalidate>
          <label for="nome">Nome da criança</label>
          <input id="nome" name="nome" type="text" maxlength="80" autocomplete="off" autocapitalize="words" enterkeyhint="done" required aria-describedby="erro">
          <input class="isca" name="site" type="text" tabindex="-1" autocomplete="off" aria-hidden="true">
          <p id="erro" role="alert"></p>
          <button type="submit" class="botao" id="enviar"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.4 19.6 2.6 12.8a1.8 1.8 0 0 1 2.6-2.5l4.2 4.2 9.5-9.7a1.8 1.8 0 0 1 2.6 2.5z"/></svg><span>Confirmar minha presença</span></button>
        </form>
      </section>
      <section data-e="3">
        <p class="vemos">Nos vemos lá<span id="quem"></span>!</p>
        <button type="button" class="link" id="outra">Confirmar outra criança</button>
      </section>
    </div>
    <i class="medalha" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.3l-5.9 3.2 1.2-6.5L2.5 9.4l6.6-.9z" stroke-width="1.5" stroke-linejoin="round"/></svg></i>
  </div>

  <div class="base"><a id="irAdm" class="brinquedo mini" href="admin.php"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10V7.5a5 5 0 0 1 10 0V10h.5A1.5 1.5 0 0 1 19 11.5v8a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19.5v-8A1.5 1.5 0 0 1 6.5 10zm2.6 0h4.800V7.5a2.4 2.4 0 0 0-4.800 0z"/></svg>Área do administrador</a><button type="button" id="som" class="brinquedo redondo" aria-label="Música" aria-pressed="true"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3.2v12.3a3.3 3.3 0 1 1-2.4-3.2V7.8L10 9.3v8.2a3.3 3.3 0 1 1-2.4-3.2V6.3a1.2 1.2 0 0 1 .9-1.2l9-2.1A1.2 1.2 0 0 1 19 3.2z"/><path class="corte" d="M3 3l18 18" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg></button></div>
</main>
<script src="assets/som.js"></script>
<script src="assets/abertura.js"></script>
<script src="assets/convite.js"></script>
</body>
</html>

// Vídeo de abertura: toca, libera o botão "Confirmar presença" desenhado no vídeo e leva à confirmação.
(() => {
  const BOTAO_APARECE = 25.6; // segundo em que o botão para no lugar; ajuste se trocar o vídeo
  const $ = s => document.querySelector(s);
  const abertura = $('#abertura'), convite = $('main'), video = $('#video'), fim = $('#fim');
  const tocar = $('#tocar'), pular = $('#pular'), ir = $('#irConfirmar');

  function mostra(confirmar) {
    abertura.hidden = confirmar;
    convite.hidden = !confirmar;
    if (confirmar) video.pause();
    else if (!fim.hidden) return;
    else { tocar.hidden = false; pular.hidden = true; }
    scrollTo(0, 0);
  }
  function termina() {
    Som.assume(video);
    video.pause();
    fim.hidden = false;
    tocar.hidden = pular.hidden = true;
    ir.hidden = false;
    abertura.classList.add('acabou');
  }

  tocar.addEventListener('click', () => {
    Som.iniciar();
    tocar.hidden = true;
    pular.hidden = false;
    video.play().catch(e => { if (e.name !== 'AbortError') termina(); });
  });
  pular.addEventListener('click', termina);
  video.addEventListener('ended', termina);
  video.addEventListener('error', () => { if (tocar.hidden && !abertura.hidden) termina(); });
  video.addEventListener('timeupdate', () => {
    if (video.currentTime >= BOTAO_APARECE) { ir.hidden = false; pular.hidden = true; }
    if (video.currentTime >= 34 && !video.paused) Som.assume(video); // antes de a música do vídeo acabar
  });

  ir.addEventListener('click', () => { Som.assume(video); Som.toque(); location.hash = 'confirmar'; mostra(true); });
  addEventListener('hashchange', () => mostra(location.hash === '#confirmar'));
  // Ao abrir ou recarregar, sempre começa pelo vídeo. Só quem volta do administrador (#convite) cai direto na confirmação.
  const direto = location.hash === '#convite';
  if (location.hash) try { history.replaceState(null, '', location.pathname + location.search); } catch {}
  mostra(direto);
})();

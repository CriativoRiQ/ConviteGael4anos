// Música contínua e efeitos. A música começa no vídeo e segue em loop, na mesma batida, pelo resto do convite.
const Som = (() => {
  const LOOP_INI = 1.5414, LOOP_FIM = 37.5414; // 36 s = 9 compassos, emenda preparada no arquivo
  const VOLUME = .55;
  const Ctx = window.AudioContext || window.webkitAudioContext;
  const botao = document.querySelector('#som');
  let ctx, saida, trilha, fonte = null, assumindo = false, mudo = false, parado = false;
  const bufs = {};

  function iniciar() { // precisa vir de um toque da pessoa
    if (!Ctx) return;
    if (!ctx) {
      try { if (navigator.audioSession) navigator.audioSession.type = 'playback'; } catch {}
      ctx = new Ctx();
      saida = ctx.createGain(); saida.connect(ctx.destination);
      saida.gain.value = mudo ? 0 : 1;
      trilha = ctx.createGain(); trilha.gain.value = 0; trilha.connect(saida);
      for (const n of ['musica', 'confirmou', 'toque'])
        bufs[n] = fetch(`assets/${n}.mp3`).then(r => { if (!r.ok) throw 0; return r.arrayBuffer(); })
          .then(b => new Promise((ok, no) => ctx.decodeAudioData(b, ok, no))).catch(() => null);
    }
    if (!parado) ctx.resume();
  }
  // Troca o som do vídeo pela trilha em loop, no mesmo ponto da música.
  async function assume(video) {
    if (!ctx || fonte || assumindo) return;
    assumindo = true;
    const b = await bufs.musica;
    assumindo = false;
    if (!b || fonte) return;
    let t = video && !video.muted && video.currentTime > .3 ? video.currentTime + .02 : LOOP_INI;
    while (t >= LOOP_FIM) t -= LOOP_FIM - LOOP_INI;
    fonte = ctx.createBufferSource();
    fonte.buffer = b; fonte.loop = true; fonte.loopStart = LOOP_INI; fonte.loopEnd = LOOP_FIM;
    fonte.connect(trilha); fonte.start(0, t);
    const g = trilha.gain, a = ctx.currentTime;
    g.setValueAtTime(video && !video.paused ? .9 : 0, a);
    g.linearRampToValueAtTime(VOLUME, a + 1.2);
    if (video) video.muted = true;
  }
  async function efeito(nome, vol, abaixa) {
    if (!ctx) return;
    const b = await bufs[nome];
    if (!b) return;
    const s = ctx.createBufferSource(), g = ctx.createGain(), a = ctx.currentTime;
    s.buffer = b; g.gain.value = vol; s.connect(g).connect(saida); s.start();
    if (abaixa && fonte) {
      const m = trilha.gain;
      m.cancelScheduledValues(a); m.setValueAtTime(m.value, a);
      m.linearRampToValueAtTime(.16, a + .12); m.setValueAtTime(.16, a + 1.9); m.linearRampToValueAtTime(VOLUME, a + 3.2);
    }
  }
  function parar(sim) {
    parado = sim;
    if (ctx) sim || document.hidden ? ctx.suspend() : ctx.resume();
  }
  document.addEventListener('visibilitychange', () => { if (ctx) document.hidden || parado ? ctx.suspend() : ctx.resume(); });
  botao.addEventListener('click', () => {
    mudo = !mudo;
    iniciar(); assume();
    if (ctx) saida.gain.setTargetAtTime(mudo ? 0 : 1, ctx.currentTime, .04);
    botao.setAttribute('aria-pressed', String(!mudo));
  });
  return { iniciar, assume, parar, toque: () => efeito('toque', .8), confirmou: () => efeito('confirmou', 1, true),
    get estado() { return { ctx: ctx && ctx.state, loop: !!fonte, mudo, trilha: trilha && trilha.gain.value }; } };
})();

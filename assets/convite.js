(() => {
  const $ = s => document.querySelector(s);
  const main = $('main'), form = $('#form'), nome = $('#nome'), erro = $('#erro'), enviar = $('#enviar');
  const calmo = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const novoId = () => Array.from(crypto.getRandomValues(new Uint8Array(12)), b => b.toString(16).padStart(2, '0')).join('');
  let id = novoId();

  const etapa = n => { main.dataset.etapa = n; };
  const mostraErro = t => {
    erro.textContent = t;
    nome.setAttribute('aria-invalid', t ? 'true' : 'false');
  };

  const rotulo = enviar.querySelector('span');

  function abrirForm() {
    Som.iniciar(); Som.assume(); Som.toque();
    id = novoId();
    nome.value = '';
    mostraErro('');
    etapa(2);
    nome.focus();
  }
  $('#abrir').addEventListener('click', abrirForm);
  $('#outra').addEventListener('click', abrirForm);
  nome.addEventListener('input', () => mostraErro(''));

  form.addEventListener('submit', async ev => {
    ev.preventDefault();
    if (enviar.disabled) return;
    const quem = nome.value.trim().replace(/\s+/g, ' ');
    if (quem.length < 2) { mostraErro('Escreva o nome da criança.'); nome.focus(); return; }
    enviar.disabled = true;
    rotulo.textContent = 'Confirmando...';
    try {
      if (!API) throw new Error('O convite ainda não foi ligado à planilha.');
      const corpo = new URLSearchParams(new FormData(form));
      corpo.set('acao', 'confirmar');
      corpo.set('nome', quem);
      corpo.set('id', id);
      const r = await fetch(API, { method: 'POST', body: corpo });
      const j = await r.json().catch(() => ({}));
      if (!r.ok || !j.ok) throw new Error(j.erro || 'Não conseguimos salvar agora. Tente de novo em instantes.');
      $('#quem').textContent = ', ' + quem.split(' ')[0];
      nome.blur();
      etapa(3);
      Som.confirmou();
      $('h2[data-e="3"]').focus({ preventScroll: true });
      scrollTo({ top: 0, behavior: calmo ? 'auto' : 'smooth' });
      if (!calmo) confete();
    } catch (x) {
      mostraErro(x instanceof TypeError ? 'Sem conexão. Verifique a internet e tente de novo.' : x.message);
    } finally {
      enviar.disabled = false;
      rotulo.textContent = 'Confirmar minha presença';
    }
  });

  function confete() {
    const cores = ['#1f52a3', '#ffdc13', '#ed1c28', '#6cc417', '#7a35c9', '#fff'];
    for (let i = 0; i < 64; i++) {
      const p = document.createElement('i');
      p.className = i % 3 ? 'confete' : 'confete estrela';
      p.style.background = i % 3 ? cores[i % 6] : '#ffdc13';
      document.body.append(p);
      const a = Math.random() * Math.PI * 2, d = 90 + Math.random() * Math.min(innerWidth * .45, 420);
      const x = Math.cos(a) * d, y = Math.sin(a) * d * .8 - 90, g = Math.random() * 900 - 450;
      p.animate([
        { transform: 'translate(-50%,-50%) scale(.3)', opacity: 1, easing: 'cubic-bezier(.1,.8,.3,1)' },
        { transform: `translate(${x}px,${y}px) rotate(${g}deg)`, opacity: 1, offset: .4, easing: 'cubic-bezier(.5,0,.9,.6)' },
        { transform: `translate(${x * 1.1}px,${y + 420}px) rotate(${g * 2}deg)`, opacity: 0 }
      ], { duration: 1700 + Math.random() * 700 }).finished.finally(() => p.remove());
    }
  }
})();

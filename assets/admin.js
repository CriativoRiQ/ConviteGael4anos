(() => {
  const $ = s => document.querySelector(s);
  const entrar = $('#entrar'), painel = $('#painel'), senha = $('#senha');
  let chave = '', lista = [];
  try { chave = sessionStorage.getItem('adm') || ''; } catch {}
  const guarda = v => { chave = v; try { v ? sessionStorage.setItem('adm', v) : sessionStorage.removeItem('adm'); } catch {} };
  const el = (t, txt, cls) => { const e = document.createElement(t); if (txt != null) e.textContent = txt; if (cls) e.className = cls; return e; };
  const dia = c => c.em ? new Date(c.em).toLocaleDateString('pt-BR') : '';
  const hora = c => c.em ? new Date(c.em).toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' }) : '';

  async function pede(dados) {
    if (!API) throw new Error('Falta colar o endereço da planilha no arquivo config.js.');
    let j;
    try { j = await (await fetch(API, { method: 'POST', body: new URLSearchParams({ senha: chave, ...dados }) })).json(); }
    catch { throw new Error('Não consegui abrir a lista. Verifique a internet e tente de novo.'); }
    if (j.ok) return j.lista;
    if (j.senha) { guarda(''); tela(false); }
    throw new Error(j.erro || 'Não consegui abrir a lista.');
  }
  function tela(dentro) { entrar.hidden = dentro; painel.hidden = !dentro; if (!dentro) senha.focus(); }
  function desenha() {
    tela(true);
    $('#erroLista').textContent = '';
    $('#tot').textContent = lista.length;
    $('#totTxt').textContent = lista.length === 1 ? 'criança confirmada' : 'crianças confirmadas';
    $('#vazio').hidden = lista.length > 0;
    $('#lista').hidden = $('#baixar').hidden = !lista.length;
    $('#lista').replaceChildren(...lista.map((c, i) => {
      const li = el('li'), q = el('span', c.nome, 'q'), b = el('button', 'Remover'), info = el('small', dia(c) + ' às ' + hora(c));
      if (lista.filter(x => x.nome.toLowerCase() === c.nome.toLowerCase()).length > 1) info.append(' · ', el('span', 'nome repetido', 'rep'));
      q.append(info);
      b.type = 'button';
      b.setAttribute('aria-label', 'Remover ' + c.nome);
      b.onclick = () => { if (confirm('Remover a confirmação de ' + c.nome + '?')) ocupa(b, { acao: 'remover', id: c.id }); };
      li.append(el('span', i + 1, 'n'), q, b);
      return li;
    }).reverse());
  }
  async function ocupa(botao, dados) {
    const alvo = botao.querySelector('span') || botao, texto = alvo.textContent;
    botao.disabled = true; alvo.textContent = 'Aguarde...';
    $('#erroSenha').textContent = '';
    try { lista = await pede(dados); desenha(); }
    catch (x) { (painel.hidden ? $('#erroSenha') : $('#erroLista')).textContent = x.message; }
    finally { botao.disabled = false; alvo.textContent = texto; }
  }
  entrar.onsubmit = async e => {
    e.preventDefault();
    chave = senha.value.trim();
    await ocupa($('#ver'), { acao: 'listar' });
    if (!painel.hidden) { guarda(chave); senha.value = ''; }
  };
  $('#atualizar').onclick = e => ocupa(e.currentTarget, { acao: 'listar' });
  $('#sair').onclick = () => { guarda(''); lista = []; tela(false); };
  $('#baixar').onclick = () => {
    const cel = v => '"' + (/^[=+\-@]/.test(v) ? "'" : '') + v.replace(/"/g, '""') + '"';
    const csv = '\ufeff' + [['Nome da criança', 'Data', 'Hora'], ...lista.map(c => [c.nome, dia(c), hora(c)])].map(l => l.map(cel).join(';')).join('\r\n');
    const a = el('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' })); a.download = 'confirmacoes-gael.csv'; a.click();
    setTimeout(() => URL.revokeObjectURL(a.href), 1000);
  };
  if (chave) ocupa($('#ver'), { acao: 'listar' });
})();

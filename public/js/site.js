// Visor das telas dos produtos: abre ao clicar na imagem, setas, teclado e deslizar.
(() => {
  const visor = document.getElementById('visor');
  if (!visor) return;
  const img = visor.querySelector('img');
  const legenda = visor.querySelector('figcaption');
  let pasta = '', total = 0, nome = '', atual = 0;

  const mostrar = () => {
    img.src = `${window.BASE_PRODUTOS}/${pasta}/${String(atual + 1).padStart(2, '0')}.webp`;
    img.alt = `${nome}, tela ${atual + 1}`;
    legenda.textContent = `${nome} · tela ${atual + 1} de ${total}`;
  };
  const mover = (passo) => { atual = (atual + passo + total) % total; mostrar(); };
  const fechar = () => { visor.hidden = true; document.body.style.overflow = ''; };

  document.querySelectorAll('[data-visor]').forEach((botao) => {
    botao.addEventListener('click', () => {
      pasta = botao.dataset.visor; total = Number(botao.dataset.total); nome = botao.dataset.nome; atual = 0;
      mostrar();
      visor.hidden = false;
      document.body.style.overflow = 'hidden';
    });
  });

  visor.addEventListener('click', (e) => {
    if (e.target === visor || e.target.closest('[data-fechar]')) fechar();
    const seta = e.target.closest('[data-passo]');
    if (seta) mover(Number(seta.dataset.passo));
  });

  document.addEventListener('keydown', (e) => {
    if (visor.hidden) return;
    if (e.key === 'Escape') fechar();
    if (e.key === 'ArrowRight') mover(1);
    if (e.key === 'ArrowLeft') mover(-1);
  });

  let x0 = 0;
  visor.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
  visor.addEventListener('touchend', (e) => {
    const d = e.changedTouches[0].clientX - x0;
    if (Math.abs(d) > 40) mover(d < 0 ? 1 : -1);
  });
})();

// Links pra seções (#experiencia...) rolam até lá sem pôr o # na URL.
(() => {
  const limpar = () => history.replaceState(null, '', location.pathname + location.search);
  document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href^="#"]');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;
    const alvo = document.getElementById(decodeURIComponent(link.hash.slice(1)));
    if (!alvo) return;
    e.preventDefault();
    alvo.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    if (location.hash) limpar();
  });
  // Quem chega com # no endereço vai pra seção e o endereço fica limpo.
  if (location.hash) window.addEventListener('load', () => setTimeout(limpar, 50));

  // Menu marca a seção que está no meio da tela.
  const links = [...document.querySelectorAll('.topo nav a:not(.botao)')];
  if (links.length && 'IntersectionObserver' in window) {
    const vigia = new IntersectionObserver((es) => es.forEach((e) => {
      if (e.isIntersecting) links.forEach((l) => l.classList.toggle('ativo', l.hash === '#' + e.target.id));
    }), { rootMargin: '-45% 0px -50% 0px' });
    document.querySelectorAll('main section[id]').forEach((s) => vigia.observe(s));
  }
})();

// ========== Movimento ==========
// Mesmo jeito das LPs da OMNIAHUB: entradas ao rolar em sequência, parallax do fundo,
// luz que segue o mouse. Mais: números contando, telas dos produtos trocando e terminal digitando.
(() => {
  const comMovimento = document.documentElement.classList.contains('movimento');
  const quandoVisivel = (el, fn, margem = '0px 0px -10% 0px') => {
    if (!('IntersectionObserver' in window)) return fn();
    const vigia = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { vigia.disconnect(); fn(); } }), { rootMargin: margem, threshold: 0.15 });
    vigia.observe(el);
  };

  // título palavra por palavra
  document.querySelectorAll('.palavras > span').forEach((s, i) => s.style.setProperty('--i', i));

  // entradas ao rolar, em sequência entre irmãos
  document.querySelectorAll('[data-revelar]').forEach((el) => {
    let ordem = 0, irmao = el.previousElementSibling;
    while (irmao) { if (irmao.hasAttribute('data-revelar')) ordem++; irmao = irmao.previousElementSibling; }
    el.style.setProperty('--atraso', Math.min(ordem, 5) * 90 + 'ms');
    if (comMovimento) quandoVisivel(el, () => el.classList.add('visivel'));
  });

  if (!comMovimento) return;

  // parallax do fundo da abertura
  const camadas = [...document.querySelectorAll('[data-parallax]')];
  const aoRolar = () => camadas.forEach((c) => c.style.setProperty('--py', (window.scrollY * parseFloat(c.dataset.parallax)).toFixed(1) + 'px'));
  window.addEventListener('scroll', aoRolar, { passive: true });

  // barra de leitura e linha do tempo que se desenha (no scroll, sem rAF)
  const barra = document.querySelector('.progresso-pagina');
  const linha = document.querySelector('.linha-tempo');
  const exps = linha ? [...linha.children] : [];
  const acompanhar = () => {
    const max = document.documentElement.scrollHeight - innerHeight;
    barra?.style.setProperty('--p', max > 0 ? (scrollY / max).toFixed(4) : '0');
    if (!linha) return;
    const marca = innerHeight * 0.6, r = linha.getBoundingClientRect();
    linha.style.setProperty('--prog', Math.min(Math.max((marca - r.top) / r.height, 0), 1).toFixed(4));
    exps.forEach((li) => li.classList.toggle('passou', li.getBoundingClientRect().top + 24 < marca));
  };
  window.addEventListener('scroll', acompanhar, { passive: true });
  window.addEventListener('resize', acompanhar);
  acompanhar();

  // etiquetas de tecnologia: ordem de entrada
  document.querySelectorAll('.stack').forEach((ul) => [...ul.children].forEach((li, i) => li.style.setProperty('--i', Math.min(i, 10))));

  // sobretítulos das seções digitando quando aparecem
  document.querySelectorAll('.secao .bigode').forEach((b) => {
    const texto = b.textContent, prefixo = texto.slice(0, 3), resto = texto.slice(3);
    b.setAttribute('aria-label', texto);
    b.textContent = prefixo;
    quandoVisivel(b, () => {
      b.classList.add('digitando');
      let i = 0;
      const passo = () => {
        b.textContent = prefixo + resto.slice(0, ++i);
        if (i < resto.length) setTimeout(passo, 35 + Math.random() * 35);
        else setTimeout(() => b.classList.remove('digitando'), 1200);
      };
      setTimeout(passo, 250);
    });
  });

  // cartões inclinam seguindo o mouse
  if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('.motivo, .projeto, .cartao').forEach((el) => {
      el.addEventListener('pointerenter', () => { el.style.transition = 'transform .15s ease-out, border-color .3s'; });
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        el.style.transform = `perspective(50rem) rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 5).toFixed(2)}deg) translateY(-2px)`;
      });
      el.addEventListener('pointerleave', () => { el.style.transition = 'transform .5s cubic-bezier(.2,.7,.2,1), border-color .3s'; el.style.transform = ''; });
    });
  }

  // luz que segue o mouse (abertura e cartões)
  const abertura = document.querySelector('.abertura');
  const luz = document.querySelector('.luz-mouse');
  abertura?.addEventListener('pointermove', (e) => {
    const r = abertura.getBoundingClientRect();
    luz.style.setProperty('--mx', e.clientX - r.left + 'px');
    luz.style.setProperty('--my', e.clientY - r.top + 'px');
  });
  document.querySelectorAll('.com-luz').forEach((el) => el.addEventListener('pointermove', (e) => {
    const r = el.getBoundingClientRect();
    el.style.setProperty('--mx', e.clientX - r.left + 'px');
    el.style.setProperty('--my', e.clientY - r.top + 'px');
  }));

  // números contando
  document.querySelectorAll('[data-contar]').forEach((el) => {
    const alvo = Number(el.dataset.contar), sufixo = el.dataset.sufixo || '';
    quandoVisivel(el, () => {
      // setTimeout e não requestAnimationFrame: em aba escondida o rAF para e o número ficaria em 0.
      const inicio = Date.now(), duracao = 1200;
      const passo = () => {
        const t = Math.min((Date.now() - inicio) / duracao, 1);
        el.textContent = Math.round(alvo * (1 - Math.pow(1 - t, 3))) + sufixo;
        if (t < 1) setTimeout(passo, 30);
      };
      passo();
    });
  });

  // telas dos produtos trocando sozinhas enquanto o cartão está na tela
  document.querySelectorAll('.produto-tela').forEach((caixa, n) => {
    const imgs = [...caixa.querySelectorAll('img')];
    const pontos = [...caixa.querySelectorAll('.pontos i')];
    if (imgs.length < 2) return;
    let atual = 0, timer = null, parado = false;
    const carregar = () => imgs.forEach((img) => { if (img.dataset.src) { img.src = img.dataset.src; delete img.dataset.src; } });
    const ir = (i) => {
      imgs[atual].classList.remove('ativa'); pontos[atual]?.classList.remove('ativo');
      atual = i % imgs.length;
      imgs[atual].classList.add('ativa'); pontos[atual]?.classList.add('ativo');
    };
    const ligar = () => { if (!timer && !parado) timer = setInterval(() => ir(atual + 1), 3800); };
    const desligar = () => { clearInterval(timer); timer = null; };
    caixa.addEventListener('mouseenter', () => { parado = true; desligar(); });
    caixa.addEventListener('mouseleave', () => { parado = false; ligar(); });
    new IntersectionObserver((es) => es.forEach((e) => {
      if (e.isIntersecting) { carregar(); setTimeout(ligar, n % 2 ? 1900 : 0); } else desligar();
    }), { threshold: 0.3 }).observe(caixa);
  });

  // terminal digitando quando aparece
  const terminal = document.querySelector('[data-terminal]');
  if (terminal) {
    const linhas = [...terminal.children].map((s) => ({ classe: s.className, texto: s.textContent }));
    terminal.innerHTML = '';
    quandoVisivel(terminal, async () => {
      const espera = (ms) => new Promise((r) => setTimeout(r, ms));
      for (const l of linhas) {
        const span = document.createElement('span');
        span.className = l.classe;
        terminal.appendChild(span);
        terminal.appendChild(document.createTextNode('\n'));
        if (l.classe === 'cmd') {
          span.classList.add('digitando');
          for (const letra of l.texto) { span.textContent += letra; await espera(28 + Math.random() * 40); }
          await espera(350);
          span.classList.remove('digitando');
        } else {
          await espera(l.classe === 'ok' ? 500 : 250);
          span.textContent = l.texto;
        }
      }
      const fim = document.createElement('span');
      fim.className = 'cmd digitando';
      fim.textContent = '$';
      terminal.appendChild(fim);
    }, '0px 0px -20% 0px');
  }
})();

// "Carregar mais projetos": mostra os cartões escondidos e leva o foco pro primeiro novo.
(function () {
  var botao = document.querySelector('[data-mais-projetos]');
  if (!botao) return;
  botao.addEventListener('click', function () {
    var extras = document.querySelectorAll('.projeto-extra[hidden]');
    extras.forEach(function (el, i) {
      el.hidden = false;
      el.style.setProperty('--atraso', (i * 70) + 'ms');
      void el.offsetWidth; // aplica o estado inicial antes de animar
      el.classList.add('visivel');
    });
    botao.parentNode.remove();
    var primeiro = extras[0] && extras[0].querySelector('a');
    if (primeiro) primeiro.focus({ preventScroll: true });
  });
})();

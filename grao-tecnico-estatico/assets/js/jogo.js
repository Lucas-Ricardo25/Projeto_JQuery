// Jogo escondido (Cobrinha do Grão) + aviso de queda do sistema.
$(function () {
  var $modal = $('#modal-jogo'), cv = document.getElementById('tela'), c = cv.getContext('2d');
  var N = 20, S = cv.width / N, cobra, dir, prox, grao, pontos = 0, timer = null, recorde = 0;
  try { recorde = +localStorage.getItem('gt_recorde') || 0; } catch (e) {}
  var DIRS = { cima: [0, -1], baixo: [0, 1], esq: [-1, 0], dir: [1, 0] };

  function sorteia() {
    do { grao = { x: Math.floor(Math.random() * N), y: Math.floor(Math.random() * N) }; }
    while (cobra.some(function (s) { return s.x === grao.x && s.y === grao.y; }));
  }
  function novo() {
    cobra = [{ x: 10, y: 10 }, { x: 9, y: 10 }, { x: 8, y: 10 }];
    dir = prox = DIRS.dir; pontos = 0; sorteia(); placar(); desenha();
  }
  function placar() { $('#pontos').text(pontos); $('#recorde').text(recorde); }
  function desenha() {
    c.clearRect(0, 0, cv.width, cv.height);
    c.fillStyle = '#e8564a'; c.beginPath(); c.arc(grao.x * S + S / 2, grao.y * S + S / 2, S / 2 - 2, 0, 7); c.fill();
    c.fillStyle = '#c9a227'; c.beginPath(); c.arc(grao.x * S + S / 2, grao.y * S + S / 2, S / 4, 0, 7); c.fill();
    cobra.forEach(function (s, i) { c.fillStyle = i ? '#2fa866' : '#0b3d2e'; c.fillRect(s.x * S + 1, s.y * S + 1, S - 2, S - 2); });
  }
  function passo() {
    dir = prox;
    var h = { x: cobra[0].x + dir[0], y: cobra[0].y + dir[1] };
    if (h.x < 0 || h.y < 0 || h.x >= N || h.y >= N || cobra.some(function (s) { return s.x === h.x && s.y === h.y; })) return fim();
    cobra.unshift(h);
    if (h.x === grao.x && h.y === grao.y) { pontos++; sorteia(); } else cobra.pop();
    placar(); desenha();
  }
  function fim() {
    clearInterval(timer); timer = null;
    if (pontos > recorde) { recorde = pontos; try { localStorage.setItem('gt_recorde', recorde); } catch (e) {} }
    placar(); $('#iniciar-jogo').text('Jogar de novo');
  }
  function iniciar() { clearInterval(timer); novo(); $('#iniciar-jogo').text('Reiniciar'); timer = setInterval(passo, 110); }
  function virar(d) { if (d[0] !== -dir[0] || d[1] !== -dir[1]) prox = d; }

  function abrir() { $modal.prop('hidden', false); novo(); $('#iniciar-jogo').text('Iniciar'); }
  function fechar() { fim(); $modal.prop('hidden', true); }
  window.abrirJogo = abrir;

  $('#iniciar-jogo').click(iniciar);
  $('#fechar-jogo').click(fechar);
  $('#abrir-jogo, #jogar-queda').click(abrir);
  $('.direcional button').click(function () { virar(DIRS[$(this).data('d')]); });

  // Teclado: setas/WASD no jogo e palavra secreta "jogar"
  var buffer = '';
  $(document).keydown(function (ev) {
    var k = ev.key.toLowerCase(), mapa = { arrowup: 'cima', w: 'cima', arrowdown: 'baixo', s: 'baixo', arrowleft: 'esq', a: 'esq', arrowright: 'dir', d: 'dir' };
    if (!$modal.prop('hidden')) {
      if (k === 'escape') return fechar();
      if (mapa[k]) { ev.preventDefault(); virar(DIRS[mapa[k]]); }
      return;
    }
    if ($(ev.target).is('input,select,textarea')) return;
    buffer = (buffer + k).slice(-5);
    if (buffer === 'jogar') { buffer = ''; abrir(); }
  });

  // Segredo: 5 cliques na logo (o clique simples ainda leva à página inicial)
  var cliques = 0, t;
  $('#logo').click(function (ev) {
    ev.preventDefault(); var href = this.href; cliques++; clearTimeout(t);
    if (cliques >= 5) { cliques = 0; return abrir(); }
    t = setTimeout(function () { cliques = 0; window.location.href = href; }, 650);
  });

  // Detecção de queda do sistema (AJAX para ping.php + eventos online/offline)
  var caiu = false, $b = $('#banner-queda');
  function queda() { if (caiu) return; caiu = true; $b.removeClass('volta').prop('hidden', false); $('#texto-queda').text('O sistema parece estar fora do ar. Enquanto ele não volta, que tal um jogo?'); $('#jogar-queda').show(); }
  function volta() {
    if (!caiu) return; caiu = false;
    $b.addClass('volta'); $('#texto-queda').text('Sistema de volta! Você já pode continuar.'); $('#jogar-queda').hide();
    setTimeout(function () { $b.prop('hidden', true); }, 4000);
  }
  function checar() { $.ajax({ url: 'ping.php', cache: false, timeout: 4000 }).done(volta).fail(queda); }
  window.addEventListener('offline', queda);
  window.addEventListener('online', checar);
  if (/^https?:/.test(location.protocol)) setInterval(checar, 15000);
});

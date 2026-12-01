// SIMULAÇÃO do PHP para testes sem servidor: usa localStorage (cadastros) e sessionStorage (sessão).
// Na versão real, esse papel é do PHP (resultado.php, login.php, boas-vindas.php).
var CURSOS = {
  'PHP': 'Back-end web: lógica de servidor, formulários, sessões e APIs com PHP.',
  'Python': 'Linguagem versátil para automação, análise de dados e inteligência artificial.',
  'JavaScript': 'A linguagem da web: interatividade no navegador, jQuery e Node.js.',
  'Java': 'Programação orientada a objetos para sistemas corporativos e apps Android.'
};
$(function () {
  function ler(st, k, pad) { try { return JSON.parse(st.getItem(k)) || pad; } catch (e) { return pad; } }
  function gravar(st, k, v) { st.setItem(k, JSON.stringify(v)); }
  function hash(s) { return btoa(unescape(encodeURIComponent('gt::' + s))); } // só simulação!
  var sessao = ler(sessionStorage, 'gt_sessao', null);

  // Cabeçalho conforme o estado de login
  $('.so-logado').toggle(!!sessao); $('.so-visitante').toggle(!sessao);
  $('#sair').click(function (e) { e.preventDefault(); sessionStorage.removeItem('gt_sessao'); location.href = 'index.html'; });
  $('#ano').text(new Date().getFullYear());

  // "resultado.php": revalida no "servidor" e grava
  $('#form-inscricao').submit(function (event) {
    if (event.isDefaultPrevented()) return;           // validação jQuery já barrou
    event.preventDefault();
    var d = { nome: $.trim($('#nome').val()), email: $.trim($('#email').val()), idade: $('#idade').val(), curso: $('#curso').val() };
    var senha = $('#senha').val(), erros = [], lista = ler(localStorage, 'gt_usuarios', []);
    if (d.nome.length < 5 || d.nome.indexOf(' ') < 0) erros.push('Informe o nome completo.');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email)) erros.push('Informe um e-mail válido.');
    if (!/^\d+$/.test(d.idade) || d.idade < 14 || d.idade > 99) erros.push('Informe uma idade válida (14 a 99).');
    if (!CURSOS[d.curso]) erros.push('Selecione um curso válido.');
    if (senha.length < 6) erros.push('A senha deve ter ao menos 6 caracteres.');
    if (!erros.length && lista.some(function (u) { return u.email.toLowerCase() === d.email.toLowerCase(); })) erros.push('Este e-mail já está cadastrado. Faça login.');
    if (!erros.length) {
      d.idade = +d.idade; lista.push($.extend({ senha: hash(senha) }, d)); gravar(localStorage, 'gt_usuarios', lista);
      gravar(sessionStorage, 'gt_sessao', d);
    }
    gravar(sessionStorage, 'gt_resultado', { erros: erros, dados: d });
    location.href = 'resultado.html';
  });

  // Página resultado.html
  if ($('#conteudo-resultado').length) {
    var r = ler(sessionStorage, 'gt_resultado', null), $c = $('#conteudo-resultado');
    if (!r) { location.href = 'index.html'; return; }
    if (r.erros.length) {
      $c.append('<h1>Não foi possível concluir</h1>');
      var $ul = $('<ul class="lista-erros"></ul>'); $.each(r.erros, function (i, t) { $ul.append($('<li>').text(t)); });
      $c.append($ul, '<a class="btn" href="index.html#inscricao">Voltar ao formulário</a>');
    } else {
      $c.append('<div class="check">✓</div><h1>Inscrição realizada com sucesso!</h1><p>Confira os dados recebidos:</p>');
      var $t = $('<table class="dados"></table>');
      $.each([['Nome', r.dados.nome], ['E-mail', r.dados.email], ['Idade', r.dados.idade + ' anos'], ['Curso', r.dados.curso]], function (i, l) {
        $t.append($('<tr>').append($('<th>').text(l[0]), $('<td>').text(l[1])));
      });
      $c.append($t, '<a class="btn" href="boas-vindas.html">Ir para minha área</a>');
    }
  }

  // "login.php"
  $('#form-login').submit(function (event) {
    if (event.isDefaultPrevented()) return;
    event.preventDefault();
    var email = $.trim($('#email').val()), senha = $('#senha').val();
    var u = ler(localStorage, 'gt_usuarios', []).filter(function (x) { return x.email.toLowerCase() === email.toLowerCase(); })[0];
    if (u && u.senha === hash(senha)) {
      gravar(sessionStorage, 'gt_sessao', { nome: u.nome, email: u.email, idade: u.idade, curso: u.curso });
      location.href = 'boas-vindas.html';
    } else {
      $('#mensagem').removeClass('info ok').addClass('erro').hide().text('E-mail ou senha incorretos.').fadeIn(200);
    }
  });

  // "boas-vindas.php"
  if ($('#boas-vindas').length) {
    if (!sessao) { location.href = 'login.html'; return; }
    var h = new Date().getHours(), s = h < 12 ? 'Bom dia' : (h < 18 ? 'Boa tarde' : 'Boa noite');
    $('#saud').text(s + ', ' + sessao.nome.split(' ')[0] + '! 🌱');
    $('.v-curso').text(sessao.curso); $('#v-desc').text(CURSOS[sessao.curso] || '');
    $('#v-dados').text(sessao.nome + ' • ' + sessao.email + ' • ' + sessao.idade + ' anos');
  }
});

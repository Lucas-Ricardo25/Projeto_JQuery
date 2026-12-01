// Interações com jQuery: eventos click, keyup/input, change, submit, mouseenter/mouseleave, on() e this.
$(document).ready(function () {

  var $msg = $('#mensagem');
  function aviso(texto, tipo) {
    $msg.removeClass('info ok erro').addClass(tipo || 'info').hide().text(texto).fadeIn(200);
  }

  // click(): botão Limpar
  $('#limpar').click(function () {
    $('#form-inscricao')[0].reset();
    $('#form-inscricao .invalido').removeClass('invalido');
    $('#info-curso').slideUp(150);
    aviso('Formulário limpo. Pode começar de novo!', 'info');
  });

  // keyup()/input: acompanha o nome enquanto digita
  $('#nome').on('keyup input', function () {
    var nome = $.trim($(this).val());
    if (nome === '') return aviso('Digite seu nome completo para começar.', 'info');
    var partes = nome.split(/\s+/);
    aviso('Olá, ' + partes[0] + '! ' + (partes.length < 2 ? 'Falta o sobrenome.' : 'Nome completo, ótimo!'), 'info');
  });

  // change(): curso escolhido (atualiza mensagem sem recarregar a página)
  $('#curso').change(function () {
    var curso = $(this).val();
    var desc = $(this).find('option:selected').data('desc');
    $(this).removeClass('invalido');
    if (!curso) { $('#info-curso').slideUp(150); return aviso('Selecione um curso.', 'info'); }
    $('#info-curso').hide().text(desc).slideDown(200);
    aviso('Curso escolhido: ' + curso + '. Ótima escolha!', 'ok');
  });

  // submit(): valida os campos antes de enviar ao PHP
  $('#form-inscricao').submit(function (event) {
    var nome = $.trim($('#nome').val()), email = $.trim($('#email').val()),
        idade = parseInt($('#idade').val(), 10), curso = $('#curso').val(), senha = $('#senha').val();
    var erros = [];
    $(this).find('input,select').removeClass('invalido');
    if (nome.split(/\s+/).length < 2 || nome.length < 5) { erros.push('o nome completo'); $('#nome').addClass('invalido'); }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { erros.push('um e-mail válido'); $('#email').addClass('invalido'); }
    if (isNaN(idade) || idade < 14 || idade > 99) { erros.push('a idade (14 a 99)'); $('#idade').addClass('invalido'); }
    if (!curso) { erros.push('o curso'); $('#curso').addClass('invalido'); }
    if (senha.length < 6) { erros.push('uma senha de 6+ caracteres'); $('#senha').addClass('invalido'); }
    if (erros.length) {
      event.preventDefault();
      aviso('Verifique: ' + erros.join(', ') + '.', 'erro');
    }
  });

  // submit(): login
  $('#form-login').submit(function (event) {
    if ($.trim($('#email').val()) === '' || $('#senha').val() === '') {
      event.preventDefault();
      aviso('Preencha e-mail e senha.', 'erro');
    }
  });

  // click(): mostrar/ocultar senha (usa this)
  $('.ver-senha').click(function () {
    var $alvo = $($(this).data('alvo')), mostrar = $alvo.attr('type') === 'password';
    $alvo.attr('type', mostrar ? 'text' : 'password');
    $(this).text(mostrar ? 'ocultar' : 'mostrar');
  });

  // mouseenter()/mouseleave(): destaque nos cards
  $('.card-curso').mouseenter(function () { $(this).addClass('hover'); })
                  .mouseleave(function () { $(this).removeClass('hover'); });
});

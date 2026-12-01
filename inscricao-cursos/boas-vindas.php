<?php
require_once __DIR__ . '/includes/funcoes.php';
exigir_login();
$u = usuario_logado();
$titulo = 'Boas-vindas'; include 'includes/header.php';
$h = (int)date('G'); $saud = $h < 12 ? 'Bom dia' : ($h < 18 ? 'Boa tarde' : 'Boa noite');
$primeiro = explode(' ', $u['nome'])[0];
?>
<main>
<section class="hero hero-curto"><div class="container">
  <span class="selo">Área do aluno</span>
  <h1><?= $saud ?>, <?= e($primeiro) ?>! 🌱</h1>
  <p>Que bom ter você no Grão Técnico. Sua inscrição no curso de <strong><?= e($u['curso']) ?></strong> está confirmada.</p>
</div></section>

<section class="secao"><div class="container">
  <div class="grade">
    <article class="card-curso destaque"><h3>Seu curso</h3><p><?= e(CURSOS[$u['curso']] ?? '') ?></p><span class="tag"><?= e($u['curso']) ?></span></article>
    <article class="card-curso"><h3>Seus dados</h3><p><?= e($u['nome']) ?><br><?= e($u['email']) ?><br><?= e($u['idade']) ?> anos</p></article>
    <article class="card-curso"><h3>Próximos passos</h3>
      <ol class="passos-lista"><li>Aguarde o contato da secretaria</li><li>Separe seus documentos</li><li>Prepare o computador para a primeira aula</li></ol></article>
  </div>
  <h2 class="titulo-secao" style="margin-top:40px">Seu progresso inicial</h2>
  <div class="progresso"><div class="barra-prog" style="width:25%">25%</div></div>
  <p class="pequeno">Inscrição concluída. Faltam: confirmação de matrícula, material didático e início das aulas.</p>
  <div class="cartao dica"><h3>Segredo da casa</h3>
    <p>Dizem que a logo do Grão Técnico guarda um segredo. Clique nela 5 vezes seguidas... ou digite <b>jogar</b> em qualquer tela.</p>
    <button type="button" class="btn btn-outline" id="abrir-jogo">Jogar agora</button></div>
</div></section>
</main>
<?php include 'includes/footer.php'; ?>

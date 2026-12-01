<?php $titulo = 'Inscrição em Cursos de Programação'; include 'includes/header.php'; ?>
<main>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-texto">
      <span class="selo">Matrículas abertas</span>
      <h1>Inscrição em Cursos de Programação</h1>
      <p>Aprenda na prática, com professores do mercado, e plante a semente da sua carreira em tecnologia. Faça sua inscrição em poucos minutos.</p>
      <ul class="beneficios">
        <li>Aulas práticas e projetos reais</li>
        <li>Certificado reconhecido</li>
        <li>Turmas manhã, tarde e noite</li>
      </ul>
    </div>

    <div class="cartao" id="inscricao">
      <h2>Faça sua inscrição</h2>
      <form id="form-inscricao" action="resultado.php" method="POST" novalidate>
        <div class="campo"><label for="nome">Nome completo</label>
          <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" autocomplete="name"></div>
        <div class="campo"><label for="email">E-mail</label>
          <input type="email" id="email" name="email" placeholder="voce@exemplo.com" autocomplete="email"></div>
        <div class="linha">
          <div class="campo"><label for="idade">Idade</label>
            <input type="number" id="idade" name="idade" min="14" max="99" placeholder="Ex.: 18"></div>
          <div class="campo"><label for="curso">Curso</label>
            <select id="curso" name="curso">
              <option value="">Selecione</option>
              <?php foreach (CURSOS as $c => $d): ?>
                <option value="<?= e($c) ?>" data-desc="<?= e($d) ?>"><?= e($c) ?></option>
              <?php endforeach; ?>
            </select></div>
        </div>
        <div class="campo"><label for="senha">Crie uma senha (para entrar depois)</label>
          <div class="senha-box"><input type="password" id="senha" name="senha" placeholder="Mínimo de 6 caracteres" autocomplete="new-password">
          <button type="button" class="ver-senha" data-alvo="#senha">mostrar</button></div></div>

        <div id="info-curso" class="info-curso" hidden></div>
        <p id="mensagem" class="mensagem info" aria-live="polite">Preencha os campos para se inscrever.</p>

        <div class="acoes">
          <button type="button" class="btn btn-outline" id="limpar">Limpar</button>
          <button type="submit" class="btn">Enviar inscrição</button>
        </div>
        <p class="pequeno centro">Já tem cadastro? <a href="login.php">Entrar</a></p>
      </form>
    </div>
  </div>
</section>

<section class="secao" id="cursos">
  <div class="container">
    <h2 class="titulo-secao">Tipos de cursos</h2>
    <p class="sub-secao">Escolha a área que combina com você. Os cursos de programação já estão com inscrições abertas.</p>
    <div class="grade">
      <?php
      $tipos = [
        ['Programação', 'PHP, Python, JavaScript e Java', 'Presencial • EAD', true],
        ['Desenvolvimento de Sistemas', 'Curso técnico completo, do algoritmo ao deploy', 'Presencial', false],
        ['Redes de Computadores', 'Infraestrutura, servidores e conectividade', 'Presencial • Semipresencial', false],
        ['Dados e Inteligência Artificial', 'Análise, visualização e aprendizado de máquina', 'EAD', false],
        ['Design Digital', 'Interfaces, UX e identidade visual', 'Presencial • EAD', false],
        ['Cibersegurança', 'Proteção de sistemas e boas práticas', 'EAD • Semipresencial', false],
      ];
      foreach ($tipos as $t): ?>
        <article class="card-curso <?= $t[3] ? 'destaque' : '' ?>">
          <h3><?= e($t[0]) ?></h3>
          <p><?= e($t[1]) ?></p>
          <span class="tag"><?= e($t[2]) ?></span>
          <?= $t[3] ? '<a class="link-card" href="#inscricao">Inscreva-se →</a>' : '<span class="breve">Em breve</span>' ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="secao claro" id="como-funciona">
  <div class="container">
    <h2 class="titulo-secao">Como funciona</h2>
    <div class="passos">
      <div><span class="num">1</span><h3>Inscreva-se</h3><p>Preencha o formulário com seus dados e escolha o curso.</p></div>
      <div><span class="num">2</span><h3>Confirme</h3><p>Você recebe a confirmação na hora e acessa sua área do aluno.</p></div>
      <div><span class="num">3</span><h3>Comece a crescer</h3><p>Acesse trilhas, materiais e acompanhe seu progresso.</p></div>
    </div>
  </div>
</section>
</main>
<?php include 'includes/footer.php'; ?>

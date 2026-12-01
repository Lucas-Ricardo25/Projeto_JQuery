<?php
require_once __DIR__ . '/includes/funcoes.php';
if (usuario_logado()) { header('Location: boas-vindas.php'); exit; }
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? ''); $senha = $_POST['senha'] ?? '';
    $u = $email !== '' ? buscar_usuario($email) : null;
    if ($u && password_verify($senha, $u['senha'])) { iniciar_sessao($u); header('Location: boas-vindas.php'); exit; }
    $erro = 'E-mail ou senha incorretos.';
}
$titulo = 'Entrar'; include 'includes/header.php';
?>
<main class="secao"><div class="container estreito">
  <div class="cartao">
    <h1>Entrar na minha conta</h1>
    <form id="form-login" method="POST" novalidate>
      <div class="campo"><label for="email">E-mail</label><input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="campo"><label for="senha">Senha</label>
        <div class="senha-box"><input type="password" id="senha" name="senha"><button type="button" class="ver-senha" data-alvo="#senha">mostrar</button></div></div>
      <p id="mensagem" class="mensagem <?= $erro ? 'erro' : 'info' ?>"><?= $erro ? e($erro) : 'Informe seu e-mail e senha.' ?></p>
      <div class="acoes"><button type="submit" class="btn">Entrar</button></div>
      <p class="pequeno centro">Ainda não tem conta? <a href="index.php#inscricao">Inscreva-se</a></p>
    </form>
  </div>
</div></main>
<?php include 'includes/footer.php'; ?>

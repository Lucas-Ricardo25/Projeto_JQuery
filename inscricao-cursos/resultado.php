<?php
require_once __DIR__ . '/includes/funcoes.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$nome  = trim($_POST['nome']  ?? '');
$email = trim($_POST['email'] ?? '');
$idade = trim($_POST['idade'] ?? '');
$curso = trim($_POST['curso'] ?? '');
$senha = $_POST['senha'] ?? '';

// Validação no servidor (a do navegador pode ser ignorada)
$erros = [];
if (strlen($nome) < 5 || !str_contains($nome, ' ')) $erros[] = 'Informe o nome completo.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $erros[] = 'Informe um e-mail válido.';
if (!ctype_digit($idade) || $idade < 14 || $idade > 99) $erros[] = 'Informe uma idade válida (14 a 99).';
if (!array_key_exists($curso, CURSOS))              $erros[] = 'Selecione um curso válido.';
if (strlen($senha) < 6)                             $erros[] = 'A senha deve ter ao menos 6 caracteres.';
if (!$erros && buscar_usuario($email))              $erros[] = 'Este e-mail já está cadastrado. Faça login.';

if (!$erros) {
    $novo = ['nome' => $nome, 'email' => $email, 'idade' => (int)$idade, 'curso' => $curso,
             'senha' => password_hash($senha, PASSWORD_DEFAULT), 'criado_em' => date('c')];
    $lista = usuarios(); $lista[] = $novo; salvar_usuarios($lista);
    iniciar_sessao($novo);
}
$titulo = 'Resultado da inscrição';
include 'includes/header.php';
?>
<main class="secao"><div class="container estreito">
<?php if ($erros): ?>
  <div class="cartao">
    <h1>Não foi possível concluir</h1>
    <ul class="lista-erros"><?php foreach ($erros as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
    <a class="btn" href="index.php#inscricao">Voltar ao formulário</a>
  </div>
<?php else: ?>
  <div class="cartao">
    <div class="check">✓</div>
    <h1>Inscrição realizada com sucesso!</h1>
    <p>Confira os dados recebidos:</p>
    <table class="dados">
      <tr><th>Nome</th><td><?= e($nome) ?></td></tr>
      <tr><th>E-mail</th><td><?= e($email) ?></td></tr>
      <tr><th>Idade</th><td><?= e($idade) ?> anos</td></tr>
      <tr><th>Curso</th><td><?= e($curso) ?></td></tr>
    </table>
    <a class="btn" href="boas-vindas.php">Ir para minha área</a>
  </div>
<?php endif; ?>
</div></main>
<?php include 'includes/footer.php'; ?>

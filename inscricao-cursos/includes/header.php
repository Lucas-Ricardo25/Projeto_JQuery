<?php require_once __DIR__ . '/funcoes.php'; $logado = usuario_logado(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'Início') ?> | Grão Técnico</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topo">
  <div class="container barra">
    <a class="logo" id="logo" href="index.php" title="Grão Técnico">
      <svg width="30" height="30" viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="16" fill="#1b7a4a"/><path d="M16 25v-9m0 0c0-4 3-7 8-7 0 5-3 7-8 7zm0 2c0-3-2-5-6-5 0 4 2 5 6 5z" fill="none" stroke="#d9f5e3" stroke-width="2" stroke-linecap="round"/></svg>
      <span>Grão<b>Técnico</b></span>
    </a>
    <nav>
      <a href="index.php#cursos">Cursos</a>
      <a href="index.php#como-funciona">Como funciona</a>
      <?php if ($logado): ?>
        <a href="boas-vindas.php">Minha área</a>
        <a class="btn btn-sm btn-outline" href="logout.php">Sair</a>
      <?php else: ?>
        <a href="login.php">Entrar</a>
        <a class="btn btn-sm" href="index.php#inscricao">Inscreva-se</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

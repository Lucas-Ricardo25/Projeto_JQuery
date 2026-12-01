<?php
// Funções comuns: sessão, "banco" em arquivo JSON (sem banco de dados) e catálogo de cursos.
session_start();
const ARQ_USUARIOS = __DIR__ . '/../data/usuarios.json';

const CURSOS = [
    'PHP'        => 'Back-end web: lógica de servidor, formulários, sessões e APIs com PHP.',
    'Python'     => 'Linguagem versátil para automação, análise de dados e inteligência artificial.',
    'JavaScript' => 'A linguagem da web: interatividade no navegador, jQuery e Node.js.',
    'Java'       => 'Programação orientada a objetos para sistemas corporativos e apps Android.',
];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function usuarios() {
    if (!is_file(ARQ_USUARIOS)) return [];
    return json_decode(file_get_contents(ARQ_USUARIOS), true) ?: [];
}
function salvar_usuarios($lista) {
    file_put_contents(ARQ_USUARIOS, json_encode($lista, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
}
function buscar_usuario($email) {
    foreach (usuarios() as $u) if (strcasecmp($u['email'], $email) === 0) return $u;
    return null;
}
function usuario_logado() { return $_SESSION['usuario'] ?? null; }
function exigir_login() { if (!usuario_logado()) { header('Location: login.php'); exit; } }
function iniciar_sessao($u) {
    session_regenerate_id(true);
    $_SESSION['usuario'] = ['nome' => $u['nome'], 'email' => $u['email'], 'idade' => $u['idade'], 'curso' => $u['curso']];
}

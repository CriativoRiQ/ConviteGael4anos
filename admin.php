<?php
require __DIR__ . '/lib.php';
$https = (($_SERVER['HTTPS'] ?? '') && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
session_name('convite_adm');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https]);
session_start();
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
$marca = hash('sha256', SENHA_ADMIN); // trocar a senha derruba quem estava logado
$logado = hash_equals($marca, $_SESSION['adm'] ?? '');
$aviso = '';
$acao = $_POST['acao'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf'] ?? '';
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf'], $csrf)) {
        $aviso = 'A página expirou. Tente de novo.';
    } else try {
        if ($acao === 'entrar') {
            $ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
            $senha = $_POST['senha'] ?? '';
            $bloqueado = false;
            $certa = is_string($senha) && hash_equals(SENHA_ADMIN, $senha);
            dados('tentativas', function (array $t) use ($ip, $certa, &$bloqueado) {
                $t = array_filter($t, fn($x) => $x['ate'] > time());
                $bloqueado = ($t[$ip]['n'] ?? 0) >= 8;
                if ($bloqueado) return $t;
                if ($certa) unset($t[$ip]);
                else $t[$ip] = ['n' => ($t[$ip]['n'] ?? 0) + 1, 'ate' => time() + 600];
                return $t;
            });
            if ($bloqueado) $aviso = 'Muitas tentativas. Espere 10 minutos.';
            elseif (!$certa) $aviso = 'Senha incorreta.';
            else {
                session_regenerate_id(true);
                $_SESSION['adm'] = $marca;
                header('Location: admin.php'); exit;
            }
        } elseif ($logado && $acao === 'remover') {
            $id = $_POST['id'] ?? '';
            dados('confirmacoes', fn($l) => array_values(array_filter($l, fn($c) => $c['id'] !== $id)));
            header('Location: admin.php'); exit;
        } elseif ($acao === 'sair') {
            session_destroy();
            header('Location: admin.php'); exit;
        }
    } catch (Throwable $x) { $aviso = $x->getMessage(); }
}

$lista = [];
if ($logado) try { $lista = dados('confirmacoes'); } catch (Throwable $x) { $aviso = $x->getMessage(); }

if ($logado && !$aviso && isset($_GET['baixar'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="confirmacoes-gael.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF"); // acentos corretos no Excel
    fputcsv($o, ['Nome da criança', 'Data', 'Hora'], ';', '"', '');
    foreach ($lista as $c) {
        $n = preg_match('/^[=+\-@]/', $c['nome']) ? "'" . $c['nome'] : $c['nome'];
        fputcsv($o, [$n, date('d/m/Y', $c['em']), date('H:i', $c['em'])], ';', '"', '');
    }
    exit;
}
$chave = fn($n) => function_exists('mb_strtolower') ? mb_strtolower($n, 'UTF-8') : strtolower($n);
$vezes = array_count_values(array_map($chave, array_column($lista, 'nome')));
$csrf = '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Confirmações, festa do Gael</title>
<link rel="icon" href="assets/icone.png">
<link rel="stylesheet" href="assets/estilo.css">
</head>
<body class="adm">
<main>
<?php if (!$logado): ?>
  <form class="entrar" method="post">
    <img src="assets/logo-3d.webp" width="1680" height="1801" alt="Toy Story do Gael, 4 anos">
    <?= $csrf ?><input type="hidden" name="acao" value="entrar">
    <label for="senha">Senha</label>
    <input id="senha" name="senha" type="password" inputmode="numeric" autocomplete="current-password" required autofocus>
    <p id="erro" role="alert"><?= e($aviso) ?></p>
    <button class="botao">Ver confirmações</button>
    <p class="acoes"><a href="./#confirmar">Voltar ao convite</a></p>
  </form>
<?php else: $t = count($lista); ?>
  <header>
    <img src="assets/logo-3d.webp" width="1680" height="1801" alt="">
    <h1>Confirmações da festa</h1>
  </header>
  <?php if ($aviso): ?><p id="erro" role="alert"><?= e($aviso) ?></p><?php endif ?>
  <p class="total"><b><?= $t ?></b> <?= $t === 1 ? 'criança confirmada' : 'crianças confirmadas' ?></p>
  <div class="acoes">
    <?php if ($t): ?><a class="cheio" href="admin.php?baixar=1">Baixar planilha</a><?php endif ?>
    <a href="admin.php">Atualizar</a>
    <a href="./#confirmar">Ver convite</a>
    <form method="post"><?= $csrf ?><button name="acao" value="sair">Sair</button></form>
  </div>
  <?php if (!$t): ?>
  <p class="vazio">Ninguém confirmou ainda. Assim que alguém confirmar pelo link do convite, o nome aparece aqui.</p>
  <?php else: ?>
  <ol class="lista">
    <?php foreach (array_reverse($lista, true) as $i => $c): ?>
    <li>
      <span class="n"><?= $i + 1 ?></span>
      <span class="q"><?= e($c['nome']) ?>
        <small><?= date('d/m/Y \à\s H:i', $c['em']) ?><?php if ($vezes[$chave($c['nome'])] > 1): ?> · <span class="rep">nome repetido</span><?php endif ?></small></span>
      <form method="post" onsubmit="return confirm('Remover esta confirmação?')"><?= $csrf ?>
        <input type="hidden" name="id" value="<?= e($c['id']) ?>">
        <button name="acao" value="remover" aria-label="Remover <?= e($c['nome']) ?>">Remover</button></form>
    </li>
    <?php endforeach ?>
  </ol>
  <?php endif ?>
<?php endif ?>
</main>
</body>
</html>

<?php
require __DIR__ . '/lib.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function responde(int $status, array $r): never {
    http_response_code($status);
    echo json_encode($r, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') responde(405, ['erro' => 'Método inválido.']);

$nome = $_POST['nome'] ?? '';
$id = $_POST['id'] ?? '';
if (!is_string($nome) || !is_string($id)) responde(422, ['erro' => 'Dados inválidos.']);
$nome = trim(preg_replace('/[\s\p{C}]+/u', ' ', $nome) ?? '');
if (!preg_match('/^(?=.*\p{L}).{2,80}$/u', $nome)) responde(422, ['erro' => 'Escreva o nome da criança.']);
if (!preg_match('/^[a-z0-9]{8,40}$/', $id)) responde(422, ['erro' => 'Atualize a página e tente de novo.']);
if (!empty($_POST['site'])) responde(200, ['ok' => true]); // campo invisível, só robôs preenchem

try {
    $cheia = false;
    dados('confirmacoes', function (array $l) use ($nome, $id, &$cheia) {
        if (in_array($id, array_column($l, 'id'), true)) return $l; // reenvio do mesmo clique
        if (count($l) >= 2000) { $cheia = true; return $l; }
        $l[] = ['id' => $id, 'nome' => $nome, 'em' => time()];
        return $l;
    });
    if ($cheia) responde(503, ['erro' => 'A lista está cheia. Fale com a família do Gael.']);
    responde(200, ['ok' => true]);
} catch (Throwable $x) {
    error_log('convite: ' . $x->getMessage());
    responde(500, ['erro' => 'Não conseguimos salvar agora. Tente de novo em instantes.']);
}

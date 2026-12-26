<?php
require __DIR__ . '/config.php';

// Os arquivos de dados são .php e começam com exit: ninguém consegue abri-los pelo navegador.
const TRAVA = "<?php http_response_code(404); exit; ?>\n";

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

/** Lê e, se $muda for informado, altera um arquivo de dados com bloqueio (duas pessoas ao mesmo tempo não se atropelam). */
function dados(string $nome, ?callable $muda = null): array {
    $arq = __DIR__ . "/dados/$nome.php";
    if (!$muda && !is_file($arq)) return [];
    $f = @fopen($arq, $muda ? 'c+' : 'r');
    if (!$f) throw new RuntimeException('Sem permissão de escrita na pasta "dados".');
    flock($f, $muda ? LOCK_EX : LOCK_SH);
    $txt = stream_get_contents($f);
    $lista = [];
    if (strlen($txt) > strlen(TRAVA)) {
        $lista = json_decode(substr($txt, strlen(TRAVA)), true);
        if (!is_array($lista)) throw new RuntimeException('Arquivo de dados danificado.');
    }
    if ($muda) {
        $lista = $muda($lista);
        $novo = TRAVA . json_encode($lista, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        rewind($f);
        if (fwrite($f, $novo) !== strlen($novo)) throw new RuntimeException('Falha ao gravar.');
        ftruncate($f, strlen($novo));
        fflush($f);
    }
    flock($f, LOCK_UN);
    fclose($f);
    return $lista;
}

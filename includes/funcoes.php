<?php
/** Funções utilitárias usadas em todo o sistema. */

function config(string $chave): mixed
{
    global $config;
    return $config[$chave] ?? null;
}

/* ---------- Saída e navegação ---------- */

/** Escapa texto antes de exibir no HTML (proteção contra XSS). */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Monta o endereço de uma página, funcionando em qualquer subpasta do servidor. */
function url(string $caminho = ''): string
{
    static $base = null;

    if ($base === null) {
        $script  = str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME'] ?? ''));
        $raiz    = str_replace('\\', '/', (string) realpath(APP_ROOT));
        $relativo = substr($script, strlen($raiz));          // ex.: /chamados/index.php
        $nomeUrl  = $_SERVER['SCRIPT_NAME'] ?? '';           // ex.: /helpdesk/chamados/index.php
        $base     = substr($nomeUrl, 0, max(0, strlen($nomeUrl) - strlen($relativo)));
        $base     = rtrim($base, '/');
    }

    return $base . '/' . ltrim($caminho, '/');
}

function redirecionar(string $caminho): never
{
    header('Location: ' . url($caminho));
    exit;
}

/** Guarda uma mensagem para ser exibida na próxima página. */
function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function consumir_flash(): array
{
    $mensagens = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensagens;
}

/** Interrompe a execução mostrando uma página de erro. */
function pagina_erro(int $codigo, string $titulo, string $mensagem): never
{
    if (!headers_sent()) {
        http_response_code($codigo);
        header('Content-Type: text/html; charset=utf-8');
    }
    echo '<!doctype html><html lang="pt-br"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($titulo) . '</title>'
       . '<link rel="stylesheet" href="' . e(url('assets/vendor/bootstrap/css/bootstrap.min.css')) . '"></head>'
       . '<body class="bg-light"><main class="container py-5 text-center">'
       . '<p class="display-4 text-secondary">' . $codigo . '</p>'
       . '<h1 class="h3">' . e($titulo) . '</h1><p class="text-muted">' . e($mensagem) . '</p>'
       . '<a class="btn btn-primary" href="' . e(url('dashboard.php')) . '">Voltar ao início</a>'
       . '</main></body></html>';
    exit;
}

function nao_encontrado(): never
{
    pagina_erro(404, 'Registro não encontrado', 'O item solicitado não existe ou você não tem acesso a ele.');
}

/** Ações que alteram dados só podem ser chamadas por POST. */
function exigir_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        pagina_erro(405, 'Método não permitido', 'Esta ação só pode ser feita pelos botões do sistema.');
    }
}

function eh_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/* ---------- Entrada de dados ---------- */

/** Lê um campo de texto de $_GET ou $_POST, ignorando valores que não sejam texto. */
function texto(array $fonte, string $chave): string
{
    $valor = $fonte[$chave] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

/** Lê um número inteiro positivo; retorna 0 se for inválido. */
function inteiro(array $fonte, string $chave): int
{
    $valor = texto($fonte, $chave);
    return ctype_digit($valor) && strlen($valor) < 10 ? (int) $valor : 0;
}

/** Retorna o valor somente se estiver na lista de opções permitidas. */
function opcao(array $fonte, string $chave, array $permitidos): string
{
    $valor = texto($fonte, $chave);
    return in_array($valor, $permitidos, true) ? $valor : '';
}

function data_valida(string $data): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $data);
    return $d !== false && $d->format('Y-m-d') === $data;
}

/** Valida um texto obrigatório/opcional com tamanho máximo, acumulando os erros. */
function validar_texto(array &$erros, string $campo, string $rotulo, string $valor, int $max, bool $obrigatorio = true): void
{
    if ($valor === '') {
        if ($obrigatorio) {
            $erros[$campo] = "Informe o campo {$rotulo}.";
        }
    } elseif (mb_strlen($valor) > $max) {
        $erros[$campo] = "O campo {$rotulo} aceita no máximo {$max} caracteres.";
    }
}

/** Prepara um termo para uso em LIKE, tratando os curingas digitados. */
function termo_like(string $termo): string
{
    return '%' . addcslashes($termo, '%_\\') . '%';
}

/* ---------- Formatação ---------- */

function formatar_data(?string $data, string $formato = 'd/m/Y'): string
{
    return $data ? date($formato, strtotime($data)) : '—';
}

function formatar_data_hora(?string $data): string
{
    return formatar_data($data, 'd/m/Y H:i');
}

function formatar_moeda(mixed $valor): string
{
    return $valor === null || $valor === '' ? '—' : 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function formatar_horas(mixed $horas): string
{
    return $horas === null ? '—' : number_format((float) $horas, 1, ',', '.') . ' h';
}

function percentual(int $parte, int $total): int
{
    return $total > 0 ? (int) round($parte * 100 / $total) : 0;
}

function badge(string $texto, string $cor): string
{
    return '<span class="badge text-bg-' . $cor . '">' . e($texto) . '</span>';
}

function badge_status(string $status): string
{
    $cores = [
        'Aberto' => 'primary', 'Em andamento' => 'info', 'Aguardando' => 'warning',
        'Resolvido' => 'success', 'Cancelado' => 'secondary',
        'Em uso' => 'success', 'Em estoque' => 'info', 'Em manutenção' => 'warning', 'Baixado' => 'secondary',
    ];
    return badge($status, $cores[$status] ?? 'secondary');
}

function badge_prioridade(string $prioridade): string
{
    $cores = ['Baixa' => 'light', 'Média' => 'secondary', 'Alta' => 'warning', 'Crítica' => 'danger'];
    return badge($prioridade, $cores[$prioridade] ?? 'secondary');
}

function badge_ativo(mixed $ativo): string
{
    return $ativo ? badge('Ativo', 'success') : badge('Inativo', 'secondary');
}

/* ---------- Componentes de formulário ---------- */

/** Gera as <option> de um select a partir de um array [valor => rótulo]. */
function opcoes_select(array $opcoes, mixed $selecionado = ''): string
{
    $html = '';
    foreach ($opcoes as $valor => $rotulo) {
        $marcado = (string) $valor === (string) $selecionado ? ' selected' : '';
        $html .= '<option value="' . e($valor) . '"' . $marcado . '>' . e($rotulo) . '</option>';
    }
    return $html;
}

/** Converte uma lista simples em [valor => valor] para usar em selects. */
function lista_para_opcoes(array $lista): array
{
    return array_combine($lista, $lista);
}

function classe_erro(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? ' is-invalid' : '';
}

function mensagem_erro(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? '<div class="invalid-feedback">' . e($erros[$campo]) . '</div>' : '';
}

/** Botão de exclusão: formulário POST com token CSRF e confirmação. */
function botao_excluir(string $acao, int $id, string $descricao, string $rotulo = ''): string
{
    return '<form method="post" action="' . e(url($acao)) . '" class="d-inline" data-confirmar="'
        . e("Excluir {$descricao}? Esta ação não pode ser desfeita.") . '">'
        . campo_csrf()
        . '<input type="hidden" name="id" value="' . $id . '">'
        . '<button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir" aria-label="Excluir">'
        . '<i class="bi bi-trash"></i>' . ($rotulo !== '' ? ' ' . e($rotulo) : '') . '</button></form>';
}

/* ---------- Paginação ---------- */

function paginar(int $total): array
{
    $porPagina = (int) config('itens_por_pagina');
    $paginas = max(1, (int) ceil($total / $porPagina));
    $atual = min(max(1, inteiro($_GET, 'pagina')), $paginas);

    return [
        'total'  => $total,
        'paginas' => $paginas,
        'atual'  => $atual,
        'limite' => $porPagina,
        'inicio' => ($atual - 1) * $porPagina,
    ];
}

/** Links de página preservando os filtros da URL. */
function links_paginacao(array $p): string
{
    if ($p['paginas'] <= 1) {
        return '';
    }
    $html = '<nav aria-label="Paginação"><ul class="pagination justify-content-center flex-wrap">';
    for ($i = 1; $i <= $p['paginas']; $i++) {
        $consulta = http_build_query(array_merge($_GET, ['pagina' => $i]));
        $ativo = $i === $p['atual'] ? ' active' : '';
        $html .= '<li class="page-item' . $ativo . '"><a class="page-link" href="?' . e($consulta) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}

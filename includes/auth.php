<?php
/** Autenticação (quem é o usuário) e autorização (o que ele pode fazer). */

/** Hash usado quando o e-mail não existe, para o tempo de resposta ser parecido. */
const HASH_FICTICIO = '$2y$10$P8mLmRVAnT9ymQ9tRtG2uOwKKDupyfjEG9edzodIB0WSSE7OZVzJy';

/**
 * Tenta autenticar. Retorna true em caso de sucesso.
 * Após várias falhas seguidas, a conta é bloqueada temporariamente.
 */
function entrar(string $email, string $senha): bool
{
    $usuario = buscar_um(
        'SELECT id, senha_hash, ativo, tentativas_login,
                (bloqueado_ate IS NOT NULL AND bloqueado_ate > NOW()) AS bloqueado
           FROM usuarios WHERE email = ?',
        [$email]
    );

    $senhaCorreta = password_verify($senha, $usuario['senha_hash'] ?? HASH_FICTICIO);

    if (!$usuario || !$usuario['ativo'] || $usuario['bloqueado']) {
        return false;
    }

    if (!$senhaCorreta) {
        registrar_falha_login((int) $usuario['id'], (int) $usuario['tentativas_login'] + 1);
        return false;
    }

    // Atualiza o hash caso o algoritmo padrão do PHP tenha mudado.
    $hash = $usuario['senha_hash'];
    if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
    }

    consultar(
        'UPDATE usuarios SET senha_hash = ?, tentativas_login = 0, bloqueado_ate = NULL, ultimo_acesso = NOW()
          WHERE id = ?',
        [$hash, $usuario['id']]
    );

    session_regenerate_id(true); // evita fixação de sessão
    unset($_SESSION['csrf']);
    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['impressao'] = impressao_senha($hash);
    $_SESSION['ultima_atividade'] = time();

    return true;
}

function registrar_falha_login(int $id, int $tentativas): void
{
    if ($tentativas >= (int) config('max_tentativas')) {
        $minutos = (int) config('minutos_bloqueio');
        consultar(
            "UPDATE usuarios SET tentativas_login = 0,
                    bloqueado_ate = DATE_ADD(NOW(), INTERVAL {$minutos} MINUTE)
              WHERE id = ?",
            [$id]
        );
    } else {
        consultar('UPDATE usuarios SET tentativas_login = ? WHERE id = ?', [$tentativas, $id]);
    }
}

/** Resumo do hash: se a senha mudar, as sessões antigas deixam de valer. */
function impressao_senha(string $hash): string
{
    return hash('sha256', $hash);
}

/**
 * A cada requisição, confere no banco se o usuário continua ativo.
 * Assim, desativar ou mudar o perfil tem efeito imediato.
 */
function carregar_usuario_da_sessao(): void
{
    $GLOBALS['usuario_atual'] = null;

    if (empty($_SESSION['usuario_id'])) {
        return;
    }

    $usuario = buscar_um(
        'SELECT id, nome, email, perfil, departamento_id, ativo, senha_hash FROM usuarios WHERE id = ?',
        [$_SESSION['usuario_id']]
    );

    if (!$usuario || !$usuario['ativo']
        || !hash_equals(impressao_senha($usuario['senha_hash']), (string) ($_SESSION['impressao'] ?? ''))) {
        encerrar_sessao();
        redirecionar('login.php');
    }

    unset($usuario['senha_hash']);
    $usuario['id'] = (int) $usuario['id'];
    $usuario['departamento_id'] = (int) $usuario['departamento_id'];
    $GLOBALS['usuario_atual'] = $usuario;
}

function usuario(): ?array
{
    return $GLOBALS['usuario_atual'] ?? null;
}

function tem_perfil(string ...$perfis): bool
{
    return usuario() !== null && in_array(usuario()['perfil'], $perfis, true);
}

/** Administradores e técnicos formam a equipe de TI. */
function eh_equipe(): bool
{
    return tem_perfil('admin', 'tecnico');
}

function exigir_login(): void
{
    if (usuario() === null) {
        flash('warning', 'Entre com seu e-mail e senha para continuar.');
        redirecionar('login.php');
    }
}

function exigir_perfil(string ...$perfis): void
{
    exigir_login();
    if (!tem_perfil(...$perfis)) {
        pagina_erro(403, 'Acesso negado', 'Seu perfil não tem permissão para acessar esta página.');
    }
}

/** Regras de força de senha. Retorna a mensagem de erro ou null. */
function erro_senha(string $senha): ?string
{
    if (strlen($senha) < 8 || strlen($senha) > 72
        || !preg_match('/[A-Za-z]/', $senha) || !preg_match('/\d/', $senha)) {
        return 'A senha deve ter de 8 a 72 caracteres, com letras e números.';
    }
    return null;
}

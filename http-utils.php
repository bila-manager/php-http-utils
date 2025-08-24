<?php
/**
 * http-utils.php
 * Conjunto de funções utilitárias para manipulação de requisições HTTP em PHP puro
 */

/**
 * Retorna o protocolo atual (http ou https)
 */
function getProtocol(): string {
    return (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        $_SERVER['SERVER_PORT'] == 443 ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    ) ? 'https' : 'http';
}

/**
 * Redireciona automaticamente para HTTPS se estiver usando HTTP
 */
function forceHttpsRedirect(): void {
    if (getProtocol() === 'http') {
        $httpsUrl = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        header("Location: $httpsUrl", true, 301);
        exit;
    }
}

/**
 * Redireciona para uma URL com status opcional (301, 302, etc.)
 */
function redirect(string $url, int $statusCode = 302): void {
    header("Location: $url", true, $statusCode);
    exit;
}

/**
 * Retorna a URL atual completa
 */
function getCurrentUrl(): string {
    return getProtocol() . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Retorna apenas a base da URL (ex: https://meusite.com)
 */
function getBaseUrl(): string {
    return getProtocol() . '://' . $_SERVER['HTTP_HOST'];
}

/**
 * Retorna o método da requisição atual (GET, POST, etc.)
 */
function getRequestMethod(): string {
    return $_SERVER['REQUEST_METHOD'] ?? 'GET';
}

/**
 * Verifica se a requisição é POST
 */
function isPostRequest(): bool {
    return getRequestMethod() === 'POST';
}

/**
 * Verifica se a requisição é GET
 */
function isGetRequest(): bool {
    return getRequestMethod() === 'GET';
}

/**
 * Verifica se a requisição é AJAX
 */
function isAjaxRequest(): bool {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Retorna um cabeçalho HTTP da requisição (se existir)
 */
function getHeader(string $name): ?string {
    $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
    return $_SERVER[$key] ?? null;
}

/**
 * Retorna o IP do cliente (usuário)
 */
function getClientIp(): string {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Verifica se o referer (origem) da requisição contém uma determinada string
 */
function refererContains(string $value): bool {
    return isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], $value) !== false;
}

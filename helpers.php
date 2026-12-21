<?php
/**
 * helpers.php
 * Funções auxiliares reutilizáveis.
 */

declare(strict_types=1);

if (!function_exists('e')) {
    /**
     * Escapa texto para saída HTML (proteção XSS).
     */
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Gera um token CSRF e guarda-o na sessão.
     */
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_verify')) {
    /**
     * Valida um token CSRF recebido.
     */
    function csrf_verify(?string $token): bool
    {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('flash')) {
    /**
     * Guarda uma mensagem flash na sessão.
     */
    function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }
}

if (!function_exists('get_flashes')) {
    /**
     * Obtém e limpa as mensagens flash.
     */
    function get_flashes(): array
    {
        $flashes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flashes;
    }
}

if (!function_exists('redirect')) {
    /**
     * Redireciona para uma página e termina a execução.
     */
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('unique_filename')) {
    /**
     * Gera um nome único e seguro para um ficheiro.
     */
    function unique_filename(string $originalName): string
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        return bin2hex(random_bytes(16)) . '.' . $ext;
    }
}

if (!function_exists('handle_cover_upload')) {
    /**
     * Valida o upload de uma imagem de capa.
     * Retorna null se não houver ficheiro; lança exceção em caso de erro.
     */
    function handle_cover_upload(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Erro ao enviar a capa do livro.');
        }

        $maxSize = 2 * 1024 * 1024; // 2 MB
        if ($file['size'] > $maxSize) {
            throw new RuntimeException('A capa excede o tamanho máximo de 2 MB.');
        }

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Tipo de imagem não permitido. Use JPG, PNG ou WEBP.');
        }

        $name = unique_filename($file['name']);
        $dest = __DIR__ . '/uploads/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Não foi possível guardar a capa.');
        }

        return 'uploads/' . $name;
    }
}

if (!function_exists('handle_pdf_upload')) {
    /**
     * Valida o upload do PDF do livro.
     * Lança exceção em caso de erro.
     */
    function handle_pdf_upload(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('O ficheiro PDF do livro é obrigatório.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Erro ao enviar o PDF do livro.');
        }

        $maxSize = 50 * 1024 * 1024; // 50 MB
        if ($file['size'] > $maxSize) {
            throw new RuntimeException('O PDF excede o tamanho máximo de 50 MB.');
        }

        $mime = mime_content_type($file['tmp_name']);
        if ($mime !== 'application/pdf') {
            throw new RuntimeException('O ficheiro enviado não é um PDF válido.');
        }

        $name = unique_filename($file['name']);
        $dest = __DIR__ . '/uploads/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Não foi possível guardar o PDF.');
        }

        return 'uploads/' . $name;
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged() && ($_SESSION['role'] ?? null) === 'admin';
}

function redirect(string $page): void
{
    header('Location: ' . $page);
    exit;
}

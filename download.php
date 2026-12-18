<?php
/**
 * download.php
 * Gere o download do PDF de um livro.
 */

declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit('Pedido inválido.');
}

$stmt = $pdo->prepare('SELECT title, pdf_path FROM books WHERE id = :id');
$stmt->execute([':id' => $id]);
$book = $stmt->fetch();

if (!$book || empty($book['pdf_path'])) {
    http_response_code(404);
    exit('Livro não encontrado.');
}

$filePath = __DIR__ . '/' . $book['pdf_path'];
if (!is_file($filePath)) {
    http_response_code(404);
    exit('Ficheiro indisponível.');
}

// Nome de descarga seguro: título do livro + extensão
$safeTitle = preg_replace('/[^\p{L}\p{N}\-_ ]+/u', '', $book['title']);
$safeTitle = trim($safeTitle) !== '' ? trim($safeTitle) : 'livro';
$downloadName = $safeTitle . '.pdf';

// Cabeçalhos de descarga
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . rawurlencode($downloadName) . '"');
header('Content-Length: ' . filesize($filePath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate');

// Envia o ficheiro em streaming
$fp = fopen($filePath, 'rb');
if ($fp === false) {
    http_response_code(500);
    exit('Não foi possível ler o ficheiro.');
}
while (!feof($fp)) {
    echo fread($fp, 8192);
    flush();
}
fclose($fp);
exit;

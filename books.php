<?php
/**
 * books.php
 * Funções de acesso aos dados dos livros + roteamento de ações POST.
 *
 * As funções estão sempre disponíveis quando este ficheiro é incluído.
 * O roteamento só corre quando books.php é acedido diretamente.
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// ---------------------------------------------------------------------------
// Funções de acesso aos dados
// ---------------------------------------------------------------------------

if (!function_exists('books_all')) {
    /**
     * Lista todos os livros.
     */
    function books_all(PDO $pdo): array
    {
        return $pdo->query('SELECT * FROM books ORDER BY created_at DESC')->fetchAll();
    }
}

if (!function_exists('book_find')) {
    /**
     * Obtém um livro pelo ID.
     */
    function book_find(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $book = $stmt->fetch();
        return $book ?: null;
    }
}

if (!function_exists('book_create')) {
    /**
     * Cadastra um novo livro a partir de dados validados e ficheiros.
     * Retorna o ID criado.
     */
    function book_create(PDO $pdo, array $data, array $coverFile, array $pdfFile): int
    {
        $title       = trim((string)($data['title'] ?? ''));
        $author      = trim((string)($data['author'] ?? ''));
        $year        = (int)($data['year'] ?? 0);
        $description = trim((string)($data['description'] ?? ''));

        if ($title === '' || mb_strlen($title) > 255) {
            throw new RuntimeException('O título é obrigatório e não pode exceder 255 caracteres.');
        }
        if ($author === '' || mb_strlen($author) > 255) {
            throw new RuntimeException('O autor é obrigatório e não pode exceder 255 caracteres.');
        }
        $currentYear = (int)date('Y');
        if ($year < 1000 || $year > $currentYear) {
            throw new RuntimeException('O ano deve estar entre 1000 e ' . $currentYear . '.');
        }

        $coverPath = handle_cover_upload($coverFile);
        $pdfPath   = handle_pdf_upload($pdfFile);

        $stmt = $pdo->prepare(
            'INSERT INTO books (title, author, year, description, cover_path, pdf_path)
             VALUES (:title, :author, :year, :description, :cover_path, :pdf_path)'
        );
        $stmt->execute([
            ':title'       => $title,
            ':author'      => $author,
            ':year'        => $year,
            ':description' => $description !== '' ? $description : null,
            ':cover_path'  => $coverPath,
            ':pdf_path'    => $pdfPath,
        ]);

        return (int)$pdo->lastInsertId();
    }
}

if (!function_exists('book_delete')) {
    /**
     * Elimina um livro e os ficheiros associados.
     */
    function book_delete(PDO $pdo, int $id): void
    {
        $book = book_find($pdo, $id);
        if (!$book) {
            throw new RuntimeException('Livro não encontrado.');
        }

        $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);

        foreach (['cover_path', 'pdf_path'] as $key) {
            if (!empty($book[$key])) {
                $file = __DIR__ . '/' . $book[$key];
                if (is_file($file)) {
                    @unlink($file);
                }
            }
        }
    }
}

// ---------------------------------------------------------------------------
// Roteamento de ações POST — apenas quando books.php é acedido diretamente
// ---------------------------------------------------------------------------

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        // Cadastro de livro
        if ($action === 'create') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                flash('error', 'Sessão inválida. Tente novamente.');
                redirect('addbook.php');
            }

            try {
                book_create($pdo, $_POST, $_FILES['cover'] ?? [], $_FILES['pdf'] ?? []);
                flash('success', 'Livro cadastrado com sucesso.');
                redirect('index.php');
            } catch (RuntimeException $e) {
                flash('error', $e->getMessage());
                redirect('addbook.php');
            } catch (Throwable $e) {
                flash('error', 'Ocorreu um erro ao cadastrar o livro.');
                redirect('addbook.php');
            }
        }

        // Exclusão de livro
        if ($action === 'delete') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                flash('error', 'Sessão inválida. Tente novamente.');
                redirect('index.php');
            }

            $id = (int)($_POST['id'] ?? 0);
            try {
                book_delete($pdo, $id);
                flash('success', 'Livro eliminado com sucesso.');
            } catch (RuntimeException $e) {
                flash('error', $e->getMessage());
            } catch (Throwable $e) {
                flash('error', 'Ocorreu um erro ao eliminar o livro.');
            }
            redirect('index.php');
        }

        redirect('index.php');
    }

    // Acesso direto sem POST
    redirect('index.php');
}

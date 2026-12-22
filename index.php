<?php
/**
 * index.php
 * Lista de livros cadastrados. Permite baixar ou eliminar cada livro.
 */



declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/books.php';

// if (!is_logged()) {
//     redirect('login.php');
// }


if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$books   = books_all($pdo);
$flashes = get_flashes();
$token   = csrf_token();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca de Livros</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [data-lucide] { width: 1rem; height: 1rem; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">

<!-- HEADER INICIO -->
<?php
$headerUser = fetchHeader($pdo);
$isAdmin    = is_admin();
$isLogged   = is_logged();
?>
<header class="border-b border-slate-200">
    <div class="mx-auto max-w-5xl px-4 py-4 flex items-center justify-between">

        <!-- Identidade -->
        <div class="flex items-center gap-2 text-slate-900">
            <i data-lucide="library" class="!h-5 !w-5 text-brand-600"></i>
            <h1 class="text-base font-semibold">Biblioteca de Livros</h1>
        </div>

        <!-- Ações -->
        <div class="flex items-center gap-3">

            <?php if ($isAdmin): ?>
                <a href="addbook.php"
                   class="inline-flex items-center gap-2 rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white
                          hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-300">
                    <i data-lucide="plus" class="!h-4 !w-4"></i>
                    <span>Novo livro</span>
                </a>
            <?php endif; ?>

            <?php if ($isLogged && $headerUser): ?>

                <!-- Perfil do utilizador -->
                <div class="flex items-center gap-2 text-sm text-slate-700">
                    <i data-lucide="user" class="!h-4 !w-4 text-slate-400"></i>
                    <span class="font-medium"><?= htmlspecialchars($headerUser['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <!-- Logout -->
                <a href="logout.php"
                   class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700
                          hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    <i data-lucide="log-out" class="!h-4 !w-4"></i>
                    <span>Logout</span>
                </a>

            <?php else: ?>

                <!-- Entrar -->
                <a href="login.php"
                   class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700
                          hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    <span>Entrar</span>
                </a>

                <!-- Criar Conta -->
                <a href="register.php"
                   class="inline-flex items-center gap-2 rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white
                          hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-300">
                    <span>Criar Conta</span>
                </a>

            <?php endif; ?>

        </div>
    </div>
</header>
<!-- HEADER FIM -->

<main class="mx-auto max-w-5xl px-4 py-8">

    <?php if ($flashes): ?>
        <div class="mb-6 space-y-2">
            <?php foreach ($flashes as $f): ?>
                <div class="flex items-start gap-2 rounded-md border px-3 py-2 text-sm
                    <?= $f['type'] === 'success'
                        ? 'border-brand-200 bg-brand-50 text-brand-800'
                        : 'border-red-200 bg-red-50 text-red-800' ?>">
                    <i data-lucide="<?= $f['type'] === 'success' ? 'check-circle-2' : 'alert-circle' ?>" class="mt-0.5 shrink-0"></i>
                    <span><?= e($f['message']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($books)): ?>
        <div class="flex flex-col items-center justify-center rounded-md border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
            <i data-lucide="book-x" class="!h-10 !w-10 text-slate-400"></i>
            <h2 class="mt-3 text-base font-semibold text-slate-900">Nenhum livro cadastrado</h2>
            <p class="mt-1 text-sm text-slate-500">Comece por adicionar o primeiro livro à sua biblioteca.</p>
            <a href="addbook.php"
               class="mt-4 inline-flex items-center gap-2 rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white
                      hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-300">
                <i data-lucide="plus"></i>
                <span>Adicionar livro</span>
            </a>
        </div>
    <?php else: ?>
        <ul class="divide-y divide-slate-200 border-y border-slate-200">
            <?php foreach ($books as $book): ?>
                <li class="flex flex-col gap-4 py-4 sm:flex-row sm:items-center">

                    <!-- Capa -->
                    <div class="h-24 w-16 shrink-0 overflow-hidden rounded-md border border-slate-200 bg-slate-100">
                        <?php if (!empty($book['cover_path']) && is_file(__DIR__ . '/' . $book['cover_path'])): ?>
                            <img src="<?= e($book['cover_path']) ?>" alt="Capa de <?= e($book['title']) ?>"
                                 class="h-full w-full object-cover">
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center text-slate-400">
                                <i data-lucide="image" class="!h-5 !w-5"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Informação -->
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate text-sm font-semibold text-slate-900"><?= e($book['title']) ?></h2>
                        <p class="mt-0.5 text-xs text-slate-600">
                            <?= e($book['author']) ?>
                            <?php if (!empty($book['year'])): ?>
                                <span class="text-slate-400"> · </span><?= (int)$book['year'] ?>
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($book['description'])): ?>
                            <p class="mt-1 line-clamp-2 text-xs text-slate-500"><?= e($book['description']) ?></p>
                        <?php endif; ?>
                    </div>

                   <!-- Ações -->
                    <div class="flex items-center gap-2 sm:shrink-0">

                        <?php if (is_logged()): ?>
                            <a href="download.php?id=<?= (int)$book['id'] ?>"
                               class="inline-flex items-center gap-1.5 rounded-md border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-medium text-brand-700
                                      hover:bg-brand-100 focus:outline-none focus:ring-2 focus:ring-brand-200">
                                <i data-lucide="download" class="!h-3.5 !w-3.5"></i>
                                <span>Baixar</span>
                            </a>
                        <?php endif; ?>

                        <?php if (is_admin()): ?>
                            <form action="books.php" method="post"
                                  onsubmit="return confirm('Tem a certeza de que pretende eliminar este livro? Esta ação não pode ser revertida.');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700
                                               hover:bg-red-50 hover:border-red-200 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-200">
                                    <i data-lucide="trash-2" class="!h-3.5 !w-3.5"></i>
                                    <span>Eliminar</span>
                                </button>
                            </form>
                        <?php endif; ?>

                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>

<script>
    lucide.createIcons();
</script>
</body>
</html>

<?php
/**
 * addbook.php
 * Formulário de cadastro de novos livros.
 */

declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$flashes = get_flashes();
$token   = csrf_token();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Livro — Biblioteca</title>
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

<header class="border-b border-slate-200">
    <div class="mx-auto max-w-3xl px-4 py-4 flex items-center justify-between">
        <a href="index.php" class="flex items-center gap-2 text-slate-700 hover:text-brand-700 transition-colors">
            <i data-lucide="arrow-left"></i>
            <span class="text-sm font-medium">Voltar à biblioteca</span>
        </a>
        <h1 class="text-sm font-semibold text-slate-900">Novo livro</h1>
    </div>
</header>

<main class="mx-auto max-w-3xl px-4 py-8">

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

    <form action="books.php" method="post" enctype="multipart/form-data" class="space-y-6" novalidate>
        <input type="hidden" name="action" value="create">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

        <!-- Título -->
        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Título</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="book-open"></i>
                </span>
                <input type="text" id="title" name="title" required maxlength="255"
                       placeholder="Ex.: O Principezinho"
                       class="w-full rounded-md border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm
                              focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200
                              placeholder:text-slate-400">
            </div>
        </div>

        <!-- Autor -->
        <div>
            <label for="author" class="block text-sm font-medium text-slate-700 mb-1">Autor</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="user"></i>
                </span>
                <input type="text" id="author" name="author" required maxlength="255"
                       placeholder="Ex.: Antoine de Saint-Exupéry"
                       class="w-full rounded-md border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm
                              focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200
                              placeholder:text-slate-400">
            </div>
        </div>

        <!-- Ano -->
        <div>
            <label for="year" class="block text-sm font-medium text-slate-700 mb-1">Ano de publicação</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="calendar"></i>
                </span>
                <input type="number" id="year" name="year" required min="1000" max="<?= (int)date('Y') ?>"
                       placeholder="Ex.: 1943"
                       class="w-full rounded-md border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm
                              focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200
                              placeholder:text-slate-400">
            </div>
        </div>

        <!-- Descrição -->
        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Descrição</label>
            <div class="relative">
                <span class="pointer-events-none absolute top-2.5 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="align-left"></i>
                </span>
                <textarea id="description" name="description" rows="4"
                          placeholder="Breve resumo do livro..."
                          class="w-full rounded-md border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm
                                 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200
                                 placeholder:text-slate-400 resize-y"></textarea>
            </div>
        </div>

        <!-- Capa -->
        <div>
            <label for="cover" class="block text-sm font-medium text-slate-700 mb-1">Capa do livro</label>
            <div class="flex items-start gap-4">
                <div id="coverPreview"
                     class="flex h-32 w-24 shrink-0 items-center justify-center rounded-md border border-dashed border-slate-300 bg-slate-50 text-slate-400">
                    <i data-lucide="image" class="!h-6 !w-6"></i>
                </div>
                <div class="flex-1">
                    <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-slate-600
                                  file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-2
                                  file:text-sm file:font-medium file:text-brand-700
                                  hover:file:bg-brand-100 cursor-pointer">
                    <p class="mt-1 text-xs text-slate-500">JPG, PNG ou WEBP. Máx. 2 MB.</p>
                </div>
            </div>
        </div>

        <!-- PDF -->
        <div>
            <label for="pdf" class="block text-sm font-medium text-slate-700 mb-1">PDF do livro</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="file-text"></i>
                </span>
                <input type="file" id="pdf" name="pdf" accept="application/pdf" required
                       class="block w-full rounded-md border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm
                              text-slate-600
                              file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1
                              file:text-sm file:font-medium file:text-brand-700
                              hover:file:bg-brand-100 cursor-pointer">
            </div>
            <p class="mt-1 text-xs text-slate-500">Apenas PDF. Máx. 50 MB.</p>
        </div>

        <!-- Ações -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="index.php"
               class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700
                      hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-200">
                Cancelar
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-md bg-brand-600 px-4 py-2 text-sm font-medium text-white
                           hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-300
                           disabled:opacity-60">
                <i data-lucide="plus"></i>
                <span>Cadastrar livro</span>
            </button>
        </div>
    </form>
</main>

<script>
    lucide.createIcons();

    // Pré-visualização da capa
    const coverInput   = document.getElementById('cover');
    const coverPreview = document.getElementById('coverPreview');

    coverInput.addEventListener('change', () => {
        const file = coverInput.files && coverInput.files[0];
        coverPreview.innerHTML = '';

        if (!file) {
            coverPreview.innerHTML = '<i data-lucide="image" class="!h-6 !w-6"></i>';
            lucide.createIcons();
            return;
        }

        if (!file.type.startsWith('image/')) {
            coverPreview.innerHTML = '<span class="text-xs text-red-600 px-2 text-center">Ficheiro inválido</span>';
            return;
        }

        const img = document.createElement('img');
        img.alt = 'Pré-visualização da capa';
        img.className = 'h-full w-full rounded-md object-cover';
        img.src = URL.createObjectURL(file);
        img.onload = () => URL.revokeObjectURL(img.src);
        coverPreview.appendChild(img);
    });
</script>
</body>
</html>

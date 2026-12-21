<?php
require __DIR__ . '/helpers.php';
if (is_logged()) {
    redirect(is_admin() ? 'admin.php' : 'index.php');
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registar — Biblioteca de Livros</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-white text-neutral-900 antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-sm">
            <div class="mb-8">
                <h1 class="text-2xl font-semibold tracking-tight">Criar conta</h1>
                <p class="text-sm text-neutral-500 mt-1">Registe-se para aceder à Biblioteca de Livros.</p>
            </div>

            <form id="registerForm" novalidate class="space-y-4">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium mb-1.5">Nome</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400 pointer-events-none">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </span>
                        <input type="text" id="name" name="name" placeholder="O seu nome"
                            autocomplete="name"
                            class="w-full pl-10 pr-3 py-2.5 text-sm border border-neutral-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-green-600/30 focus:border-green-600 transition">
                    </div>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="name"></p>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium mb-1.5">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400 pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" id="email" name="email" placeholder="nome@exemplo.com"
                            autocomplete="email"
                            class="w-full pl-10 pr-3 py-2.5 text-sm border border-neutral-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-green-600/30 focus:border-green-600 transition">
                    </div>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="email"></p>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium mb-1.5">Palavra-passe</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400 pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres"
                            autocomplete="new-password"
                            class="w-full pl-10 pr-3 py-2.5 text-sm border border-neutral-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-green-600/30 focus:border-green-600 transition">
                    </div>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="password"></p>
                </div>

                <!-- Confirmation -->
                <div>
                    <label for="confirmation" class="block text-sm font-medium mb-1.5">Confirmar palavra-passe</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400 pointer-events-none">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </span>
                        <input type="password" id="confirmation" name="confirmation" placeholder="Repita a palavra-passe"
                            autocomplete="new-password"
                            class="w-full pl-10 pr-3 py-2.5 text-sm border border-neutral-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-green-600/30 focus:border-green-600 transition">
                    </div>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="confirmation"></p>
                </div>

                <!-- General error -->
                <div class="hidden text-sm text-red-600 bg-red-50 border border-red-200 rounded-md px-3 py-2" data-error="general"></div>

                <button type="submit" id="submitBtn"
                    class="w-full inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 active:bg-green-900 disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-medium py-2.5 rounded-md transition">
                    <span class="spinner hidden w-4 h-4 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                    <span class="btn-label">Criar conta</span>
                </button>
            </form>

            <p class="text-sm text-neutral-500 text-center mt-6">
                Já tem conta?
                <a href="login.php" class="text-green-700 hover:text-green-800 font-medium underline-offset-2 hover:underline">Entrar</a>
            </p>
        </div>
    </main>

    <script>
    lucide.createIcons();

    const form = document.getElementById('registerForm');
    const btn  = document.getElementById('submitBtn');
    const spinner = btn.querySelector('.spinner');
    const label   = btn.querySelector('.btn-label');

    function clearErrors() {
        form.querySelectorAll('[data-error]').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
    }

    function showErrors(errors) {
        Object.entries(errors).forEach(([field, msg]) => {
            const el = form.querySelector(`[data-error="${field}"]`);
            if (el) {
                el.textContent = msg;
                el.classList.remove('hidden');
            }
        });
    }

    function setLoading(loading) {
        btn.disabled = loading;
        spinner.classList.toggle('hidden', !loading);
        label.textContent = loading ? 'A processar...' : 'Criar conta';
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (btn.disabled) return;

        clearErrors();
        setLoading(true);

        try {
            const fd = new FormData(form);
            fd.append('action', 'register');

            const res  = await fetch('auth.php', { method: 'POST', body: fd });
            const data = await res.json();

            if (!data.success) {
                showErrors(data.errors || { general: 'Erro inesperado.' });
                setLoading(false);
                return;
            }

            window.location.href = data.redirect || 'login.php';
        } catch (err) {
            showErrors({ general: 'Erro de rede. Tente novamente.' });
            setLoading(false);
        }
    });
    </script>
</body>
</html>

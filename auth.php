<?php
require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';

header('Content-Type: application/json; charset=utf-8');

function respond(bool $success, array $data = [], int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['success' => $success] + $data);
    exit;
}

$action = $_POST['action'] ?? '';

/* =========================
   LOGIN
   ========================= */
if ($action === 'login') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors   = [];

    if ($email === '') {
        $errors['email'] = 'O email é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email inválido.';
    }

    if ($password === '') {
        $errors['password'] = 'A palavra-passe é obrigatória.';
    }

    if ($errors) {
        respond(false, ['errors' => $errors], 422);
    }

    try {
        $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            respond(false, ['errors' => ['general' => 'Credenciais inválidas.']], 401);
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];

        $target = $user['role'] === 'admin' ? 'admin.php' : 'index.php';
        respond(true, ['message' => 'Login efetuado com sucesso.', 'redirect' => $target]);
    } catch (PDOException $e) {
        respond(false, ['errors' => ['general' => 'Erro interno. Tente novamente.']], 500);
    }
}

/* =========================
   REGISTO
   ========================= */
if ($action === 'register') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmation'] ?? '';
    $errors   = [];

    if ($name === '') {
        $errors['name'] = 'O nome é obrigatório.';
    } elseif (mb_strlen($name) < 3) {
        $errors['name'] = 'O nome deve ter pelo menos 3 caracteres.';
    } elseif (mb_strlen($name) > 100) {
        $errors['name'] = 'O nome é demasiado longo.';
    }

    if ($email === '') {
        $errors['email'] = 'O email é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email inválido.';
    }

    if ($password === '') {
        $errors['password'] = 'A palavra-passe é obrigatória.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
    }

    if ($confirm === '') {
        $errors['confirmation'] = 'Confirme a palavra-passe.';
    } elseif ($password !== $confirm) {
        $errors['confirmation'] = 'As palavras-passe não coincidem.';
    }

    if ($errors) {
        respond(false, ['errors' => $errors], 422);
    }

    try {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);
        if ($check->fetch()) {
            respond(false, ['errors' => ['email' => 'Este email já está registado.']], 409);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "user")'
        );
        $stmt->execute([$name, $email, $hash]);

        respond(true, ['message' => 'Conta criada com sucesso.', 'redirect' => 'login.php']);
    } catch (PDOException $e) {
        respond(false, ['errors' => ['general' => 'Erro interno. Tente novamente.']], 500);
    }
}

respond(false, ['errors' => ['general' => 'Ação inválida.']], 400);

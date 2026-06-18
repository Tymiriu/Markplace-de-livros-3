<?php
session_start();
$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $conf  = $_POST['confirmar_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $conf) {
        $erro = 'As senhas não coincidem.';
    } else {
        // Aqui você conectaria ao banco e inseraria o usuário
        // require_once 'db.php';
        // $hash = password_hash($senha, PASSWORD_DEFAULT);
        // $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        // $stmt->execute([$nome, $email, $hash]);
        $sucesso = 'Conta criada com sucesso! Você já pode fazer login.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro — LivroGenius</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; background: #F7F4EF; }
        .auth-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
        }
        .auth-card {
            background: white;
            border-radius: 16px;
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            border: 1px solid rgba(26,39,66,0.08);
            box-shadow: 0 8px 40px rgba(26,39,66,0.06);
        }
        .auth-card h1 { font-size: 1.6rem; margin-bottom: 6px; color: #1A2742; }
        .auth-card p { color: #6B7280; font-size: 0.9rem; margin-bottom: 32px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #1A2742; margin-bottom: 8px; }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid rgba(26,39,66,0.15);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: #1A2742;
            background: #FAFAFA;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #C8964A;
            box-shadow: 0 0 0 3px rgba(200,150,74,0.15);
            background: white;
        }
        .auth-btn { width: 100%; margin-top: 8px; padding: 14px; font-size: 1rem; border-radius: 8px; }
        .auth-footer { text-align: center; margin-top: 24px; font-size: 0.875rem; color: #6B7280; }
        .auth-footer a { color: #C8964A; font-weight: 600; }
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 0.875rem; margin-bottom: 20px; }
        .alert--error { background: #FEF2F2; color: #991B1B; border: 1px solid #FCA5A5; }
        .alert--success { background: #F0FDF4; color: #166534; border: 1px solid #86EFAC; }
    </style>
</head>
<body>
<header class="header">
    <div class="container header__inner">
        <a href="../index.php" class="logo">
            <div class="logo__icon">
                <svg width="30" height="30" viewBox="0 0 36 36" fill="none">
                    <rect width="36" height="36" rx="8" fill="#C8964A"/>
                    <rect x="8" y="9" width="20" height="3" rx="1.5" fill="#FFF8EE"/>
                    <rect x="8" y="14" width="20" height="3" rx="1.5" fill="#FFF8EE" opacity="0.7"/>
                    <rect x="8" y="19" width="14" height="3" rx="1.5" fill="#FFF8EE" opacity="0.5"/>
                    <rect x="6" y="7" width="3" height="22" rx="1.5" fill="#1A2742"/>
                </svg>
            </div>
            <span class="logo__name">LivroGenius</span>
        </a>
    </div>
</header>

<div class="auth-wrap">
    <div class="auth-card">
        <h1>Criar conta</h1>
        <p>Cadastre-se e comece a descobrir novos mundos</p>

        <?php if ($erro): ?>
        <div class="alert alert--error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
        <div class="alert alert--success"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" placeholder="Seu nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Mínimo 6 caracteres" required>
            </div>
            <div class="form-group">
                <label for="confirmar_senha">Confirmar senha</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required>
            </div>
            <button type="submit" class="btn btn--primary auth-btn">Criar minha conta</button>
        </form>
        <div class="auth-footer">
            Já tem conta? <a href="login.php">Entrar</a>
        </div>
    </div>
</div>
</body>
</html>
